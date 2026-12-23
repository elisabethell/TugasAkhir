<?php

namespace App\Console\Commands;

use App\Models\MatchGame;
use App\Services\CsvDataService;
use App\Services\DraftRecommendationService;
use App\Services\TeamDraftDnaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class EvaluateRevisionCommand extends Command
{
    protected $signature = 'draft:revision-eval';

    protected $description = 'Eksperimen evaluasi revisi sidang: draft-order leakage, sensitivitas bobot S_dna, temporal split, small-sample bias, dan ablasi kriteria';

    public function handle(
        CsvDataService $csvService,
        TeamDraftDnaService $teamDnaService
    ): int {
        $this->newLine();
        $this->line(' <bg=red;fg=white;options=bold> METASCOUT : LAND OF DAWN </><fg=gray> • Revision Thesis Evaluation Suite (draft:revision-eval)</>');
        $this->newLine();

        $allGames = MatchGame::with('dataset')
            ->whereNotNull('team_1_picks')
            ->where('team_1_picks', '!=', '[]')
            ->where('team_1_picks', '!=', '')
            ->whereNotNull('team_2_picks')
            ->where('team_2_picks', '!=', '[]')
            ->where('team_2_picks', '!=', '')
            ->orderBy('id', 'asc')
            ->get();

        if ($allGames->isEmpty()) {
            $this->error(' Tidak ada data pertandingan turnamen yang valid di database.');
            return Command::FAILURE;
        }

        $evalCases = [];
        $regularGames = collect();
        $playoffCases = [];
        $blueSideWinners = 0;
        $redSideWinners = 0;

        foreach ($allGames as $game) {
            $dataset = $game->dataset;
            $stageName = (string) ($dataset->stage_name ?? '');
            $isRegular = stripos($stageName, 'Regular Season') !== false;
            if ($isRegular) {
                $regularGames->push($game);
            }

            $isTeam1Win = ($game->team_1_status === 'W');
            $isTeam2Win = ($game->team_2_status === 'W');
            if (!$isTeam1Win && !$isTeam2Win) {
                continue;
            }

            $allyPicks = $isTeam1Win ? $game->team_1_picks : $game->team_2_picks;
            $enemyPicks = $isTeam1Win ? $game->team_2_picks : $game->team_1_picks;
            if (!is_array($allyPicks) || count($allyPicks) < 5 || !is_array($enemyPicks) || count($enemyPicks) < 5) {
                continue;
            }

            $rawTeamName = $isTeam1Win ? ($dataset->team_1_name ?? '') : ($dataset->team_2_name ?? '');
            $teamName = $teamDnaService->normalizeTeamName($rawTeamName) ?: $rawTeamName;
            $winnerSide = strtolower(trim((string) ($isTeam1Win ? ($game->team_1_side ?? '') : ($game->team_2_side ?? ''))));

            if ($winnerSide === 'blue') {
                $blueSideWinners++;
            } elseif ($winnerSide === 'red') {
                $redSideWinners++;
            }

            $banned = array_values(array_unique(array_filter(array_map('trim', array_merge(
                is_array($game->team_1_bans) ? $game->team_1_bans : [],
                is_array($game->team_2_bans) ? $game->team_2_bans : []
            )))));

            $case = [
                'game_id'      => (int) $game->id,
                'team_name'    => $teamName,
                'winner_side'  => $winnerSide,
                'is_regular'   => $isRegular,
                'map_type'     => $game->map_type ?? null,
                'ally_picks'   => array_slice($allyPicks, 0, 4),
                'enemy_picks'  => array_slice($enemyPicks, 0, 5),
                'banned'       => $banned,
                'ground_truth' => trim((string) $allyPicks[4]),
            ];

            $evalCases[] = $case;
            if (!$isRegular) {
                $playoffCases[] = $case;
            }
        }

        $totalGamesCount = count($evalCases);
        $evaluator = new RevisionEvaluationService($csvService, $teamDnaService, $allGames);

        $this->info('=== BLOK 1: UJI DRAFT-ORDER LEAKAGE (215 GAME, LOO STRICT ANTI-LEAK) ===');
        $this->line(" Distribusi Sisi Pemenang ({$totalGamesCount} Game): <fg=cyan>Blue Side = {$blueSideWinners} game</> | <fg=magenta>Red Side = {$redSideWinners} game</>");
        $leakageRows = [
            $this->runCaseSuite(
                'Skenario A: 5 Hero Lawan (Standar)',
                $evalCases,
                fn (array $case) => $evaluator->evaluateCustom(
                    allyPicks: $case['ally_picks'],
                    enemyPicks: $case['enemy_picks'],
                    bannedHeroes: $case['banned'],
                    teamName: $case['team_name'],
                    mapType: $case['map_type'],
                    excludeMapGameId: $case['game_id'],
                    excludeMapHero: $case['ground_truth'],
                    weights: [0.25, 0.25, 0.25, 0.25],
                    mShrinkage: 5
                )
            ),
            $this->runCaseSuite(
                'Skenario B: Strict Draft-Order (Blue=4 lawan, Red=5 lawan)',
                $evalCases,
                fn (array $case) => $evaluator->evaluateCustom(
                    allyPicks: $case['ally_picks'],
                    enemyPicks: ($case['winner_side'] === 'blue') ? array_slice($case['enemy_picks'], 0, 4) : $case['enemy_picks'],
                    bannedHeroes: $case['banned'],
                    teamName: $case['team_name'],
                    mapType: $case['map_type'],
                    excludeMapGameId: $case['game_id'],
                    excludeMapHero: $case['ground_truth'],
                    weights: [0.25, 0.25, 0.25, 0.25],
                    mShrinkage: 5
                )
            ),
        ];
        $this->table(['Skenario', 'HR@1', 'HR@3', 'HR@5', 'HR@10', 'MRR'], $leakageRows);
        $this->newLine();

        $this->info('=== BLOK 2: UJI SENSITIVITAS BOBOT S_dna (215 GAME, LOO, m=5, respect_ban=0.25, ban_map=0.50) ===');
        $weightConfigs = [
            ['[0.25, 0.25, 0.25, 0.25]',       [0.25, 0.25, 0.25, 0.25]],
            ['[0.35, 0.2167, 0.2167, 0.2167]', [0.35, 0.2167, 0.2167, 0.2167]],
            ['[0.40, 0.20, 0.20, 0.20]',       [0.40, 0.20, 0.20, 0.20]],
            ['[0.50, 0.1667, 0.1667, 0.1667]', [0.50, 0.1667, 0.1667, 0.1667]],
            ['[0.60, 0.1333, 0.1333, 0.1333]', [0.60, 0.1333, 0.1333, 0.1333]],
            ['[0.70, 0.10, 0.10, 0.10]',       [0.70, 0.10, 0.10, 0.10]],
        ];
        $weightRows = [];
        foreach ($weightConfigs as [$label, $w]) {
            $weightRows[] = $this->runCaseSuite(
                $label,
                $evalCases,
                fn (array $case) => $evaluator->evaluateCustom(
                    allyPicks: $case['ally_picks'],
                    enemyPicks: $case['enemy_picks'],
                    bannedHeroes: $case['banned'],
                    teamName: $case['team_name'],
                    mapType: $case['map_type'],
                    excludeMapGameId: $case['game_id'],
                    excludeMapHero: $case['ground_truth'],
                    weights: $w,
                    mShrinkage: 5
                )
            );
        }
        $this->table(['Bobot [S_dna, S_comp, S_counter, S_map]', 'HR@1', 'HR@3', 'HR@5', 'HR@10', 'MRR'], $weightRows);
        $this->newLine();

        $this->info('=== BLOK 3A: TEMPORAL SPLIT (REGULAR SEASON -> PLAYOFFS) ===');
        $trainCount = $regularGames->count();
        $testCount = count($playoffCases);
        $this->line(" Data Latih (Regular Season): <fg=green>{$trainCount} game</> | Data Uji (Playoffs): <fg=yellow>{$testCount} game</>");

        $temporalEvaluator = new RevisionEvaluationService($csvService, $teamDnaService, $regularGames);
        $temporalRows = [];
        foreach ([0, 2, 5, 10] as $mVal) {
            $temporalRows[] = $this->runCaseSuite(
                "m = {$mVal}",
                $playoffCases,
                fn (array $case) => $temporalEvaluator->evaluateCustom(
                    allyPicks: $case['ally_picks'],
                    enemyPicks: $case['enemy_picks'],
                    bannedHeroes: $case['banned'],
                    teamName: $case['team_name'],
                    mapType: $case['map_type'],
                    excludeMapGameId: null,
                    excludeMapHero: null,
                    weights: [0.25, 0.25, 0.25, 0.25],
                    mShrinkage: $mVal
                )
            );
        }
        $this->table(['Parameter Shrinkage', 'HR@1', 'HR@3', 'HR@5', 'HR@10', 'MRR'], $temporalRows);
        $this->newLine();

        $this->info('=== BLOK 3B: CONTOH SMALL-SAMPLE BIAS HEAD-TO-HEAD (games <= 2) ===');
        $biasRows = $evaluator->extractSmallSampleExamples(8);
        $this->table(
            ['Hero', 'Lawan', 'Games', 'Wins', 'S_counter (m=0)', 'W_global(h)', 'S_counter (m=5)'],
            $biasRows
        );
        $this->newLine();

        $this->info('=== BLOK 4: UJI ABLASI KRITERIA TAKTIS VS KEBIASAAN TIM (215 GAME, LOO, m=5) ===');
        $ablationConfigs = [
            ['S_dna saja',                                                   [1.0, 0.0, 0.0, 0.0]],
            ['S_comp saja',                                                  [0.0, 1.0, 0.0, 0.0]],
            ['S_counter saja',                                               [0.0, 0.0, 1.0, 0.0]],
            ['S_map saja',                                                   [0.0, 0.0, 0.0, 1.0]],
            ['3 Kriteria Taktis tanpa S_dna (S_comp + S_counter + S_map 1/3)', [0.0, 1 / 3, 1 / 3, 1 / 3]],
            ['Model Final (4 kriteria, bobot 1/4)',                          [0.25, 0.25, 0.25, 0.25]],
        ];
        $ablationRows = [];
        foreach ($ablationConfigs as [$label, $w]) {
            $ablationRows[] = $this->runCaseSuite(
                $label,
                $evalCases,
                fn (array $case) => $evaluator->evaluateCustom(
                    allyPicks: $case['ally_picks'],
                    enemyPicks: $case['enemy_picks'],
                    bannedHeroes: $case['banned'],
                    teamName: $case['team_name'],
                    mapType: $case['map_type'],
                    excludeMapGameId: $case['game_id'],
                    excludeMapHero: $case['ground_truth'],
                    weights: $w,
                    mShrinkage: 5
                )
            );
        }
        $this->table(['Konfigurasi Kriteria', 'HR@1', 'HR@3', 'HR@5', 'HR@10', 'MRR'], $ablationRows);
        $this->newLine();

        return Command::SUCCESS;
    }

    protected function runCaseSuite(string $label, array $cases, callable $runner): array
    {
        $total = count($cases);
        if ($total === 0) {
            return [$label, '0.00%', '0.00%', '0.00%', '0.00%', '0.0000'];
        }

        $hit1 = 0;
        $hit3 = 0;
        $hit5 = 0;
        $hit10 = 0;
        $mrrSum = 0.0;

        foreach ($cases as $case) {
            $res = $runner($case);
            $top10 = array_map(
                fn ($r) => strtolower(trim((string) $r['hero'])),
                $res['recommendations'] ?? []
            );
            $rankFound = array_search(strtolower($case['ground_truth']), $top10, true);

            if ($rankFound !== false) {
                $mrrSum += 1.0 / ($rankFound + 1);
                if ($rankFound < 1) {
                    $hit1++;
                }
                if ($rankFound < 3) {
                    $hit3++;
                }
                if ($rankFound < 5) {
                    $hit5++;
                }
                if ($rankFound < 10) {
                    $hit10++;
                }
            }
        }

        return [
            $label,
            number_format(($hit1 / $total) * 100, 2) . '%',
            number_format(($hit3 / $total) * 100, 2) . '%',
            number_format(($hit5 / $total) * 100, 2) . '%',
            number_format(($hit10 / $total) * 100, 2) . '%',
            number_format($mrrSum / $total, 4),
        ];
    }
}

class RevisionEvaluationService extends DraftRecommendationService
{
    protected ?array $cachedCatalog = null;

    /** @var \Illuminate\Support\Collection */
    protected $sourceGames;

    public function __construct(
        CsvDataService $csvService,
        TeamDraftDnaService $teamDnaService,
        $sourceGames
    ) {
        parent::__construct($csvService, $teamDnaService);
        $this->sourceGames = $sourceGames;
    }

    protected function loadHeroCatalog(): array
    {
        if ($this->cachedCatalog !== null) {
            return $this->cachedCatalog;
        }
        $this->cachedCatalog = parent::loadHeroCatalog();
        return $this->cachedCatalog;
    }

    protected function aggregateMplMatchStats(
        ?string $teamName,
        array $heroByKey,
        ?int $excludeMapGameId = null,
        ?string $excludeMapHero = null
    ): array {
        $globalPickCounts = [];
        $globalBanCounts = [];
        $globalGameCounts = [];
        $globalWinCounts = [];
        $teamPickCounts = [];
        $teamOppBanCounts = [];
        $teamHeroLanes = [];
        $globalHeroLanes = [];
        $matchups = [];
        $globalWinningVectors = [];
        $teamWinningVectors = [];
        $totalGlobalPicks = 0;
        $totalGlobalBans = 0;
        $totalTeamPicks = 0;
        $totalTeamOppBans = 0;
        $mapHeroStats = [];
        $mapBanCounts = [];
        $mapTotalPicks = [];
        $mapTotalBans = [];
        $mapDisplayNames = [];
        $teamMapStats = [];
        $teamTotalGames = 0;
        $teamTotalWins = 0;
        $excludeMapHeroKey = ($excludeMapHero !== null && trim($excludeMapHero) !== '') ? $this->heroKey($excludeMapHero) : null;

        foreach ($this->sourceGames as $game) {
            if ($excludeMapGameId !== null && (int) $game->id === $excludeMapGameId) {
                continue;
            }

            $dataset = $game->dataset;
            $t1Name = $dataset->team_1_name ?? '';
            $t2Name = $dataset->team_2_name ?? '';

            $p1 = is_array($game->team_1_picks) ? $this->sanitizeNames($game->team_1_picks) : [];
            $p2 = is_array($game->team_2_picks) ? $this->sanitizeNames($game->team_2_picks) : [];
            if (empty($p1) || empty($p2)) {
                continue;
            }

            $b1 = is_array($game->team_1_bans) ? $this->sanitizeNames($game->team_1_bans) : [];
            $b2 = is_array($game->team_2_bans) ? $this->sanitizeNames($game->team_2_bans) : [];

            $t1Win = (($game->team_1_status ?? '') === 'W');
            $t2Win = (($game->team_2_status ?? '') === 'W');

            $gameMap = $this->normalizeMapName($game->map_type ?? null);
            $gMapKey = $gameMap !== null ? $this->mapKey($gameMap) : null;
            if ($gMapKey !== null) {
                $mapDisplayNames[$gMapKey] = $mapDisplayNames[$gMapKey] ?? $gameMap;
            }

            $t1IsSelected = $teamName !== null && $this->matchesTeamName($t1Name, $teamName);
            $t2IsSelected = $teamName !== null && $this->matchesTeamName($t2Name, $teamName);

            $sides = [
                ['picks' => $p1, 'enemy' => $p2, 'opp_bans' => $b2, 'win' => $t1Win, 'is_team' => $t1IsSelected],
                ['picks' => $p2, 'enemy' => $p1, 'opp_bans' => $b1, 'win' => $t2Win, 'is_team' => $t2IsSelected],
            ];

            foreach ($sides as $side) {
                $sideVectors = [];

                if ($side['is_team']) {
                    $teamTotalGames++;
                    if ($side['win']) {
                        $teamTotalWins++;
                    }
                    if ($gMapKey !== null) {
                        if (!isset($teamMapStats[$gMapKey])) {
                            $teamMapStats[$gMapKey] = ['games' => 0, 'wins' => 0];
                        }
                        $teamMapStats[$gMapKey]['games']++;
                        if ($side['win']) {
                            $teamMapStats[$gMapKey]['wins']++;
                        }
                    }
                }

                foreach ($side['opp_bans'] as $banName) {
                    $bKey = $this->heroKey($banName);
                    if ($bKey === '') {
                        continue;
                    }

                    $globalBanCounts[$bKey] = ($globalBanCounts[$bKey] ?? 0) + 1;
                    $totalGlobalBans++;

                    if ($side['is_team']) {
                        $teamOppBanCounts[$bKey] = ($teamOppBanCounts[$bKey] ?? 0) + 1;
                        $totalTeamOppBans++;
                    }

                    if ($gMapKey !== null) {
                        $skipBanAntiLeak = ($excludeMapGameId !== null && (int) $game->id === $excludeMapGameId && $excludeMapHeroKey !== null && $bKey === $excludeMapHeroKey);
                        if (!$skipBanAntiLeak) {
                            $mapBanCounts[$gMapKey][$bKey] = ($mapBanCounts[$gMapKey][$bKey] ?? 0) + 1;
                            $mapTotalBans[$gMapKey] = ($mapTotalBans[$gMapKey] ?? 0) + 1;
                        }
                    }
                }

                foreach ($side['picks'] as $pickIdx => $pickName) {
                    $hKey = $this->heroKey($pickName);
                    if ($hKey === '') {
                        continue;
                    }

                    $slotLane = self::STANDARD_LANES[$pickIdx] ?? null;
                    $globalPickCounts[$hKey] = ($globalPickCounts[$hKey] ?? 0) + 1;
                    $globalGameCounts[$hKey] = ($globalGameCounts[$hKey] ?? 0) + 1;
                    if ($slotLane !== null) {
                        $globalHeroLanes[$hKey][$slotLane] = ($globalHeroLanes[$hKey][$slotLane] ?? 0) + 1;
                    }
                    if ($side['win']) {
                        $globalWinCounts[$hKey] = ($globalWinCounts[$hKey] ?? 0) + 1;
                    }
                    $totalGlobalPicks++;

                    if ($side['is_team']) {
                        $teamPickCounts[$hKey] = ($teamPickCounts[$hKey] ?? 0) + 1;
                        if ($slotLane !== null) {
                            $teamHeroLanes[$hKey][$slotLane] = ($teamHeroLanes[$hKey][$slotLane] ?? 0) + 1;
                        }
                        $totalTeamPicks++;
                    }

                    if ($gMapKey !== null) {
                        $skipMapForAntiLeak = ($excludeMapGameId !== null && (int) $game->id === $excludeMapGameId && $excludeMapHeroKey !== null && $hKey === $excludeMapHeroKey);
                        if (!$skipMapForAntiLeak) {
                            if (!isset($mapHeroStats[$gMapKey][$hKey])) {
                                $mapHeroStats[$gMapKey][$hKey] = ['picks' => 0, 'wins' => 0];
                            }
                            $mapHeroStats[$gMapKey][$hKey]['picks']++;
                            if ($side['win']) {
                                $mapHeroStats[$gMapKey][$hKey]['wins']++;
                            }
                            $mapTotalPicks[$gMapKey] = ($mapTotalPicks[$gMapKey] ?? 0) + 1;
                        }
                    }

                    $sideVectors[] = $this->extractNormalizedAttributes($heroByKey[$hKey] ?? null);

                    foreach ($side['enemy'] as $enemyName) {
                        $eKey = $this->heroKey($enemyName);
                        if ($eKey === '') {
                            continue;
                        }
                        if (!isset($matchups[$hKey][$eKey])) {
                            $matchups[$hKey][$eKey] = ['games' => 0, 'wins' => 0];
                        }
                        $matchups[$hKey][$eKey]['games']++;
                        if ($side['win']) {
                            $matchups[$hKey][$eKey]['wins']++;
                        }
                    }
                }

                if ($side['win'] && !empty($sideVectors)) {
                    $compMean = $this->meanVector($sideVectors);
                    $globalWinningVectors[] = $compMean;
                    if ($side['is_team']) {
                        $teamWinningVectors[] = $compMean;
                    }
                }
            }

            if ($gMapKey !== null) {
                $mapDisplayNames[$gMapKey . '_games'] = ($mapDisplayNames[$gMapKey . '_games'] ?? 0) + 1;
            }
        }

        return [
            'global_pick_counts'     => $globalPickCounts,
            'global_ban_counts'      => $globalBanCounts,
            'global_game_counts'     => $globalGameCounts,
            'global_win_counts'      => $globalWinCounts,
            'team_pick_counts'       => $teamPickCounts,
            'team_opp_ban_counts'    => $teamOppBanCounts,
            'team_hero_lanes'        => $teamHeroLanes,
            'global_hero_lanes'      => $globalHeroLanes,
            'matchups'               => $matchups,
            'global_winning_vectors' => $globalWinningVectors,
            'team_winning_vectors'   => $teamWinningVectors,
            'total_global_picks'     => $totalGlobalPicks,
            'total_global_bans'      => $totalGlobalBans,
            'total_team_picks'       => $totalTeamPicks,
            'total_team_opp_bans'    => $totalTeamOppBans,
            'map_hero_stats'         => $mapHeroStats,
            'map_ban_counts'         => $mapBanCounts,
            'map_total_picks'        => $mapTotalPicks,
            'map_total_bans'         => $mapTotalBans,
            'map_display_names'      => $mapDisplayNames,
            'team_map_stats'         => $teamMapStats,
            'team_total_games'       => $teamTotalGames,
            'team_total_wins'        => $teamTotalWins,
        ];
    }

    public function evaluateCustom(
        array $allyPicks,
        array $enemyPicks,
        array $bannedHeroes,
        ?string $teamName,
        ?string $mapType,
        ?int $excludeMapGameId,
        ?string $excludeMapHero,
        array $weights,
        int $mShrinkage = 5
    ): array {
        $cleanAlly = $this->sanitizeNames($allyPicks);
        $cleanEnemy = $this->sanitizeNames($enemyPicks);
        $cleanBanned = $this->sanitizeNames($bannedHeroes);

        $normalizedTeam = ($teamName !== null && trim($teamName) !== '')
            ? $this->teamDnaService->normalizeTeamName($teamName)
            : null;
        $normalizedMap = $this->normalizeMapName($mapType);

        $allHeroes = $this->loadHeroCatalog();
        $heroByKey = [];
        foreach ($allHeroes as $hero) {
            $heroByKey[$this->heroKey($hero->hero_name)] = $hero;
        }

        $matchAgg = $this->aggregateMplMatchStats($normalizedTeam, $heroByKey, $excludeMapGameId, $excludeMapHero);

        $excludedKeys = [];
        foreach (array_merge($cleanBanned, $cleanAlly, $cleanEnemy) as $exName) {
            $excludedKeys[$this->heroKey($exName)] = true;
        }

        $allAvailableCandidates = [];
        foreach ($allHeroes as $hero) {
            $key = $this->heroKey($hero->hero_name);
            if (!isset($excludedKeys[$key])) {
                $allAvailableCandidates[$key] = $hero;
            }
        }

        $filledLanes = [];
        foreach ($cleanAlly as $allyName) {
            $normLane = null;
            $aKey = $this->heroKey($allyName);
            $allyHero = $heroByKey[$aKey] ?? null;
            if ($allyHero && !empty($allyHero->lane_1)) {
                $normLane = $this->normalizeLaneName($allyHero->lane_1);
            }
            $teamLaneHist = $matchAgg['team_hero_lanes'][$aKey] ?? [];
            if ((!$normLane || in_array($normLane, $filledLanes, true)) && !empty($teamLaneHist)) {
                arsort($teamLaneHist);
                foreach ($teamLaneHist as $histLane => $histCnt) {
                    if ($histCnt > 0 && !in_array($histLane, $filledLanes, true)) {
                        $normLane = $histLane;
                        break;
                    }
                }
            }
            if ($normLane && !in_array($normLane, $filledLanes, true)) {
                $filledLanes[] = $normLane;
            }
        }

        $neededLanes = array_values(array_diff(self::STANDARD_LANES, $filledLanes));
        $allyCount = count($cleanAlly);
        $candidates = [];

        if (!empty($neededLanes) && $allyCount < 5) {
            foreach ($allAvailableCandidates as $key => $hero) {
                $normL1 = $this->normalizeLaneName($hero->lane_1 ?? null);
                $normL2 = $this->normalizeLaneName($hero->lane_2 ?? null);
                $matchesL1 = $normL1 && in_array($normL1, $neededLanes, true);
                $matchesL2 = $normL2 && in_array($normL2, $neededLanes, true) && $this->supportsSecondaryLane($hero, $normL2);

                $teamLaneCounts = $matchAgg['team_hero_lanes'][$key] ?? [];
                $bestTeamLanePicks = 0;
                foreach ($neededLanes as $nLane) {
                    $cnt = $teamLaneCounts[$nLane] ?? 0;
                    if ($cnt > $bestTeamLanePicks) {
                        $bestTeamLanePicks = $cnt;
                    }
                }
                if ($matchesL1 || $matchesL2 || $bestTeamLanePicks > 0) {
                    $candidates[$key] = $hero;
                }
            }
        }

        if (empty($candidates)) {
            $candidates = $allAvailableCandidates;
        }

        $hasDna = ((float) ($weights[0] ?? 0.0)) > 0.0;
        $hasComp = ((float) ($weights[1] ?? 0.0)) > 0.0 && $allyCount > 0;
        $hasCounter = ((float) ($weights[2] ?? 0.0)) > 0.0 && count($cleanEnemy) > 0;
        $mapKey = $normalizedMap !== null ? $this->mapKey($normalizedMap) : null;
        $hasMap = ((float) ($weights[3] ?? 0.0)) > 0.0 && ($mapKey !== null);

        $rawAlpha = $hasDna ? (float) $weights[0] : 0.0;
        $rawBeta = $hasComp ? (float) $weights[1] : 0.0;
        $rawGamma = $hasCounter ? (float) $weights[2] : 0.0;
        $rawDelta = $hasMap ? (float) $weights[3] : 0.0;
        $weightSum = max(1e-9, $rawAlpha + $rawBeta + $rawGamma + $rawDelta);

        $wAlpha = $rawAlpha / $weightSum;
        $wBeta = $rawBeta / $weightSum;
        $wGamma = $rawGamma / $weightSum;
        $wDelta = $rawDelta / $weightSum;

        $m = max(0, $mShrinkage);
        $wDnaBan = self::DNA_RESPECT_BAN_WEIGHT;
        $wMapBan = self::MAP_BAN_WEIGHT;

        $targetProfile = $this->computeWinningTargetProfile(
            $matchAgg['team_winning_vectors'],
            $matchAgg['global_winning_vectors'],
            $m
        );

        $allyProfile = null;
        $currentGap = 0.0;
        if ($hasComp) {
            $allyVectors = [];
            foreach ($cleanAlly as $allyName) {
                $aKey = $this->heroKey($allyName);
                $allyVectors[] = $this->extractNormalizedAttributes($heroByKey[$aKey] ?? null);
            }
            $allyProfile = $this->meanVector($allyVectors);
            $currentGap = $this->l1Distance($targetProfile, $allyProfile);
        }

        $rawDna = [];
        $rawComp = [];
        $rawCounter = [];
        $rawMap = [];

        $totalGlobalPicks = $matchAgg['total_global_picks'];
        $totalGlobalBans = $matchAgg['total_global_bans'] ?? 0;
        $totalTeamPicks = $matchAgg['total_team_picks'];
        $totalTeamOppBans = $matchAgg['total_team_opp_bans'] ?? 0;

        $totalGlobalDnaEff = $totalGlobalPicks + ($wDnaBan * $totalGlobalBans);
        $totalTeamDnaEff = $totalTeamPicks + ($wDnaBan * $totalTeamOppBans);

        $mapTotalPicks = $hasMap ? ($matchAgg['map_total_picks'][$mapKey] ?? 0) : 0;
        $mapTotalBans = $hasMap ? ($matchAgg['map_total_bans'][$mapKey] ?? 0) : 0;
        $mapTotalWeighted = $mapTotalPicks + ($wMapBan * $mapTotalBans);
        $totalGlobalMapWeighted = $totalGlobalPicks + ($wMapBan * $totalGlobalBans);

        foreach ($candidates as $hKey => $hero) {
            $nGlobal = $matchAgg['global_pick_counts'][$hKey] ?? 0;
            $nGlobalBan = $matchAgg['global_ban_counts'][$hKey] ?? 0;

            if ($hasDna) {
                $nTeam = $matchAgg['team_pick_counts'][$hKey] ?? 0;
                $nTeamOppBan = $matchAgg['team_opp_ban_counts'][$hKey] ?? 0;
                $pGlobalDna = $totalGlobalDnaEff > 0
                    ? (($nGlobal + ($wDnaBan * $nGlobalBan)) / $totalGlobalDnaEff)
                    : 0.0;
                $nTeamEff = $nTeam + ($wDnaBan * $nTeamOppBan);
                $dnaDenom = $totalTeamDnaEff + $m;
                $rawDna[$hKey] = $dnaDenom > 0 ? (($nTeamEff + ($m * $pGlobalDna)) / $dnaDenom) : 0.0;
            }

            if ($hasComp && $allyProfile !== null) {
                $heroAttrs = $this->extractNormalizedAttributes($hero);
                $simulatedProfile = [];
                foreach (self::COACH_ATTRIBUTES as $attr) {
                    $simulatedProfile[$attr] = (($allyCount * $allyProfile[$attr]) + $heroAttrs[$attr]) / ($allyCount + 1);
                }
                $gapAfter = $this->l1Distance($targetProfile, $simulatedProfile);
                $rawComp[$hKey] = $currentGap - $gapAfter;
            }

            if ($hasCounter) {
                $hGamesGlobal = $matchAgg['global_game_counts'][$hKey] ?? 0;
                $hWinsGlobal = $matchAgg['global_win_counts'][$hKey] ?? 0;
                $wGlobal = $hGamesGlobal > 0 ? ($hWinsGlobal / $hGamesGlobal) : 0.5;
                $sumEnemyWr = 0.0;
                foreach ($cleanEnemy as $enemyName) {
                    $eKey = $this->heroKey($enemyName);
                    $h2h = $matchAgg['matchups'][$hKey][$eKey] ?? ['games' => 0, 'wins' => 0];
                    $denom = $h2h['games'] + $m;
                    $sumEnemyWr += $denom > 0 ? (($h2h['wins'] + ($m * $wGlobal)) / $denom) : $wGlobal;
                }
                $rawCounter[$hKey] = $sumEnemyWr / count($cleanEnemy);
            }

            if ($hasMap) {
                $mapStat = $matchAgg['map_hero_stats'][$mapKey][$hKey] ?? ['picks' => 0, 'wins' => 0];
                $picksInMap = (int) $mapStat['picks'];
                $bansInMap = (int) ($matchAgg['map_ban_counts'][$mapKey][$hKey] ?? 0);
                $weightedInMap = $picksInMap + ($wMapBan * $bansInMap);
                $pGlobalMap = $totalGlobalMapWeighted > 0
                    ? (($nGlobal + ($wMapBan * $nGlobalBan)) / $totalGlobalMapWeighted)
                    : 0.0;
                $mapDenom = $mapTotalWeighted + $m;
                $rawMap[$hKey] = $mapDenom > 0 ? (($weightedInMap + ($m * $pGlobalMap)) / $mapDenom) : 0.0;
            }
        }

        $normDna = $hasDna ? $this->minMaxNormalize($rawDna) : [];
        $normComp = $hasComp ? $this->minMaxNormalize($rawComp) : [];
        $normCounter = $hasCounter ? $this->minMaxNormalize($rawCounter) : [];
        $normMap = $hasMap ? $this->minMaxNormalize($rawMap) : [];

        $scoredResults = [];
        foreach ($candidates as $hKey => $hero) {
            $sDnaNorm = $hasDna ? ($normDna[$hKey] ?? 0.5) : 0.0;
            $sCompNorm = $hasComp ? ($normComp[$hKey] ?? 0.5) : 0.0;
            $sCounterNorm = $hasCounter ? ($normCounter[$hKey] ?? 0.5) : 0.0;
            $sMapNorm = $hasMap ? ($normMap[$hKey] ?? 0.5) : 0.0;

            $sawScore = ($wAlpha * $sDnaNorm)
                + ($wBeta * $sCompNorm)
                + ($wGamma * $sCounterNorm)
                + ($wDelta * $sMapNorm);

            $scoredResults[] = [
                'hero'      => $hero->hero_name,
                'saw_score' => round($sawScore, 4),
                'dna_raw'   => $hasDna ? round($rawDna[$hKey] ?? 0.0, 4) : 0.0,
            ];
        }

        usort($scoredResults, function (array $a, array $b) {
            if ($b['saw_score'] !== $a['saw_score']) {
                return $b['saw_score'] <=> $a['saw_score'];
            }
            if ($b['dna_raw'] !== $a['dna_raw']) {
                return $b['dna_raw'] <=> $a['dna_raw'];
            }
            return strcmp($a['hero'], $b['hero']);
        });

        return [
            'recommendations' => array_slice($scoredResults, 0, 10),
        ];
    }

    public function extractSmallSampleExamples(int $limit = 8): array
    {
        $allHeroes = $this->loadHeroCatalog();
        $heroByKey = [];
        foreach ($allHeroes as $hero) {
            $heroByKey[$this->heroKey($hero->hero_name)] = $hero;
        }

        $agg = $this->aggregateMplMatchStats(null, $heroByKey);
        $positives = [];
        $negatives = [];

        foreach ($agg['matchups'] as $hKey => $enemies) {
            $hGames = $agg['global_game_counts'][$hKey] ?? 0;
            $hWins = $agg['global_win_counts'][$hKey] ?? 0;
            if ($hGames < 5) {
                continue;
            }
            $wGlobal = $hWins / $hGames;
            $heroName = $heroByKey[$hKey]->hero_name ?? ucfirst($hKey);

            foreach ($enemies as $eKey => $stat) {
                $games = (int) $stat['games'];
                $wins = (int) $stat['wins'];
                if ($games < 1 || $games > 2) {
                    continue;
                }
                if ($wins !== $games && $wins !== 0) {
                    continue;
                }

                $enemyName = $heroByKey[$eKey]->hero_name ?? ucfirst($eKey);
                $rawScore = $wins / $games;
                $shrunkM5 = ($wins + (5 * $wGlobal)) / ($games + 5);

                $row = [
                    'sort_games'  => $games,
                    'sort_global' => $hGames,
                    'data'        => [
                        $heroName,
                        $enemyName,
                        $games,
                        $wins,
                        number_format($rawScore, 2),
                        number_format($wGlobal, 4),
                        number_format($shrunkM5, 4),
                    ],
                ];

                if ($wins === $games) {
                    $positives[] = $row;
                } else {
                    $negatives[] = $row;
                }
            }
        }

        usort($positives, fn ($a, $b) => [$b['sort_games'], $b['sort_global']] <=> [$a['sort_games'], $a['sort_global']]);
        usort($negatives, fn ($a, $b) => [$b['sort_games'], $b['sort_global']] <=> [$a['sort_games'], $a['sort_global']]);

        $half = (int) floor($limit / 2);
        $selected = [];
        $usedHeroes = [];

        foreach ($positives as $item) {
            if (count($selected) >= $half) {
                break;
            }
            $hName = $item['data'][0];
            if (isset($usedHeroes[$hName])) {
                continue;
            }
            $usedHeroes[$hName] = true;
            $selected[] = $item['data'];
        }

        foreach ($negatives as $item) {
            if (count($selected) >= $limit) {
                break;
            }
            $hName = $item['data'][0];
            if (isset($usedHeroes[$hName])) {
                continue;
            }
            $usedHeroes[$hName] = true;
            $selected[] = $item['data'];
        }

        return $selected;
    }
}
