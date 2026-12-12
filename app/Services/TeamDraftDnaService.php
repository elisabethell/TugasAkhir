<?php

namespace App\Services;

use App\Models\MatchDataset;
use App\Models\MatchGame;
use App\Services\CsvDataService;
use Illuminate\Support\Collection;

class TeamDraftDnaService
{
    public const MPL_TEAMS = [
        'Alter Ego',
        'Bigetron By Vitality',
        'Dewa United',
        'EVOS',
        'Geek Fam',
        'Natus Vincere',
        'ONIC',
        'RRQ',
        'Team Liquid ID',
    ];

    protected CsvDataService $csvService;
    protected HeroArchetypeService $archetypeService;
    protected static array $cache = [];
    protected static ?array $leagueAveragesCache = null;
    protected static ?array $leagueSynergiesAndCountersCache = null;

    public function __construct(CsvDataService $csvService, ?HeroArchetypeService $archetypeService = null)
    {
        $this->csvService = $csvService;
        $this->archetypeService = $archetypeService ?? new HeroArchetypeService($csvService);
    }

    public static function clearCache(): void
    {
        self::$cache = [];
        self::$leagueAveragesCache = null;
        self::$leagueSynergiesAndCountersCache = null;
        HeroArchetypeService::clearCache();
    }

    /**
     * Normalisasi nama tim / alias menjadi nama tim resmi turnamen MPL ID S18
     * Default ke 'Alter Ego' jika parameter kosong atau Overall Meta dihapus
     */
    public function normalizeTeamName(?string $rawName): ?string
    {
        if (empty($rawName) || strtolower(trim($rawName)) === 'overall meta' || strtolower(trim($rawName)) === 'all') {
            return 'Alter Ego';
        }

        $clean = strtolower(trim(str_replace(['[[', ']]', '_'], ['', '', ' '], $rawName)));

        if (str_contains($clean, 'alter ego') || $clean === 'ae' || str_starts_with($clean, 'ae ')) {
            return 'Alter Ego';
        }
        if (str_contains($clean, 'onic')) {
            return 'ONIC';
        }
        if (str_contains($clean, 'rrq')) {
            return 'RRQ';
        }
        if (str_contains($clean, 'evos')) {
            return 'EVOS';
        }
        if (str_contains($clean, 'geek')) {
            return 'Geek Fam';
        }
        if (str_contains($clean, 'bigetron') || str_contains($clean, 'vitality') || $clean === 'btr' || str_starts_with($clean, 'btr ')) {
            return 'Bigetron By Vitality';
        }
        if (str_contains($clean, 'natus') || str_contains($clean, 'navi')) {
            return 'Natus Vincere';
        }
        if (str_contains($clean, 'rebellion') || $clean === 'rbl') {
            return 'Rebellion';
        }
        if (str_contains($clean, 'liquid') || $clean === 'tlid' || str_starts_with($clean, 'tlid ')) {
            return 'Team Liquid ID';
        }
        if (str_contains($clean, 'dewa')) {
            return 'Dewa United';
        }

        return ucwords($clean);
    }

    /**
     * Menganalisis data historis pertandingan tim di MPL ID S18 (match_datasets & match_games)
     * Mengembalikan profil "Draft DNA" lengkap:
     * - Total Game & Win Rate
     * - top_heroes (Top 5-8 hero pool signature & win rate)
     * - top_bans (Top 5 hero yang paling sering di-ban tim atau lawan)
     * - playstyle_tag (Deteksi otomatis gaya main)
     * - Matriks Sinergi & Counter internal tim untuk Association Rule Mining (ARM)
     */
    public function getTeamDraftDna(?string $teamInput, ?\Illuminate\Support\Collection $preloadedMatches = null): ?array
    {
        $teamName = $this->normalizeTeamName($teamInput);
        if (!$teamName || !in_array($teamName, self::MPL_TEAMS)) {
            return null;
        }

        if (isset(self::$cache[$teamName])) {
            return self::$cache[$teamName];
        }

        if ($preloadedMatches !== null) {
            $matches = $preloadedMatches->filter(function ($m) use ($teamName) {
                return stripos((string) ($m->team_1_name ?? ''), $teamName) !== false
                    || stripos((string) ($m->team_2_name ?? ''), $teamName) !== false;
            })->values();
        } else {
            try {
                if (!\Illuminate\Support\Facades\Schema::hasTable('match_datasets') || !\Illuminate\Support\Facades\Schema::hasTable('match_games')) {
                    return null;
                }
            } catch (\Throwable $e) {
                return null;
            }

            // Ambil data pertandingan yang melibatkan tim ini
            $matches = MatchDataset::with(['games' => function($q) {
                $q->where(function($sub) {
                    $sub->whereNotNull('team_1_picks')
                        ->where('team_1_picks', '!=', '[]')
                        ->where('team_1_picks', '!=', '');
                })->orWhere(function($sub) {
                    $sub->whereNotNull('team_2_picks')
                        ->where('team_2_picks', '!=', '[]')
                        ->where('team_2_picks', '!=', '');
                });
            }])
            ->where(function($q) use ($teamName) {
                $q->where('team_1_name', 'like', "%{$teamName}%")
                  ->orWhere('team_2_name', 'like', "%{$teamName}%");
            })
            ->get();
        }

        if ($matches->isEmpty()) {
            return null;
        }

        $allHeroes = $this->csvService->getHeroes()->keyBy(fn($h) => strtolower($h->hero_name));

        $totalGames = 0;
        $wins = 0;
        $losses = 0;

        $heroPicksCount = [];
        $heroWinsCount = [];

        $bansByTeamCount = [];
        $bansByEnemyCount = [];
        $totalBansCount = [];
        $mapStatsCount = [];

        // Matriks Sinergi Tim: pasangan hero yang dipick bersama
        $teamSynergyPairs = [];

        // Matriks Counter Tim: hero tim vs hero musuh di match yang sama
        $teamCounterMatchups = [];

        // Counter untuk deteksi gaya main (Playstyle Tag) 5 Arketipe Utama Turnamen
        $archetypes = [
            'Double Fighter'    => 0,
            'Tank Jungler'      => 0,
            'Assassin Snowball' => 0,
            'Late Game Scaling' => 0,
            'Healer / Sustain'  => 0,
        ];

        // Counter untuk Profil Combat Archetype & Tactical Function
        $combatArchetypeGames = [];
        $combatArchetypePicks = [];
        $combatArchetypeWins = [];
        $tacticalFunctionGames = [];
        $tacticalFunctionPicks = [];

        foreach ($matches as $match) {
            $isTeam1 = (strcasecmp($match->team_1_name, $teamName) === 0 || stripos($match->team_1_name, $teamName) !== false);

            foreach ($match->games as $game) {
                $myPicks = $isTeam1 ? $game->team_1_picks : $game->team_2_picks;
                $enemyPicks = $isTeam1 ? $game->team_2_picks : $game->team_1_picks;

                if (empty($myPicks) || !is_array($myPicks)) {
                    continue;
                }

                $totalGames++;
                $isWin = $isTeam1 ? ($game->team_1_status === 'W') : ($game->team_2_status === 'W');
                if ($isWin) {
                    $wins++;
                } else {
                    $losses++;
                }

                // Akumulasi Win Rate tim per varian map dari match_games
                $rawMapType = trim((string) ($game->map_type ?? ''));
                if ($rawMapType !== '' && !str_starts_with($rawMapType, '{')) {
                    $normMap = ucwords(strtolower($rawMapType));
                    $mKey = preg_replace('/[^a-z0-9]/', '', strtolower($normMap)) ?? '';
                    if ($mKey !== '') {
                        if (!isset($mapStatsCount[$mKey])) {
                            $mapStatsCount[$mKey] = ['map_name' => $normMap, 'games' => 0, 'wins' => 0];
                        }
                        $mapStatsCount[$mKey]['games']++;
                        if ($isWin) {
                            $mapStatsCount[$mKey]['wins']++;
                        }
                    }
                }

                // 1. Akumulasi Hero Picks tim
                $cleanPicks = [];
                foreach ($myPicks as $h) {
                    $hName = trim((string)$h);
                    if (empty($hName)) continue;
                    $cleanPicks[] = $hName;

                    $heroPicksCount[$hName] = ($heroPicksCount[$hName] ?? 0) + 1;
                    if ($isWin) {
                        $heroWinsCount[$hName] = ($heroWinsCount[$hName] ?? 0) + 1;
                    }
                }

                // 2. Akumulasi Sinergi Co-occurrence tim
                $pickCount = count($cleanPicks);
                for ($i = 0; $i < $pickCount; $i++) {
                    for ($j = $i + 1; $j < $pickCount; $j++) {
                        $p1 = $cleanPicks[$i];
                        $p2 = $cleanPicks[$j];
                        $pairKey1 = strtolower($p1 . '|' . $p2);
                        $pairKey2 = strtolower($p2 . '|' . $p1);

                        if (!isset($teamSynergyPairs[$pairKey1])) {
                            $teamSynergyPairs[$pairKey1] = ['hero_a' => $p1, 'hero_b' => $p2, 'picks' => 0, 'wins' => 0];
                        }
                        $teamSynergyPairs[$pairKey1]['picks']++;
                        if ($isWin) {
                            $teamSynergyPairs[$pairKey1]['wins']++;
                        }

                        // Simpan referensi bolak-balik untuk lookup cepat
                        $teamSynergyPairs[$pairKey2] = &$teamSynergyPairs[$pairKey1];
                    }
                }

                // 3. Akumulasi Head-to-Head Counter tim vs Musuh
                if (!empty($enemyPicks) && is_array($enemyPicks)) {
                    foreach ($cleanPicks as $myH) {
                        foreach ($enemyPicks as $eH) {
                            $eHName = trim((string)$eH);
                            if (empty($eHName)) continue;

                            $h2hKey = strtolower($myH . '|vs|' . $eHName);
                            if (!isset($teamCounterMatchups[$h2hKey])) {
                                $teamCounterMatchups[$h2hKey] = ['hero' => $myH, 'enemy' => $eHName, 'matches' => 0, 'wins' => 0];
                            }
                            $teamCounterMatchups[$h2hKey]['matches']++;
                            if ($isWin) {
                                $teamCounterMatchups[$h2hKey]['wins']++;
                            }
                        }
                    }
                }

                // 4. Akumulasi Bans (Banned oleh tim ini & Banned oleh musuh saat menghadapi tim ini)
                $myBans = $isTeam1 ? ($game->team_1_bans ?? []) : ($game->team_2_bans ?? []);
                $enemyBans = $isTeam1 ? ($game->team_2_bans ?? []) : ($game->team_1_bans ?? []);

                if (is_array($myBans)) {
                    foreach ($myBans as $b) {
                        $bName = trim((string)$b);
                        if (!empty($bName)) {
                            $bansByTeamCount[$bName] = ($bansByTeamCount[$bName] ?? 0) + 1;
                            $totalBansCount[$bName] = ($totalBansCount[$bName] ?? 0) + 1;
                        }
                    }
                }

                if (is_array($enemyBans)) {
                    foreach ($enemyBans as $b) {
                        $bName = trim((string)$b);
                        if (!empty($bName)) {
                            $bansByEnemyCount[$bName] = ($bansByEnemyCount[$bName] ?? 0) + 1;
                            $totalBansCount[$bName] = ($totalBansCount[$bName] ?? 0) + 1;
                        }
                    }
                }

                // Durasi game untuk kriteria Assassin Snowball (< 15 menit / 900 detik)
                $durationParts = explode(':', (string)$game->duration);
                $durationSeconds = count($durationParts) === 2 ? ((int)$durationParts[0] * 60 + (int)$durationParts[1]) : 0;
                $isFastGame = ($durationSeconds > 0 && $durationSeconds < 900);

                // 5. Analisis Komposisi Game untuk Deteksi Playstyle & Combat Archetype
                $fighterCount = 0;
                $tankCount = 0;
                $assassinCount = 0;
                $scalerCount = 0;
                $healerCount = 0;

                $gameCombatSeen = [];
                $gameTacticalSeen = [];

                foreach ($cleanPicks as $hName) {
                    $hObj = $allHeroes[strtolower($hName)] ?? null;
                    $cls = $hObj
                        ? strtolower(trim(($hObj->role_1 ?? '') . ' ' . ($hObj->role_2 ?? '') . ' ' . ($hObj->class ?? '') . ' ' . ($hObj->primary_class ?? '')))
                        : '';

                    if (str_contains($cls, 'fighter')) $fighterCount++;
                    if (str_contains($cls, 'tank')) $tankCount++;
                    if (str_contains($cls, 'assassin')) $assassinCount++;
                    if (str_contains($cls, 'marksman')) $scalerCount++;
                    if (str_contains($cls, 'support')) $healerCount++;

                    // Akumulasi Combat Archetype & Tactical Function per hero
                    $archInfo = $this->archetypeService->classifyByName($hName);
                    if ($archInfo) {
                        foreach ($archInfo['combat_archetypes'] as $cArch) {
                            $combatArchetypePicks[$cArch] = ($combatArchetypePicks[$cArch] ?? 0) + 1;
                            if ($isWin) {
                                $combatArchetypeWins[$cArch] = ($combatArchetypeWins[$cArch] ?? 0) + 1;
                            }
                            $gameCombatSeen[$cArch] = true;
                        }
                        foreach ($archInfo['tactical_functions'] as $tFunc) {
                            $tacticalFunctionPicks[$tFunc] = ($tacticalFunctionPicks[$tFunc] ?? 0) + 1;
                            $gameTacticalSeen[$tFunc] = true;
                        }
                    }
                }

                foreach (array_keys($gameCombatSeen) as $seenCombat) {
                    $combatArchetypeGames[$seenCombat] = ($combatArchetypeGames[$seenCombat] ?? 0) + 1;
                }
                foreach (array_keys($gameTacticalSeen) as $seenTac) {
                    $tacticalFunctionGames[$seenTac] = ($tacticalFunctionGames[$seenTac] ?? 0) + 1;
                }

                if ($fighterCount >= 2) $archetypes['Double Fighter']++;
                if ($tankCount >= 2) $archetypes['Tank Jungler']++;
                if ($assassinCount >= 1 && $isFastGame) $archetypes['Assassin Snowball']++;
                if ($scalerCount >= 2) $archetypes['Late Game Scaling']++;
                if ($healerCount >= 1) $archetypes['Healer / Sustain']++;
            }
        }

        if ($totalGames === 0) {
            return null;
        }

        $overallWinRate = round(($wins / $totalGames) * 100, 1);

        // A. Format Top Heroes (5–8 Hero Paling Sering Di-pick)
        $topHeroesList = [];
        $heroPoolKeys = [];
        $heroStatsMap = [];

        arsort($heroPicksCount);
        foreach ($heroPicksCount as $hName => $picks) {
            $hWins = $heroWinsCount[$hName] ?? 0;
            $hLosses = $picks - $hWins;
            $hWr = round(($hWins / $picks) * 100, 1);
            $pickRate = round(($picks / $totalGames) * 100, 1);

            $hObj = $allHeroes[strtolower($hName)] ?? null;
            $portrait = $hObj ? $hObj->portrait : $this->csvService->resolveHeroPortrait($hName);
            $role = $hObj ? ($hObj->primary_class ?: $hObj->class) : 'Hero';
            $lane = $hObj ? ($hObj->laning ?: 'Flex') : 'Flex';
            $archInfo = $this->archetypeService->classifyByName($hName);

            $heroEntry = [
                'hero'               => $hName,
                'picks'              => $picks,
                'wins'               => $hWins,
                'losses'             => $hLosses,
                'win_rate'           => $hWr,
                'win_rate_formatted' => $hWr . '%',
                'pick_rate'          => $pickRate,
                'pick_rate_formatted'=> $pickRate . '%',
                'portrait'           => $portrait,
                'role'               => $role,
                'lane'               => $lane,
                'archetype_label'    => $archInfo['coach_label'] ?? $role,
                'combat_archetypes'  => $archInfo['combat_archetypes'] ?? [],
                'tactical_functions' => $archInfo['tactical_functions'] ?? [],
            ];

            $heroStatsMap[strtolower($hName)] = $heroEntry;

            if (count($topHeroesList) < 8) {
                $topHeroesList[] = $heroEntry;
                $heroPoolKeys[] = strtolower($hName);
            }
        }

        // B. Format Top Bans (Top 5 Hero Paling Sering Di-ban tim / lawan)
        $topBansList = [];
        arsort($totalBansCount);
        foreach ($totalBansCount as $bName => $bCount) {
            if (count($topBansList) >= 5) break;

            $bRate = round(($bCount / $totalGames) * 100, 1);
            $hObj = $allHeroes[strtolower($bName)] ?? null;
            $portrait = $hObj ? $hObj->portrait : $this->csvService->resolveHeroPortrait($bName);

            $topBansList[] = [
                'hero'               => $bName,
                'bans'               => $bCount,
                'ban_rate'           => $bRate,
                'ban_rate_formatted' => $bRate . '%',
                'banned_by_team'     => $bansByTeamCount[$bName] ?? 0,
                'banned_by_enemy'    => $bansByEnemyCount[$bName] ?? 0,
                'portrait'           => $portrait,
            ];
        }

        // C. Deteksi Playstyle Tag Otomatis Menggunakan Relative Deviation vs Rata-Rata Liga MPL ID S18
        $leagueAverages = $this->getLeagueArchetypeAverages();
        $relativeDeviations = [];
        $compositionBreakdown = [];

        foreach ($archetypes as $archName => $cnt) {
            $pct = round(($cnt / max(1, $totalGames)) * 100, 1);
            $leagueAvg = $leagueAverages[$archName] ?? 0.0;
            $diff = round($pct - $leagueAvg, 1);
            $relativeDeviations[$archName] = $diff;

            $compositionBreakdown[] = [
                'name'               => $archName,
                'count'              => $cnt,
                'percentage'         => $pct,
                'league_average'     => $leagueAvg,
                'relative_deviation' => ($diff >= 0 ? '+' : '') . $diff . '%',
            ];
        }

        arsort($relativeDeviations);
        $topArch = array_key_first($relativeDeviations);
        $topDiff = $relativeDeviations[$topArch] ?? 0.0;

        // Ambang batas (threshold) selisih positif minimal +10% (+0.10) di atas rata-rata liga MPL ID S18
        if ($topDiff >= 10.0) {
            $primaryPlaystyle = $topArch;
            $primaryPlaystyleCount = $archetypes[$primaryPlaystyle];
            $primaryPlaystylePct = round(($primaryPlaystyleCount / max(1, $totalGames)) * 100);
            $frequencyText = "{$primaryPlaystylePct}% Game ({$primaryPlaystyleCount}/{$totalGames}) • +{$topDiff}% vs Liga";
        } else {
            $primaryPlaystyle = 'Flexible / Adaptive Meta';
            $primaryPlaystyleCount = $totalGames;
            $primaryPlaystylePct = 100;
            $frequencyText = "Komposisi adaptif & fleksibel mengikuti draf lawan";
        }

        $playstyleDescriptions = [
            'Double Fighter'           => "Kerap mengandalkan formasi 2 Fighter untuk dominasi pertarungan objektif Turtle dan invasi jungle.",
            'Tank Jungler'             => "Mengutamakan frontline tebal dengan Tank Jungler sustain tinggi untuk penguasaan retribution dan lord.",
            'Assassin Snowball'        => "Berfokus pada Assassin berkecepatan tinggi dengan penyelesaian objektif cepat (<15 menit) untuk pick-off instan dan kontrol tempo agresif.",
            'Late Game Scaling'        => "Memilih komposisi scaling dengan proteksi maksimal menuju fase late game (12+ menit).",
            'Healer / Sustain'         => "Mengandalkan hero Healer / Support sustain murni untuk formasi grouping rapat dan war berkepanjangan.",
            'Flexible / Adaptive Meta' => "Gaya main adaptif dan fleksibel yang menyesuaikan komposisi draf serta tempo permainan berdasarkan strategi lawan.",
        ];

        // Hitung win rate persentase sinergi & counter
        $computedSynergies = [];
        foreach ($teamSynergyPairs as $k => $item) {
            $computedSynergies[$k] = [
                'hero_a'   => $item['hero_a'],
                'hero_b'   => $item['hero_b'],
                'picks'    => $item['picks'],
                'wins'     => $item['wins'],
                'win_rate' => round(($item['wins'] / max(1, $item['picks'])) * 100, 1),
            ];
        }

        $computedCounters = [];
        foreach ($teamCounterMatchups as $k => $item) {
            $computedCounters[$k] = [
                'hero'     => $item['hero'],
                'enemy'    => $item['enemy'],
                'matches'  => $item['matches'],
                'wins'     => $item['wins'],
                'losses'   => $item['matches'] - $item['wins'],
                'win_rate' => round(($item['wins'] / max(1, $item['matches'])) * 100, 1),
            ];
        }

        // D. Format Profil Combat Archetype & Tactical Function (Coach Taxonomy - Rule-Based)
        $totalHeroSlots = max(1, array_sum($heroPicksCount));
        $combatProfile = [];
        arsort($combatArchetypePicks);
        foreach ($combatArchetypePicks as $cName => $pCnt) {
            $gCnt = $combatArchetypeGames[$cName] ?? 0;
            $wCnt = $combatArchetypeWins[$cName] ?? 0;
            $combatProfile[] = [
                'archetype'       => $cName,
                'pick_count'      => $pCnt,
                'game_count'      => $gCnt,
                'game_rate'       => round(($gCnt / max(1, $totalGames)) * 100, 1),
                'slot_share'      => round(($pCnt / $totalHeroSlots) * 100, 1),
                'avg_per_game'    => round($pCnt / max(1, $totalGames), 2),
                'win_rate'        => round(($wCnt / max(1, $pCnt)) * 100, 1),
            ];
        }

        $tacticalProfile = [];
        arsort($tacticalFunctionPicks);
        foreach ($tacticalFunctionPicks as $tName => $pCnt) {
            $gCnt = $tacticalFunctionGames[$tName] ?? 0;
            $tacticalProfile[] = [
                'function'        => $tName,
                'pick_count'      => $pCnt,
                'game_count'      => $gCnt,
                'game_rate'       => round(($gCnt / max(1, $totalGames)) * 100, 1),
                'avg_per_game'    => round($pCnt / max(1, $totalGames), 2),
            ];
        }

        $topCombatNames = array_column(array_slice($combatProfile, 0, 2), 'archetype');
        $topTacticalName = $tacticalProfile[0]['function'] ?? null;
        $dominantArchetypePattern = implode(' + ', array_values(array_filter(array_merge($topCombatNames, $topTacticalName ? [$topTacticalName] : []))));

        $archetypeProfile = [
            'dominant_pattern'   => $dominantArchetypePattern ?: 'Balanced Composition',
            'combat_archetypes'  => $combatProfile,
            'tactical_functions' => $tacticalProfile,
        ];

        $mapWinRates = [];
        foreach ($mapStatsCount as $mKey => $mData) {
            $mGames = (int) $mData['games'];
            $mWins = (int) $mData['wins'];
            $mapWinRates[$mKey] = [
                'map_name' => $mData['map_name'],
                'games'    => $mGames,
                'wins'     => $mWins,
                'losses'   => max(0, $mGames - $mWins),
                'win_rate' => $mGames > 0 ? round(($mWins / $mGames) * 100, 1) : null,
            ];
        }

        $result = [
            'team_name'             => $teamName,
            'team_logo'             => getTeamLogo($teamName),
            'total_games'           => $totalGames,
            'wins'                  => $wins,
            'losses'                => $losses,
            'win_rate'              => $overallWinRate,
            'win_rate_formatted'    => $overallWinRate . '%',
            'map_win_rates'         => $mapWinRates,
            'top_heroes'            => $topHeroesList,
            'top_bans'              => $topBansList,
            'playstyle_tag'         => $primaryPlaystyle,
            'playstyle_frequency'   => $frequencyText,
            'playstyle_description' => $playstyleDescriptions[$primaryPlaystyle] ?? "Gaya main kompetitif MPL ID S18.",
            'composition_breakdown' => $compositionBreakdown,
            'archetype_profile'     => $archetypeProfile,
            'hero_pool_keys'        => $heroPoolKeys,
            'hero_stats'            => $heroStatsMap,
            'synergies'             => $computedSynergies,
            'counters'              => $computedCounters,
        ];

        self::$cache[$teamName] = $result;
        return $result;
    }

    /**
     * Mengambil daftar seluruh tim peserta MPL ID S18 beserta ringkasan Draft DNA
     */
    public function getAllTeamsDna(): array
    {
        $teams = [
            'Alter Ego',
            'Bigetron By Vitality',
            'Dewa United',
            'EVOS',
            'Geek Fam',
            'Natus Vincere',
            'ONIC',
            'RRQ',
            'Team Liquid ID',
        ];

        $preloadedMatches = null;
        $hasUncached = false;
        foreach ($teams as $t) {
            if (!isset(self::$cache[$t])) {
                $hasUncached = true;
                break;
            }
        }

        if ($hasUncached) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('match_datasets') && \Illuminate\Support\Facades\Schema::hasTable('match_games')) {
                    $preloadedMatches = MatchDataset::with(['games' => function ($q) {
                        $q->where(function ($sub) {
                            $sub->whereNotNull('team_1_picks')
                                ->where('team_1_picks', '!=', '[]')
                                ->where('team_1_picks', '!=', '');
                        })->orWhere(function ($sub) {
                            $sub->whereNotNull('team_2_picks')
                                ->where('team_2_picks', '!=', '[]')
                                ->where('team_2_picks', '!=', '');
                        });
                    }])->get();
                }
            } catch (\Throwable $e) {
                return [];
            }
        }

        $results = [];
        foreach ($teams as $t) {
            $dna = $this->getTeamDraftDna($t, $preloadedMatches);
            if ($dna) {
                $results[] = [
                    'team_name'             => $dna['team_name'],
                    'team_logo'             => $dna['team_logo'],
                    'total_games'           => $dna['total_games'],
                    'wins'                  => $dna['wins'],
                    'losses'                => $dna['losses'],
                    'win_rate'              => $dna['win_rate'],
                    'win_rate_formatted'    => $dna['win_rate_formatted'],
                    'map_win_rates'         => $dna['map_win_rates'] ?? [],
                    'playstyle_tag'         => $dna['playstyle_tag'],
                    'playstyle_frequency'   => $dna['playstyle_frequency'],
                    'playstyle_description' => $dna['playstyle_description'],
                    'archetype_profile'     => $dna['archetype_profile'] ?? null,
                    'top_heroes'            => $dna['top_heroes'],
                    'top_bans'              => $dna['top_bans'],
                    'top_hero_names'        => array_column(array_slice($dna['top_heroes'], 0, 5), 'hero'),
                ];
            }
        }

        return $results;
    }

    /**
     * Hitung rata-rata liga MPL ID Season 18 untuk seluruh 5 arketipe draf utama
     */
    public function getLeagueArchetypeAverages(): array
    {
        if (self::$leagueAveragesCache !== null) {
            return self::$leagueAveragesCache;
        }

        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('match_games')) {
                return [];
            }

            $games = MatchGame::whereNotNull('team_1_picks')
                ->where('team_1_picks', '!=', '[]')
                ->where('team_1_picks', '!=', '')
                ->get();

            if ($games->isEmpty()) {
                return [];
            }

            $allHeroes = $this->csvService->getHeroes()->keyBy(fn($h) => strtolower($h->hero_name));

            $leagueCounts = [
                'Double Fighter'    => 0,
                'Tank Jungler'      => 0,
                'Assassin Snowball' => 0,
                'Late Game Scaling' => 0,
                'Healer / Sustain'  => 0,
            ];
            $totalSides = 0;

            foreach ($games as $g) {
                $durationParts = explode(':', (string)$g->duration);
                $durationSeconds = count($durationParts) === 2 ? ((int)$durationParts[0] * 60 + (int)$durationParts[1]) : 0;
                $isFastGame = ($durationSeconds > 0 && $durationSeconds < 900);

                foreach ([$g->team_1_picks, $g->team_2_picks] as $picks) {
                    if (empty($picks) || !is_array($picks)) continue;
                    $totalSides++;

                    $fCount = 0; $tCount = 0; $aCount = 0; $sCount = 0; $hCount = 0;
                    foreach ($picks as $pName) {
                        $pLower = strtolower(trim((string)$pName));
                        $hObj = $allHeroes[$pLower] ?? null;
                        $cls = $hObj
                            ? strtolower(trim(($hObj->role_1 ?? '') . ' ' . ($hObj->role_2 ?? '') . ' ' . ($hObj->class ?? '') . ' ' . ($hObj->primary_class ?? '')))
                            : '';

                        if (str_contains($cls, 'fighter')) $fCount++;
                        if (str_contains($cls, 'tank')) $tCount++;
                        if (str_contains($cls, 'assassin')) $aCount++;
                        if (str_contains($cls, 'marksman')) $sCount++;
                        if (str_contains($cls, 'support')) $hCount++;
                    }

                    if ($fCount >= 2) $leagueCounts['Double Fighter']++;
                    if ($tCount >= 2) $leagueCounts['Tank Jungler']++;
                    if ($aCount >= 1 && $isFastGame) $leagueCounts['Assassin Snowball']++;
                    if ($sCount >= 2) $leagueCounts['Late Game Scaling']++;
                    if ($hCount >= 1) $leagueCounts['Healer / Sustain']++;
                }
            }

            $averages = [];
            foreach ($leagueCounts as $k => $cnt) {
                $averages[$k] = $totalSides > 0 ? round(($cnt / $totalSides) * 100, 1) : 0.0;
            }

            self::$leagueAveragesCache = $averages;
            return $averages;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Hitung seluruh relasi sinergi duet dan counter head-to-head dari seluruh pertandingan MPL ID S18 (Liquipedia)
     * 100% data-driven tanpa dependensi CSV statis.
     *
     * @return array [
     *   'synergies' => array,
     *   'counters'  => array
     * ]
     */
    public function getLeagueSynergiesAndCounters(): array
    {
        if (self::$leagueSynergiesAndCountersCache !== null) {
            return self::$leagueSynergiesAndCountersCache;
        }

        $leagueSynergyPairs = [];
        $leagueCounterMatchups = [];

        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('match_games')) {
                return ['synergies' => [], 'counters' => []];
            }

            $games = MatchGame::with('match')
                ->whereNotNull('team_1_picks')
                ->where('team_1_picks', '!=', '[]')
                ->where('team_1_picks', '!=', '')
                ->get();

            foreach ($games as $game) {
                $team1Picks = is_array($game->team_1_picks) ? $game->team_1_picks : (json_decode($game->team_1_picks, true) ?: []);
                $team2Picks = is_array($game->team_2_picks) ? $game->team_2_picks : (json_decode($game->team_2_picks, true) ?: []);

                $cleanPicks1 = array_values(array_filter(array_map('trim', $team1Picks)));
                $cleanPicks2 = array_values(array_filter(array_map('trim', $team2Picks)));

                if (empty($cleanPicks1) || empty($cleanPicks2)) {
                    continue;
                }

                $match = $game->match;
                $t1Name = $match ? $match->team_1_name : 'Team 1';
                $t2Name = $match ? $match->team_2_name : 'Team 2';

                $isWin1 = ($game->team_1_status === 'W' || $game->winner_team === 'team_1' || $game->winner_team === $t1Name);
                $isWin2 = ($game->team_2_status === 'W' || $game->winner_team === 'team_2' || $game->winner_team === $t2Name);

                // 1. Sinergi Duet Team 1
                $cnt1 = count($cleanPicks1);
                for ($i = 0; $i < $cnt1; $i++) {
                    for ($j = $i + 1; $j < $cnt1; $j++) {
                        $p1 = $cleanPicks1[$i];
                        $p2 = $cleanPicks1[$j];
                        $k1 = strtolower($p1 . '|' . $p2);
                        $k2 = strtolower($p2 . '|' . $p1);

                        if (!isset($leagueSynergyPairs[$k1])) {
                            $leagueSynergyPairs[$k1] = ['hero_a' => $p1, 'hero_b' => $p2, 'picks' => 0, 'wins' => 0];
                        }
                        $leagueSynergyPairs[$k1]['picks']++;
                        if ($isWin1) {
                            $leagueSynergyPairs[$k1]['wins']++;
                        }
                        $leagueSynergyPairs[$k2] = &$leagueSynergyPairs[$k1];
                    }
                }

                // 2. Sinergi Duet Team 2
                $cnt2 = count($cleanPicks2);
                for ($i = 0; $i < $cnt2; $i++) {
                    for ($j = $i + 1; $j < $cnt2; $j++) {
                        $p1 = $cleanPicks2[$i];
                        $p2 = $cleanPicks2[$j];
                        $k1 = strtolower($p1 . '|' . $p2);
                        $k2 = strtolower($p2 . '|' . $p1);

                        if (!isset($leagueSynergyPairs[$k1])) {
                            $leagueSynergyPairs[$k1] = ['hero_a' => $p1, 'hero_b' => $p2, 'picks' => 0, 'wins' => 0];
                        }
                        $leagueSynergyPairs[$k1]['picks']++;
                        if ($isWin2) {
                            $leagueSynergyPairs[$k1]['wins']++;
                        }
                        $leagueSynergyPairs[$k2] = &$leagueSynergyPairs[$k1];
                    }
                }

                // 3. Counter Head-to-Head (Team 1 vs Team 2)
                foreach ($cleanPicks1 as $h1) {
                    foreach ($cleanPicks2 as $h2) {
                        // h1 vs h2
                        $h2h_1 = strtolower($h1 . '|vs|' . $h2);
                        if (!isset($leagueCounterMatchups[$h2h_1])) {
                            $leagueCounterMatchups[$h2h_1] = ['hero' => $h1, 'enemy' => $h2, 'matches' => 0, 'wins' => 0];
                        }
                        $leagueCounterMatchups[$h2h_1]['matches']++;
                        if ($isWin1) {
                            $leagueCounterMatchups[$h2h_1]['wins']++;
                        }

                        // h2 vs h1
                        $h2h_2 = strtolower($h2 . '|vs|' . $h1);
                        if (!isset($leagueCounterMatchups[$h2h_2])) {
                            $leagueCounterMatchups[$h2h_2] = ['hero' => $h2, 'enemy' => $h1, 'matches' => 0, 'wins' => 0];
                        }
                        $leagueCounterMatchups[$h2h_2]['matches']++;
                        if ($isWin2) {
                            $leagueCounterMatchups[$h2h_2]['wins']++;
                        }
                    }
                }
            }

            // Hitung persentase win rate sinergi
            $computedSynergies = [];
            foreach ($leagueSynergyPairs as $k => $item) {
                $computedSynergies[$k] = [
                    'hero_a'   => $item['hero_a'],
                    'hero_b'   => $item['hero_b'],
                    'picks'    => $item['picks'],
                    'wins'     => $item['wins'],
                    'win_rate' => round(($item['wins'] / max(1, $item['picks'])) * 100, 1),
                ];
            }

            // Hitung persentase win rate counter head-to-head
            $computedCounters = [];
            foreach ($leagueCounterMatchups as $k => $item) {
                $computedCounters[$k] = [
                    'hero'     => $item['hero'],
                    'enemy'    => $item['enemy'],
                    'matches'  => $item['matches'],
                    'wins'     => $item['wins'],
                    'losses'   => $item['matches'] - $item['wins'],
                    'win_rate' => round(($item['wins'] / max(1, $item['matches'])) * 100, 1),
                ];
            }

            self::$leagueSynergiesAndCountersCache = [
                'synergies' => $computedSynergies,
                'counters'  => $computedCounters,
            ];

            return self::$leagueSynergiesAndCountersCache;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Error computing league synergies/counters: " . $e->getMessage());
            return ['synergies' => [], 'counters' => []];
        }
    }

    /**
     * Mencari 2-3 pertandingan asli turnamen MPL ID S18 yang paling mirip dengan draft saat ini.
     * Prioritas: match milik tim yang dipilih (team_name) dengan irisan hero pick terbanyak.
     * Jika hero pick belum ada di simulator, kembalikan 3 pertandingan terbaik / terbaru tim tersebut.
     *
     * @param array $currentPicks Hero yang sedang di-pick di simulator
     * @param string|null $teamInput Nama tim yang dipilih (default 'Alter Ego')
     * @param int $limit Jumlah game yang dikembalikan (default 3)
     * @return array
     */
    public function getSimilarMatches(array $currentPicks = [], ?string $teamInput = 'Alter Ego', int $limit = 3): array
    {
        $teamName = null;
        if ($teamInput === null) {
            $teamName = 'Alter Ego';
        } elseif (trim($teamInput) !== '') {
            $teamName = $this->normalizeTeamName($teamInput) ?: 'Alter Ego';
        }

        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('match_games') || !\Illuminate\Support\Facades\Schema::hasTable('match_datasets')) {
                return [];
            }
        } catch (\Throwable $e) {
            return [];
        }

        $cleanCurrentPicks = [];
        foreach ($currentPicks as $p) {
            if (!is_scalar($p)) {
                continue;
            }
            $trimmed = strtolower(trim((string) $p));
            if ($trimmed !== '') {
                $cleanCurrentPicks[] = $trimmed;
            }
        }

        $limit = max(1, min(20, $limit));

        if ($teamName === null && empty($cleanCurrentPicks)) {
            return [];
        }

        $query = MatchGame::with('dataset')
            ->whereNotNull('team_1_picks')
            ->where('team_1_picks', '!=', '[]')
            ->where('team_1_picks', '!=', '');

        if ($teamName !== null && $teamName !== '') {
            $escapedTeamName = addcslashes($teamName, '%_\\');
            $query->whereHas('dataset', function($sub) use ($escapedTeamName) {
                $sub->where('team_1_name', 'like', "%{$escapedTeamName}%")
                    ->orWhere('team_2_name', 'like', "%{$escapedTeamName}%");
            });
        }

        $games = $query->get();

        if ($games->isEmpty()) {
            return [];
        }

        $csv = app(CsvDataService::class);
        $scored = [];
        foreach ($games as $game) {
            $dataset = $game->dataset;
            $t1Name = $dataset->team_1_name ?? 'Team 1';
            $t2Name = $dataset->team_2_name ?? 'Team 2';

            if ($teamName !== null) {
                $isTeam1 = (stripos($t1Name, $teamName) !== false);
            } else {
                $p1 = is_array($game->team_1_picks) ? array_map(fn($p) => strtolower(trim((string)$p)), $game->team_1_picks) : [];
                $p2 = is_array($game->team_2_picks) ? array_map(fn($p) => strtolower(trim((string)$p)), $game->team_2_picks) : [];
                $m1 = count(array_intersect($cleanCurrentPicks, $p1));
                $m2 = count(array_intersect($cleanCurrentPicks, $p2));
                $isTeam1 = ($m1 >= $m2);
            }

            $myPicks = $isTeam1 ? $game->team_1_picks : $game->team_2_picks;
            $enemyPicks = $isTeam1 ? $game->team_2_picks : $game->team_1_picks;

            if (empty($myPicks) || !is_array($myPicks)) {
                continue;
            }

            $myStatus = $isTeam1 ? ($game->team_1_status ?? 'W') : ($game->team_2_status ?? 'L');
            $enemyStatus = ($myStatus === 'W') ? 'L' : 'W';

            $myPicksClean = array_map(fn($p) => strtolower(trim((string)$p)), $myPicks);
            $matchingHeroes = !empty($cleanCurrentPicks) ? array_values(array_intersect($cleanCurrentPicks, $myPicksClean)) : [];
            $matchCount = count($matchingHeroes);

            // Jaccard Similarity Coefficient: J(A, B) = |A ∩ B| / |A ∪ B|
            $unionHeroes = !empty($cleanCurrentPicks)
                ? array_values(array_unique(array_merge($cleanCurrentPicks, $myPicksClean)))
                : $myPicksClean;
            $unionCount = count($unionHeroes);

            $jaccard = ($unionCount > 0 && !empty($cleanCurrentPicks)) ? ($matchCount / $unionCount) : 0.0;
            $similarityPercentage = round($jaccard * 100, 1) . '%';

            $stage = !empty($dataset->formatted_stage_name) ? $dataset->formatted_stage_name : (!empty($dataset->stage_name) ? $dataset->stage_name : 'Regular Season');
            $score = ($dataset && $dataset->team_1_score !== null && $dataset->team_2_score !== null)
                ? "{$dataset->team_1_score} : {$dataset->team_2_score}"
                : "Game {$game->game_number}";
            $duration = !empty($game->duration) ? $game->duration : '-';

            $teamPicksWithPortraits = array_map(function($p) use ($csv) {
                return [
                    'name'     => $p,
                    'portrait' => $csv->resolveHeroPortrait($p),
                ];
            }, array_values($myPicks));

            $enemyPicksWithPortraits = array_map(function($p) use ($csv) {
                return [
                    'name'     => $p,
                    'portrait' => $csv->resolveHeroPortrait($p),
                ];
            }, is_array($enemyPicks) ? array_values($enemyPicks) : []);

            $scored[] = [
                'game_id'                   => $game->id,
                'match_id'                  => $game->match_id ?? ($dataset->match_id ?? 'M-MPL'),
                'game_number'               => $game->game_number,
                'stage'                     => $stage,
                'team_1_name'               => $t1Name,
                'team_2_name'               => $t2Name,
                'team_1_logo'               => getTeamLogo($t1Name),
                'team_2_logo'               => getTeamLogo($t2Name),
                'score'                     => $score,
                'team_status'               => $myStatus,
                'enemy_status'              => $enemyStatus,
                'status_label'              => ($myStatus === 'W') ? 'MENANG' : 'KALAH',
                'duration'                  => $duration,
                'team_picks'                => array_values($myPicks),
                'enemy_picks'               => is_array($enemyPicks) ? array_values($enemyPicks) : [],
                'team_picks_with_portraits' => $teamPicksWithPortraits,
                'enemy_picks_with_portraits'=> $enemyPicksWithPortraits,
                'jaccard_similarity'        => round($jaccard, 4),
                'similarity_percentage'     => $similarityPercentage,
                'matched_count'             => $matchCount,
                'matched_label'             => $matchCount > 0 ? "Kemiripan {$similarityPercentage}" : "Pertandingan Referensi",
                'matching_heroes'           => $matchingHeroes,
                'is_win'                    => ($myStatus === 'W'),
                'vod_url'                   => $dataset ? $game->resolveVodUrl($dataset) : null,
            ];
        }

        // Sorting:
        // Jika ada hero terpilih di simulator, urutkan dari Jaccard Similarity tertinggi, lalu matched_count, lalu game menang (W), lalu id terbaru
        // Jika simulator kosong, utamakan game menang (W), lalu id terbaru
        usort($scored, function($a, $b) use ($cleanCurrentPicks) {
            if (!empty($cleanCurrentPicks)) {
                if ($b['jaccard_similarity'] !== $a['jaccard_similarity']) {
                    return $b['jaccard_similarity'] <=> $a['jaccard_similarity'];
                }
                if ($b['matched_count'] !== $a['matched_count']) {
                    return $b['matched_count'] <=> $a['matched_count'];
                }
            }
            if ($b['is_win'] !== $a['is_win']) {
                return $b['is_win'] ? 1 : -1;
            }
            return $b['game_id'] <=> $a['game_id'];
        });

        return array_slice($scored, 0, $limit);
    }
}
