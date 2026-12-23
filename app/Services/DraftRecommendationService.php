<?php

namespace App\Services;

use App\Models\Hero;
use App\Models\MapPool;
use App\Models\MatchGame;
use Illuminate\Support\Facades\Schema;

/**
 * DraftRecommendationService
 *
 * Mesin Rekomendasi Draft Pick berbasis 100% data turnamen & atribut hero:
 * Hybrid Simple Additive Weighting (SAW) + Bayesian Shrinkage + Jaccard Similar Matches
 * terintegrasi dengan dataset match_games (MPL ID S18) dan 5 atribut kuantitatif tabel heroes.
 * Tanpa rule RBR buatan ataupun daftar hero hardcode.
 */
class DraftRecommendationService
{
    protected CsvDataService $csvService;
    protected TeamDraftDnaService $teamDnaService;

    /**
     * Konstanta Bobot SAW (Equal Weighting 1/4 : 1/4 : 1/4 : 1/4 saat 4 kriteria aktif,
     * dinormalisasi otomatis ke 1/3 : 1/3 : 1/3 saat map belum dipilih) & Pseudo-count Bayesian Shrinkage.
     */
    public const ALPHA = 0.25;      // Bobot Draft DNA (Preferensi Tim)
    public const BETA = 0.25;       // Bobot Kecocokan Komposisi (5 Atribut Coach)
    public const GAMMA = 0.25;      // Bobot Counter Musuh (Head-to-Head)
    public const DELTA = 0.25;      // Bobot Weighted Presence Map (S_map)
    public const M_SHRINKAGE = 5;   // Pseudo-count (m) untuk Bayesian Shrinkage
    public const DNA_RESPECT_BAN_WEIGHT = 0.25; // Bobot Respect Ban lawan pada S_dna (Model 3)
    public const MAP_BAN_WEIGHT = 0.50;         // Bobot Ban di Map pada S_map (Varian B)

    public const STANDARD_MAPS = [
        'Flying Cloud',
        'Healing Turtle',
        'Revealing Wisps',
        'Broken Walls',
        'Standard Map',
        'Golden Turret',
        'Dangerous Grass',
        'Expanding Rivers',
    ];

    public const ACTIVE_MAPS_FALLBACK = [
        'Flying Cloud',
        'Healing Turtle',
        'Revealing Wisps',
        'Golden Turret',
    ];

    public const COACH_ATTRIBUTES = [
        'sustainability',
        'attack_power',
        'crowd_control',
        'mobility',
        'lane_control',
    ];

    /**
     * 5 Lane Standar Turnamen MLBB.
     */
    public const STANDARD_LANES = [
        'EXP Lane',
        'Jungle',
        'Mid Lane',
        'Gold Lane',
        'Roaming',
    ];

    public function __construct(CsvDataService $csvService, ?TeamDraftDnaService $teamDnaService = null)
    {
        $this->csvService = $csvService;
        $this->teamDnaService = $teamDnaService ?? app(TeamDraftDnaService::class);
    }

    /**
     * Menghitung Top N rekomendasi hero menggunakan arsitektur 4-lapis
     * Hybrid SAW + Bayesian Shrinkage berbasis dataset MPL ID S18 dan 5 atribut Coach.
     *
     * @param array       $allyPicks    Hero sekutu yang sudah di-pick
     * @param array       $enemyPicks   Hero musuh yang sudah di-pick
     * @param array       $bannedHeroes Hero yang sudah di-ban
     * @param string|null $teamName     Nama tim acuan Draft DNA (opsional)
     * @param int         $limit        Jumlah kandidat teratas yang dikembalikan (default: 10)
     * @return array
     */
    public function recommend(
        array $allyPicks = [],
        array $enemyPicks = [],
        array $bannedHeroes = [],
        ?string $teamName = null,
        int $limit = 10,
        array $allyLanes = [],
        ?string $mapType = null,
        ?int $excludeMapGameId = null,
        ?string $excludeMapHero = null,
        ?int $mShrinkage = null,
        ?float $respectBanWeight = null,
        ?float $mapBanWeight = null,
        ?array $activeCriteria = null
    ): array {
        $cleanAlly = $this->sanitizeNames($allyPicks);
        $cleanEnemy = $this->sanitizeNames($enemyPicks);
        $cleanBanned = $this->sanitizeNames($bannedHeroes);

        $normalizedTeam = null;
        if ($teamName !== null && trim($teamName) !== '') {
            $normalizedTeam = $this->teamDnaService->normalizeTeamName($teamName);
        }

        $normalizedMap = $this->normalizeMapName($mapType);

        // Ambil seluruh katalog hero (prioritaskan tabel heroes, fallback ke CsvDataService jika kosong)
        $allHeroes = $this->loadHeroCatalog();
        $heroByKey = [];
        foreach ($allHeroes as $hero) {
            $heroByKey[$this->heroKey($hero->hero_name)] = $hero;
        }

        // Agregasi data pertandingan MPL ID S18 lebih awal agar Layer 1 juga mengenal DNA lane historis tim
        $matchAgg = $this->aggregateMplMatchStats($normalizedTeam, $heroByKey, $excludeMapGameId, $excludeMapHero);

        // Lapisan 1 — Filter (Hard Constraint):
        // 1. Eksklusi hero yang sudah ada di banned_heroes, ally_picks, atau enemy_picks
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

        // 2. Deteksi lane yang sudah terisi berdasarkan ally_picks (override allyLanes, DNA lane tim bila unik, atau lane_1)
        $filledLanes = [];
        foreach ($cleanAlly as $idx => $allyName) {
            $normLane = null;
            if (!empty($allyLanes[$idx])) {
                $normLane = $this->normalizeLaneName($allyLanes[$idx]);
            }
            if (!$normLane) {
                $aKey = $this->heroKey($allyName);
                $allyHero = $heroByKey[$aKey] ?? null;
                if ($allyHero && !empty($allyHero->lane_1)) {
                    $normLane = $this->normalizeLaneName($allyHero->lane_1);
                }
                // Jika lane_1 belum terisi atau sudah dipakai oleh hero sekutu sebelumnya, cek histori DNA lane tim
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
            }
            if ($normLane && !in_array($normLane, $filledLanes, true)) {
                $filledLanes[] = $normLane;
            }
        }

        // 3. Hitung daftar needed_lanes = 5 lane standar dikurangi filled_lanes
        $neededLanes = array_values(array_diff(self::STANDARD_LANES, $filledLanes));

        // 4. Terapkan filter pada kandidat hero:
        // Jika needed_lanes masih ada (belum semua 5 lane terisi) dan ally_picks < 5:
        // loloskan kandidat jika:
        // - lane_1 berada di needed_lanes, ATAU
        // - lane_2 terverifikasi sebagai flex lane di kolom laning, ATAU
        // - tim terpilih secara historis pernah memainkan hero tersebut pada salah satu needed_lanes (Team-DNA Flex Lane).
        $allyCount = count($cleanAlly);
        $candidates = [];
        $matchedLanesByKey = [];

        if (!empty($neededLanes) && $allyCount < 5) {
            foreach ($allAvailableCandidates as $key => $hero) {
                $normL1 = $this->normalizeLaneName($hero->lane_1 ?? null);
                $normL2 = $this->normalizeLaneName($hero->lane_2 ?? null);

                $matchesL1 = $normL1 && in_array($normL1, $neededLanes, true);
                $matchesL2 = $normL2
                    && in_array($normL2, $neededLanes, true)
                    && $this->supportsSecondaryLane($hero, $normL2);

                $teamLaneCounts = $matchAgg['team_hero_lanes'][$key] ?? [];
                $bestTeamLane = null;
                $bestTeamLanePicks = 0;
                foreach ($neededLanes as $nLane) {
                    $cnt = $teamLaneCounts[$nLane] ?? 0;
                    if ($cnt > $bestTeamLanePicks) {
                        $bestTeamLanePicks = $cnt;
                        $bestTeamLane = $nLane;
                    }
                }
                $matchesTeamDnaLane = ($bestTeamLanePicks > 0);

                if ($matchesL1 || $matchesL2 || $matchesTeamDnaLane) {
                    $candidates[$key] = $hero;
                    if ($matchesTeamDnaLane) {
                        if ($matchesL1 && (($teamLaneCounts[$normL1] ?? 0) >= $bestTeamLanePicks)) {
                            $matchedLanesByKey[$key] = $normL1;
                        } else {
                            $matchedLanesByKey[$key] = $bestTeamLane;
                        }
                    } else {
                        $matchedLanesByKey[$key] = $matchesL1 ? $normL1 : $normL2;
                    }
                }
            }
        }

        // Fallback keamanan: jika ally_picks sudah 5 hero (atau semua lane sudah terisi),
        // atau jika hasil filter kosong: kembalikan ke semua kandidat hero yang belum di-ban/pick agar tidak menghasilkan array kosong
        if (empty($candidates)) {
            $candidates = $allAvailableCandidates;
        }

        $critList = is_array($activeCriteria) && !empty($activeCriteria)
            ? array_values(array_unique(array_map(fn ($c) => strtolower(trim((string) $c)), $activeCriteria)))
            : ['dna', 'comp', 'counter', 'map'];
        $isGlobalPickOnly = in_array('global_pick', $critList, true) && !in_array('dna', $critList, true);

        $hasDna = !$isGlobalPickOnly && in_array('dna', $critList, true);
        $hasComp = !$isGlobalPickOnly && in_array('comp', $critList, true) && count($cleanAlly) > 0;
        $hasCounter = !$isGlobalPickOnly && in_array('counter', $critList, true) && count($cleanEnemy) > 0;
        $mapKey = $normalizedMap !== null ? $this->mapKey($normalizedMap) : null;
        $hasMap = !$isGlobalPickOnly && in_array('map', $critList, true) && ($mapKey !== null);

        // Normalisasi ulang bobot SAW dinamis agar total bobot komponen aktif == 1.0
        // Saat map belum dipilih: (0.25, 0.25, 0.25, 0) -> (1/3, 1/3, 1/3, 0)
        // Saat 4 kriteria aktif: (0.25, 0.25, 0.25, 0.25) -> (1/4, 1/4, 1/4, 1/4)
        $rawAlpha = $hasDna ? self::ALPHA : 0.0;
        $rawBeta = $hasComp ? self::BETA : 0.0;
        $rawGamma = $hasCounter ? self::GAMMA : 0.0;
        $rawDelta = $hasMap ? self::DELTA : 0.0;
        $weightSum = max(1e-9, $rawAlpha + $rawBeta + $rawGamma + $rawDelta);

        $wAlpha = $rawAlpha / $weightSum;
        $wBeta = $rawBeta / $weightSum;
        $wGamma = $rawGamma / $weightSum;
        $wDelta = $rawDelta / $weightSum;

        $m = $mShrinkage !== null ? max(0, $mShrinkage) : self::M_SHRINKAGE;
        $wDnaBan = $respectBanWeight !== null ? max(0.0, $respectBanWeight) : self::DNA_RESPECT_BAN_WEIGHT;
        $wMapBan = $mapBanWeight !== null ? max(0.0, $mapBanWeight) : self::MAP_BAN_WEIGHT;

        // Hitung Target Profil Tim Pemenang T_k (dengan shrinkage jika sampel menang tim < 5)
        $targetProfile = $this->computeWinningTargetProfile(
            $matchAgg['team_winning_vectors'],
            $matchAgg['global_winning_vectors'],
            $m
        );

        // Hitung profil rata-rata tim sekutu saat ini A_k(C) dan jaraknya D(C)
        $allyCount = count($cleanAlly);
        $allyProfile = null;
        $currentGap = 0.0;

        if ($hasComp) {
            $allyVectors = [];
            foreach ($cleanAlly as $allyName) {
                $aKey = $this->heroKey($allyName);
                $allyHero = $heroByKey[$aKey] ?? null;
                $allyVectors[] = $this->extractNormalizedAttributes($allyHero);
            }
            $allyProfile = $this->meanVector($allyVectors);
            $currentGap = $this->l1Distance($targetProfile, $allyProfile);
        }

        // Lapisan 2 — Hitung komponen skor mentah S_dna, S_comp, S_counter, S_map per kandidat
        $rawDna = [];
        $rawComp = [];
        $rawCounter = [];
        $rawMap = [];
        $rawGlobalPick = [];
        $candidateMeta = [];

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
            // a. S_dna(h) — Model 3: Bayesian Shrinkage (picks + 0.25 * respect ban lawan)
            $nGlobal = $matchAgg['global_pick_counts'][$hKey] ?? 0;
            $nGlobalBan = $matchAgg['global_ban_counts'][$hKey] ?? 0;
            $nTeam = $matchAgg['team_pick_counts'][$hKey] ?? 0;
            $nTeamOppBan = $matchAgg['team_opp_ban_counts'][$hKey] ?? 0;

            $pGlobal = $totalGlobalPicks > 0 ? ($nGlobal / max(1, $totalGlobalPicks)) : 0.0;
            $rawGlobalPick[$hKey] = $pGlobal;

            $pGlobalDna = $totalGlobalDnaEff > 0
                ? (($nGlobal + ($wDnaBan * $nGlobalBan)) / $totalGlobalDnaEff)
                : 0.0;
            $nTeamEff = $nTeam + ($wDnaBan * $nTeamOppBan);
            $dnaDenom = $totalTeamDnaEff + $m;
            $sDna = $dnaDenom > 0 ? (($nTeamEff + ($m * $pGlobalDna)) / $dnaDenom) : 0.0;
            $rawDna[$hKey] = $sDna;

            // b. S_comp(h) — Penutupan Gap terhadap Target Profil Tim Pemenang T_k
            $heroAttrs = $this->extractNormalizedAttributes($hero);
            $sComp = 0.0;
            $gapAfter = null;

            if ($hasComp && $allyProfile !== null) {
                $simulatedProfile = [];
                foreach (self::COACH_ATTRIBUTES as $attr) {
                    $simulatedProfile[$attr] = (($allyCount * $allyProfile[$attr]) + $heroAttrs[$attr]) / ($allyCount + 1);
                }
                $gapAfter = $this->l1Distance($targetProfile, $simulatedProfile);
                $sComp = $currentGap - $gapAfter; // Delta(h) = D(C) - D(C+h)
                $rawComp[$hKey] = $sComp;
            }

            // c. S_counter(h) — Bayesian Shrinkage Win Rate vs Musuh
            $hGamesGlobal = $matchAgg['global_game_counts'][$hKey] ?? 0;
            $hWinsGlobal = $matchAgg['global_win_counts'][$hKey] ?? 0;
            $wGlobal = $hGamesGlobal > 0 ? ($hWinsGlobal / $hGamesGlobal) : 0.5;

            $sCounter = 0.0;
            $matchupDetails = [];

            if ($hasCounter) {
                $sumEnemyWr = 0.0;
                foreach ($cleanEnemy as $enemyName) {
                    $eKey = $this->heroKey($enemyName);
                    $h2h = $matchAgg['matchups'][$hKey][$eKey] ?? ['games' => 0, 'wins' => 0];
                    $gameVsE = $h2h['games'];
                    $winVsE = $h2h['wins'];
                    $counterDenom = $gameVsE + $m;
                    $wHat = $counterDenom > 0
                        ? (($winVsE + ($m * $wGlobal)) / $counterDenom)
                        : $wGlobal;
                    $sumEnemyWr += $wHat;

                    $matchupDetails[] = [
                        'enemy'       => $enemyName,
                        'games'       => $gameVsE,
                        'wins'        => $winVsE,
                        'shrunk_wr'   => round($wHat, 4),
                    ];
                }
                $sCounter = $sumEnemyWr / count($cleanEnemy);
                $rawCounter[$hKey] = $sCounter;
            }

            // d. S_map(h) — Varian B: Weighted Presence-Affinity (picks_map + 0.5 * bans_map, m=5)
            $picksInMap = 0;
            $bansInMap = 0;
            $weightedInMap = 0.0;
            $winsInMap = 0;
            $winRateInMap = null;
            $shrunkWrInMap = $wGlobal;
            $sMap = 0.0;

            if ($hasMap) {
                $mapStat = $matchAgg['map_hero_stats'][$mapKey][$hKey] ?? ['picks' => 0, 'wins' => 0];
                $picksInMap = (int) $mapStat['picks'];
                $winsInMap = (int) $mapStat['wins'];
                $bansInMap = (int) ($matchAgg['map_ban_counts'][$mapKey][$hKey] ?? 0);
                $weightedInMap = $picksInMap + ($wMapBan * $bansInMap);

                $winRateInMap = $picksInMap > 0 ? round(($winsInMap / $picksInMap) * 100, 1) : null;
                $mapWrDenom = $picksInMap + $m;
                $shrunkWrInMap = $mapWrDenom > 0
                    ? (($winsInMap + ($m * $wGlobal)) / $mapWrDenom)
                    : $wGlobal;

                $pGlobalMap = $totalGlobalMapWeighted > 0
                    ? (($nGlobal + ($wMapBan * $nGlobalBan)) / $totalGlobalMapWeighted)
                    : 0.0;
                $mapPresenceDenom = $mapTotalWeighted + $m;
                $sMap = $mapPresenceDenom > 0
                    ? (($weightedInMap + ($m * $pGlobalMap)) / $mapPresenceDenom)
                    : 0.0;
                $rawMap[$hKey] = $sMap;
            }

            $candidateMeta[$hKey] = [
                'hero'                   => $hero,
                'attrs_norm'             => $heroAttrs,
                'n_team'                 => $nTeam,
                'respect_bans_vs_team'   => $nTeamOppBan,
                'effective_dna_count'    => round($nTeamEff, 2),
                'n_global'               => $nGlobal,
                'p_global'               => $pGlobal,
                'w_global'               => $wGlobal,
                'gap_after'              => $gapAfter,
                'matchup_detail'         => $matchupDetails,
                'picks_in_map'           => $picksInMap,
                'bans_in_map'            => $bansInMap,
                'weighted_map_presence'  => round($weightedInMap, 2),
                'wins_in_map'            => $winsInMap,
                'win_rate_in_map'        => $winRateInMap,
                'shrunk_wr_in_map'       => $shrunkWrInMap,
            ];
        }

        // Lapisan 4 — Normalisasi Min-Max ke rentang [0, 1] (tangani max == min => 0.5)
        $normDna = $hasDna ? $this->minMaxNormalize($rawDna) : [];
        $normComp = $hasComp ? $this->minMaxNormalize($rawComp) : [];
        $normCounter = $hasCounter ? $this->minMaxNormalize($rawCounter) : [];
        $normMap = $hasMap ? $this->minMaxNormalize($rawMap) : [];
        $normGlobalPick = $isGlobalPickOnly ? $this->minMaxNormalize($rawGlobalPick) : [];

        $scoredResults = [];
        foreach ($candidates as $hKey => $hero) {
            if ($isGlobalPickOnly) {
                $sDnaNorm = 0.0;
                $sCompNorm = 0.0;
                $sCounterNorm = 0.0;
                $sMapNorm = 0.0;
                $sawScore = $normGlobalPick[$hKey] ?? 0.5;
            } else {
                $sDnaNorm = $hasDna ? ($normDna[$hKey] ?? 0.5) : 0.0;
                $sCompNorm = $hasComp ? ($normComp[$hKey] ?? 0.5) : 0.0;
                $sCounterNorm = $hasCounter ? ($normCounter[$hKey] ?? 0.5) : 0.0;
                $sMapNorm = $hasMap ? ($normMap[$hKey] ?? 0.5) : 0.0;

                $sawScore = ($wAlpha * $sDnaNorm)
                    + ($wBeta * $sCompNorm)
                    + ($wGamma * $sCounterNorm)
                    + ($wDelta * $sMapNorm);
            }
            $meta = $candidateMeta[$hKey];

            $rawSpec = $hero->specialties ?? $hero->specialty ?? [];
            if (is_string($rawSpec)) {
                $rawSpec = array_filter(array_map('trim', explode(',', str_replace('•', ',', $rawSpec))));
            }
            $specialties = array_values(array_slice(is_array($rawSpec) ? $rawSpec : [], 0, 2));

            $cleanRole2 = (!empty($hero->role_2) && strcasecmp(trim((string) $hero->role_2), 'N/A') !== 0) ? $hero->role_2 : null;
            $cleanLane2 = (!empty($hero->lane_2) && strcasecmp(trim((string) $hero->lane_2), 'N/A') !== 0) ? $hero->lane_2 : null;

            $matchedLane = $matchedLanesByKey[$hKey] ?? ($hero->lane_1 ?? null);
            $teamLaneCounts = $matchAgg['team_hero_lanes'][$hKey] ?? [];
            $matchedLaneTeamPicks = $matchedLane ? ($teamLaneCounts[$matchedLane] ?? 0) : 0;
            $isTeamFlexOverride = $matchedLane && $matchedLaneTeamPicks > 0
                && strcasecmp((string) $matchedLane, (string) ($this->normalizeLaneName($hero->lane_1 ?? null) ?? '')) !== 0;

            $scoredResults[] = [
                'hero_id'     => (string) ($hero->hero_id ?? $hero->id ?? $hKey),
                'hero'        => $hero->hero_name,
                'nama'        => $hero->hero_name,
                'portrait'    => $hero->portrait ?? '',
                'role'        => $hero->role_1 ?: ($hero->primary_class ?? $hero->class ?? 'Hero'),
                'role_1'      => $hero->role_1 ?? ($hero->primary_class ?? null),
                'role_2'      => $cleanRole2,
                'lane_1'      => $hero->lane_1 ?? null,
                'lane_2'      => $cleanLane2,
                'matched_lane'=> $matchedLane,
                'team_dna_lanes' => $teamLaneCounts,
                'specialties' => $specialties,
                'saw_score'   => round($sawScore, 4),
                'total_score' => round($sawScore * 100, 1),
                's_dna'       => [
                    'raw'                   => $hasDna ? round($rawDna[$hKey] ?? 0.0, 4) : 0.0,
                    'norm'                  => round($sDnaNorm, 4),
                    'weight'                => round($wAlpha, 4),
                    'n_team'                => $meta['n_team'],
                    'respect_bans_vs_team'  => $meta['respect_bans_vs_team'],
                    'effective_dna_count'   => $meta['effective_dna_count'],
                    'dna_ban_weight'        => $wDnaBan,
                    'n_team_matched_lane'   => $matchedLaneTeamPicks,
                    'is_team_flex_lane'     => $isTeamFlexOverride,
                    'team_lanes'            => $teamLaneCounts,
                    'n_global'              => $meta['n_global'],
                    'p_global'              => round($meta['p_global'], 4),
                ],
                's_comp'      => [
                    'active'     => $hasComp,
                    'raw'        => $hasComp ? round($rawComp[$hKey] ?? 0.0, 4) : null,
                    'norm'       => $hasComp ? round($sCompNorm, 4) : null,
                    'weight'     => round($wBeta, 4),
                    'gap_before' => $hasComp ? round($currentGap, 4) : null,
                    'gap_after'  => $meta['gap_after'] !== null ? round($meta['gap_after'], 4) : null,
                ],
                's_counter'   => [
                    'active'   => $hasCounter,
                    'raw'      => $hasCounter ? round($rawCounter[$hKey] ?? 0.0, 4) : null,
                    'norm'     => $hasCounter ? round($sCounterNorm, 4) : null,
                    'weight'   => round($wGamma, 4),
                    'w_global' => round($meta['w_global'], 4),
                    'matchups' => $meta['matchup_detail'],
                ],
                's_map'       => [
                    'active'                   => $hasMap,
                    'map_type'                 => $normalizedMap,
                    'raw'                      => $hasMap ? round($rawMap[$hKey] ?? 0.0, 4) : null,
                    'norm'                     => $hasMap ? round($sMapNorm, 4) : null,
                    'weight'                   => round($wDelta, 4),
                    'picks_in_map'             => $meta['picks_in_map'],
                    'bans_in_map'              => $meta['bans_in_map'],
                    'weighted_presence_in_map' => $meta['weighted_map_presence'],
                    'map_ban_weight'           => $wMapBan,
                    'wins_in_map'              => $meta['wins_in_map'],
                    'win_rate_in_map'          => $meta['win_rate_in_map'],
                    'shrunk_wr_in_map'         => $hasMap ? round($meta['shrunk_wr_in_map'] * 100, 1) : null,
                ],
                'map'         => [
                    'active'                   => $hasMap,
                    'map_type'                 => $normalizedMap,
                    'raw'                      => $hasMap ? round($rawMap[$hKey] ?? 0.0, 4) : null,
                    'norm'                     => $hasMap ? round($sMapNorm, 4) : null,
                    'weight'                   => round($wDelta, 4),
                    'picks_in_map'             => $meta['picks_in_map'],
                    'bans_in_map'              => $meta['bans_in_map'],
                    'weighted_presence_in_map' => $meta['weighted_map_presence'],
                    'wins_in_map'              => $meta['wins_in_map'],
                    'win_rate_in_map'          => $meta['win_rate_in_map'],
                ],
                'coach_attributes' => [
                    'raw' => [
                        'sustainability' => (int) ($hero->sustainability ?? 5),
                        'attack_power'   => (int) ($hero->attack_power ?? 5),
                        'crowd_control'  => (int) ($hero->crowd_control ?? 5),
                        'mobility'       => (int) ($hero->mobility ?? 5),
                        'lane_control'   => (int) ($hero->lane_control ?? 5),
                    ],
                    'normalized' => $meta['attrs_norm'],
                ],
            ];
        }

        // Urutkan dari Score(h) tertinggi (tie-break: s_dna raw desc, lalu nama asc)
        usort($scoredResults, function (array $a, array $b) {
            if ($b['saw_score'] !== $a['saw_score']) {
                return $b['saw_score'] <=> $a['saw_score'];
            }
            if ($b['s_dna']['raw'] !== $a['s_dna']['raw']) {
                return $b['s_dna']['raw'] <=> $a['s_dna']['raw'];
            }
            return strcmp($a['hero'], $b['hero']);
        });

        $rbrExplanation = $this->evaluateQuantitativeStrategyExplanation(
            $cleanAlly,
            $cleanEnemy,
            $targetProfile,
            $heroByKey
        );

        $bestFitMaps = $this->computeBestFitMaps($cleanAlly, $normalizedTeam, $matchAgg, $heroByKey);

        return [
            'recommendations'  => array_slice($scoredResults, 0, max(1, $limit)),
            'total_candidates' => count($scoredResults),
            'needed_lanes'     => $neededLanes,
            'filled_lanes'     => $filledLanes,
            'team_name'        => $normalizedTeam,
            'map_type'         => $normalizedMap,
            'weights'         => [
                'alpha'       => round($wAlpha, 4),
                'beta'        => round($wBeta, 4),
                'gamma'       => round($wGamma, 4),
                'delta'       => round($wDelta, 4),
                'base_alpha'  => self::ALPHA,
                'base_beta'   => self::BETA,
                'base_gamma'  => self::GAMMA,
                'base_delta'  => self::DELTA,
                'm_shrinkage' => $m,
            ],
            'active_components' => [
                's_dna'     => $hasDna,
                's_comp'    => $hasComp,
                's_counter' => $hasCounter,
                's_map'     => $hasMap,
            ],
            'target_profile'  => $targetProfile,
            'ally_profile'    => $allyProfile,
            'current_gap'     => $hasComp ? round($currentGap, 4) : null,
            'rbr_explanation' => $rbrExplanation,
            'best_fit_maps'   => $bestFitMaps,
        ];
    }

    /**
     * Lapisan RBR Penjelasan Strategi Berbasis Angka Nyata (5 Atribut Coach vs Target Profil T_k).
     * Tidak menggunakan angka confidence statis.
     */
    public function evaluateQuantitativeStrategyExplanation(
        array $allyPicks,
        array $enemyPicks,
        array $targetProfileNormalized,
        ?array $heroByKey = null
    ): array {
        if ($heroByKey === null) {
            $heroByKey = [];
            foreach ($this->loadHeroCatalog() as $hero) {
                $heroByKey[$this->heroKey($hero->hero_name)] = $hero;
            }
        }

        $labels = [
            'sustainability' => 'Sustainability',
            'attack_power'   => 'Attack Power',
            'crowd_control'  => 'Crowd Control',
            'mobility'       => 'Mobility',
            'lane_control'   => 'Lane Control',
        ];

        $target10 = [];
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $target10[$attr] = round((float) ($targetProfileNormalized[$attr] ?? 0.5) * 10, 1);
        }

        $enemyAvg10 = null;
        if (!empty($enemyPicks)) {
            $enemyVectors = array_map(
                fn ($name) => $this->extractNormalizedAttributes($heroByKey[$this->heroKey($name)] ?? null),
                $enemyPicks
            );
            $enemyMean = $this->meanVector($enemyVectors);
            $enemyAvg10 = [];
            foreach (self::COACH_ATTRIBUTES as $attr) {
                $enemyAvg10[$attr] = round($enemyMean[$attr] * 10, 1);
            }
        }

        if (empty($allyPicks)) {
            return [
                'has_ally'           => false,
                'draft_identity'     => null,
                'playstyle'          => null,
                'playstyle_note'     => null,
                'winning_condition'  => null,
                'top_two_attributes' => [],
                'ally_averages'      => null,
                'enemy_averages'     => $enemyAvg10,
                'target_averages'    => $target10,
                'attribute_warnings' => [],
            ];
        }

        $allyVectors = array_map(
            fn ($name) => $this->extractNormalizedAttributes($heroByKey[$this->heroKey($name)] ?? null),
            $allyPicks
        );
        $allyMean = $this->meanVector($allyVectors);
        $allyAvg10 = [];
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $allyAvg10[$attr] = round($allyMean[$attr] * 10, 1);
        }

        // 1. Flag Peringatan Berbasis Angka Nyata (selisih signifikan > 1.5 poin dari Target Pemenang T_k)
        $warnings = [];
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $diff = round($target10[$attr] - $allyAvg10[$attr], 1);
            if ($diff > 1.5) {
                $allyStr = number_format($allyAvg10[$attr], 1);
                $targetStr = number_format($target10[$attr], 1);
                $warnings[] = [
                    'rule_id'    => 'RULE-' . str_pad((string) (array_search($attr, self::COACH_ATTRIBUTES, true) + 1), 3, '0', STR_PAD_LEFT),
                    'attribute'  => $attr,
                    'label'      => $labels[$attr],
                    'ally_avg'   => $allyAvg10[$attr],
                    'target_avg' => $target10[$attr],
                    'diff'       => $diff,
                    'severity'   => $diff >= 2.5 ? 'critical' : 'warning',
                    'message'    => "{$labels[$attr]} tim masih kurang (rata-rata {$allyStr} vs target pemenang {$targetStr})",
                ];
            }
        }
        usort($warnings, fn ($a, $b) => $b['diff'] <=> $a['diff']);

        // 2. Draft Identity & Playstyle dari 2 atribut tertinggi komposisi tim
        $sortedAttrs = $allyAvg10;
        arsort($sortedAttrs);
        $topKeys = array_slice(array_keys($sortedAttrs), 0, 2);
        sort($topKeys);
        $pairKey = implode('+', $topKeys);

        $identityMap = [
            'crowd_control+sustainability' => [
                'identity' => 'Teamfight / Front-to-Back',
                'note'     => 'Fokus war 5v5 di area objektif Turtle/Lord dengan inisiasi Crowd Control dan ketahanan frontline.',
            ],
            'attack_power+mobility' => [
                'identity' => 'Pick-off / Skirmish',
                'note'     => 'Rotasi cepat antarlane untuk menculik core lawan sebelum teamfight terbuka.',
            ],
            'lane_control+sustainability' => [
                'identity' => 'Macro / Split Push',
                'note'     => 'Tarik-ulur lane serta unggul kontrol map dan tekanan objektif turret.',
            ],
            'attack_power+crowd_control' => [
                'identity' => 'Burst Combo / Wombo',
                'note'     => 'Kunci target menggunakan Crowd Control lalu eksekusi burst damage serempak.',
            ],
            'attack_power+lane_control' => [
                'identity' => 'Siege & Lane Pressure',
                'note'     => 'Tekan lane lewat clear wave cepat dan damage tinggi untuk meruntuhkan turret.',
            ],
            'crowd_control+mobility' => [
                'identity' => 'Roam Catch & Engage',
                'note'     => 'Manfaatkan mobilitas tinggi untuk membuka inisiasi mendadak dan menangkap lawan out-of-position.',
            ],
            'lane_control+mobility' => [
                'identity' => 'Fast Rotation & Map Control',
                'note'     => 'Dominasi rotasi sungai dan gelombang minion untuk mengendalikan tempo objektif.',
            ],
            'attack_power+sustainability' => [
                'identity' => 'Bruiser / Sustained Brawl',
                'note'     => 'Menangkan pertarungan jarak dekat berkepanjangan dengan kombinasi damage dan ketahanan.',
            ],
            'crowd_control+lane_control' => [
                'identity' => 'Zone Control & Objective Trap',
                'note'     => 'Kunci area jalur minion dan lorong pit Turtle/Lord dengan kontrol zona berlapis.',
            ],
            'mobility+sustainability' => [
                'identity' => 'Tempo Disengage & Sustain',
                'note'     => 'Pancing cooldown lawan lalu reset posisi dengan mobilitas dan ketahanan tinggi.',
            ],
        ];

        $matchedIdentity = $identityMap[$pairKey] ?? [
            'identity' => 'Balanced Adaptive',
            'note'     => 'Komposisi seimbang dengan fleksibilitas strategi antar fase permainan.',
        ];

        $rawTop2 = array_slice(array_keys($sortedAttrs), 0, 2);
        $topTwoList = array_map(fn ($attr) => [
            'attribute' => $attr,
            'label'     => $labels[$attr],
            'value'     => $allyAvg10[$attr],
        ], $rawTop2);

        // 3. Winning Condition berbasis perbandingan 5 atribut Sekutu vs Musuh
        $allyCC = number_format($allyAvg10['crowd_control'], 1);
        $allySus = number_format($allyAvg10['sustainability'], 1);
        $allyLC = number_format($allyAvg10['lane_control'], 1);
        $allyMob = number_format($allyAvg10['mobility'], 1);
        $allyAtk = number_format($allyAvg10['attack_power'], 1);

        if ($enemyAvg10 !== null) {
            $enemyCC = number_format($enemyAvg10['crowd_control'], 1);
            $enemySus = number_format($enemyAvg10['sustainability'], 1);
            $enemyLC = number_format($enemyAvg10['lane_control'], 1);
            $enemyMob = number_format($enemyAvg10['mobility'], 1);
            $enemyAtk = number_format($enemyAvg10['attack_power'], 1);

            $teamfightDiff = ($allyAvg10['crowd_control'] + $allyAvg10['sustainability']) - ($enemyAvg10['crowd_control'] + $enemyAvg10['sustainability']);
            $laneDiff = $allyAvg10['lane_control'] - $enemyAvg10['lane_control'];
            $pickoffDiff = ($allyAvg10['mobility'] + $allyAvg10['attack_power']) - ($enemyAvg10['mobility'] + $enemyAvg10['attack_power']);

            if ($teamfightDiff >= $laneDiff && $teamfightDiff >= $pickoffDiff && $teamfightDiff > 0.3) {
                $winningCondition = "Paksa teamfight 5v5 di area pit objektif — unggul Crowd Control ({$allyCC} vs {$enemyCC}) & Sustainability ({$allySus} vs {$enemySus}).";
            } elseif ($laneDiff >= $pickoffDiff && $laneDiff > 0.3) {
                $winningCondition = "Hindari war langsung, manfaatkan keunggulan Lane Control ({$allyLC} vs {$enemyLC}) untuk clear wave & split push.";
            } elseif ($pickoffDiff > 0.3) {
                $winningCondition = "Ciptakan skirmish & pick-off sebelum war terbuka — unggul Mobility ({$allyMob} vs {$enemyMob}) & Attack Power ({$allyAtk} vs {$enemyAtk}).";
            } else {
                $winningCondition = "Jaga disiplin rotasi & objektif; maksimalkan 2 atribut terkuat tim ({$topTwoList[0]['label']} {$topTwoList[0]['value']} & {$topTwoList[1]['label']} {$topTwoList[1]['value']}).";
            }
        } else {
            $winningCondition = "{$matchedIdentity['note']} (Atribut tertinggi: {$topTwoList[0]['label']} {$topTwoList[0]['value']} & {$topTwoList[1]['label']} {$topTwoList[1]['value']}).";
        }

        return [
            'has_ally'           => true,
            'draft_identity'     => $matchedIdentity['identity'],
            'playstyle'          => $matchedIdentity['identity'],
            'playstyle_note'     => $matchedIdentity['note'],
            'winning_condition'  => $winningCondition,
            'top_two_attributes' => $topTwoList,
            'ally_averages'      => $allyAvg10,
            'enemy_averages'     => $enemyAvg10,
            'target_averages'    => $target10,
            'attribute_warnings' => $warnings,
        ];
    }

    /**
     * Evaluasi draft murni berbasis data turnamen (SAW + Bayesian Shrinkage + Jaccard Similar Matches).
     * Tidak menggunakan aturan RBR buatan, daftar hero hardcode, maupun fallback fiktif.
     */
    public function evaluateDraft(
        array $allyTeam = [],
        array $enemyTeam = [],
        array $bannedHeroes = [],
        array $allyLanes = [],
        array $enemyLanes = [],
        ?string $map = null,
        ?string $teamName = null
    ): array {
        $cleanAlly = $this->sanitizeNames($allyTeam);
        $cleanEnemy = $this->sanitizeNames($enemyTeam);
        $cleanBanned = $this->sanitizeNames($bannedHeroes);

        $sawTeam = ($teamName === null) ? 'Alter Ego' : trim($teamName);
        $normalizedTeam = ($sawTeam !== '') ? $this->teamDnaService->normalizeTeamName($sawTeam) : null;
        $teamDna = ($normalizedTeam !== null) ? $this->teamDnaService->getTeamDraftDna($normalizedTeam) : null;

        $sawResultAll = $this->recommend($cleanAlly, $cleanEnemy, $cleanBanned, $sawTeam, 250, $allyLanes, $map);

        // Ambil sinergi & counter historis tim/liga dari match_games
        $leagueSynCtr = $this->teamDnaService->getLeagueSynergiesAndCounters();
        $synergyLookup = $teamDna['synergies'] ?? ($leagueSynCtr['synergies'] ?? []);

        $finalRecommendations = [];
        foreach ($sawResultAll['recommendations'] as $sawItem) {
            $heroName = $sawItem['hero'];
            $sDna = $sawItem['s_dna'];
            $sComp = $sawItem['s_comp'];
            $sCounter = $sawItem['s_counter'];

            // Hitung catatan sinergi nyata dengan ally terpilih dari histori match_games
            $synergies = [];
            foreach ($cleanAlly as $aName) {
                $pairKey = strtolower($heroName . '|' . $aName);
                $syn = $synergyLookup[$pairKey] ?? null;
                if ($syn && ($syn['picks'] ?? 0) > 0) {
                    $synergies[] = [
                        'ally'     => $aName,
                        'picks'    => $syn['picks'],
                        'wins'     => $syn['wins'],
                        'win_rate' => $syn['win_rate'],
                        'source'   => $teamDna ? 'team_dna' : 'league_mpl_s18',
                    ];
                }
            }

            // Counter H2H nyata dari s_counter.matchups
            $counters = [];
            foreach ($sCounter['matchups'] ?? [] as $m) {
                $counters[] = [
                    'enemy'     => $m['enemy'],
                    'games'     => $m['games'],
                    'wins'      => $m['wins'],
                    'shrunk_wr' => round(($m['shrunk_wr'] ?? 0.5) * 100, 1),
                    'source'    => ($m['games'] ?? 0) > 0 ? 'match_h2h' : 'global_prior',
                ];
            }

            // Alasan ringkas murni berbasis angka data nyata
            $parts = [];
            $parts[] = "Skor SAW {$sawItem['total_score']}%";
            if (!empty($sawItem['matched_lane'])) {
                $parts[] = "Lane: {$sawItem['matched_lane']}";
            }
            $rBans = (int) ($sDna['respect_bans_vs_team'] ?? 0);
            $parts[] = "Pick tim: {$sDna['n_team']}x" . ($rBans > 0 ? " + Respect Ban {$rBans}x" : '') . " (global {$sDna['n_global']}x)";

            if (!empty($sComp['active']) && $sComp['gap_before'] !== null && $sComp['gap_after'] !== null) {
                $parts[] = "Gap atribut {$sComp['gap_before']} → {$sComp['gap_after']}";
            }

            if (!empty($sCounter['active'])) {
                $totalH2hGames = array_sum(array_column($sCounter['matchups'] ?? [], 'games'));
                $totalH2hWins = array_sum(array_column($sCounter['matchups'] ?? [], 'wins'));
                if ($totalH2hGames > 0) {
                    $parts[] = "H2H vs lawan: {$totalH2hWins}/{$totalH2hGames} win";
                } else {
                    $parts[] = 'H2H vs lawan: 0 sampel (pakai prior WR global)';
                }
            }

            $sMapItem = $sawItem['s_map'] ?? [];
            if (!empty($sMapItem['active'])) {
                $mPicks = (int) ($sMapItem['picks_in_map'] ?? 0);
                $mBans = (int) ($sMapItem['bans_in_map'] ?? 0);
                $mWr = $sMapItem['win_rate_in_map'];
                if ($mPicks > 0 || $mBans > 0) {
                    $parts[] = "{$sMapItem['map_type']}: {$mPicks}x pick, {$mBans}x ban" . ($mWr !== null ? " ({$mWr}% WR)" : '');
                } else {
                    $parts[] = "{$sMapItem['map_type']}: 0 sampel (prior global)";
                }
            }

            $flex = array_values(array_unique(array_filter(array_merge(
                [$sawItem['matched_lane'] ?? null, $sawItem['lane_1'] ?? null, $sawItem['lane_2'] ?? null],
                array_keys($sawItem['team_dna_lanes'] ?? [])
            ))));

            $globalGamesHero = max(0, (int) ($sDna['n_global'] ?? 0));
            $globalWrHero = round((float) ($sCounter['w_global'] ?? 0.5) * 100, 1);

            $merged = array_merge($sawItem, [
                'nama'           => $heroName,
                'lane_flex'      => !empty($flex) ? $flex : ['Flex'],
                'confidence'     => number_format((float) $sawItem['total_score'], 1) . '%',
                'sample_size'    => $globalGamesHero,
                'low_data'       => ($sDna['n_team'] ?? 0) < 3,
                'alasan_ringkas' => implode(' • ', $parts),
                'team_dna'       => [
                    'in_hero_pool'         => ($sDna['n_team'] ?? 0) > 0 || ($sDna['respect_bans_vs_team'] ?? 0) > 0,
                    'team_picks'           => $sDna['n_team'] ?? 0,
                    'respect_bans_vs_team' => $sDna['respect_bans_vs_team'] ?? 0,
                    'team_name'            => $sawResultAll['team_name'] ?? ($teamDna['team_name'] ?? null),
                ],
                'breakdown' => [
                    'data' => [
                        'score'    => $sawItem['total_score'],
                        'win_rate' => $globalWrHero,
                        'n'        => $sDna['n_team'] ?? 0,
                        'n_global' => $globalGamesHero,
                        'synergy'  => $synergies,
                        'counter'  => $counters,
                    ],
                ],
            ]);

            $finalRecommendations[] = $merged;
        }

        $similarMatches = (!empty($normalizedTeam) || !empty($cleanAlly))
            ? $this->teamDnaService->getSimilarMatches($cleanAlly, $normalizedTeam ?? '', 3)
            : [];

        return [
            'recommendations'     => $finalRecommendations,
            'saw_recommendations' => array_slice($finalRecommendations, 0, 10),
            'needed_lanes'        => $sawResultAll['needed_lanes'] ?? [],
            'filled_lanes'        => $sawResultAll['filled_lanes'] ?? [],
            'saw_meta'            => [
                'weights'           => $sawResultAll['weights'],
                'active_components' => $sawResultAll['active_components'],
                'map_type'          => $sawResultAll['map_type'] ?? null,
                'target_profile'    => $sawResultAll['target_profile'],
                'ally_profile'      => $sawResultAll['ally_profile'],
                'current_gap'       => $sawResultAll['current_gap'],
                'total_candidates'  => count($finalRecommendations),
                'needed_lanes'      => $sawResultAll['needed_lanes'] ?? [],
                'filled_lanes'      => $sawResultAll['filled_lanes'] ?? [],
            ],
            'map_type'            => $sawResultAll['map_type'] ?? null,
            'best_fit_maps'       => $sawResultAll['best_fit_maps'] ?? [],
            'rbr_explanation'     => $sawResultAll['rbr_explanation'],
            'similar_matches'     => $similarMatches,
            'team_dna'            => $teamDna ? [
                'team_name'          => $teamDna['team_name'],
                'team_logo'          => $teamDna['team_logo'],
                'total_games'        => $teamDna['total_games'],
                'wins'               => $teamDna['wins'],
                'losses'             => $teamDna['losses'],
                'win_rate'           => $teamDna['win_rate'],
                'win_rate_formatted' => $teamDna['win_rate_formatted'],
                'playstyle_tag'      => $teamDna['playstyle_tag'] ?? null,
                'top_heroes'         => $teamDna['top_heroes'],
                'top_bans'           => $teamDna['top_bans'],
            ] : null,
        ];
    }

    /**
     * Normalisasi nama lane ke format 5 lane standar MLBB:
     * ['EXP Lane', 'Jungle', 'Mid Lane', 'Gold Lane', 'Roaming']
     */
    public function normalizeLaneName(?string $lane): ?string
    {
        if ($lane === null || trim($lane) === '') {
            return null;
        }

        $clean = strtolower(trim($lane));

        if ($clean === 'exp lane' || $clean === 'exp') {
            return 'EXP Lane';
        }
        if ($clean === 'jungle' || $clean === 'jgl') {
            return 'Jungle';
        }
        if ($clean === 'mid lane' || $clean === 'mid') {
            return 'Mid Lane';
        }
        if ($clean === 'gold lane' || $clean === 'gold') {
            return 'Gold Lane';
        }
        if ($clean === 'roam' || $clean === 'roaming') {
            return 'Roaming';
        }

        foreach (self::STANDARD_LANES as $std) {
            if (strcasecmp($clean, $std) === 0) {
                return $std;
            }
        }

        return null;
    }

    /**
     * Memverifikasi apakah lane sekunder (lane_2) memang tercantum pada metadata laning hero.
     * Mencegah jungler murni seperti Suyou (laning="jungle", lane_2="EXP Lane") muncul saat Jungle sudah terisi.
     */
    protected function supportsSecondaryLane(object $hero, string $normalizedSecondaryLane): bool
    {
        $rawLaning = trim((string) ($hero->laning ?? ''));
        if ($rawLaning === '') {
            return true;
        }

        $tokens = preg_split('/[,\/|]+/', $rawLaning) ?: [];
        foreach ($tokens as $tok) {
            $norm = $this->normalizeLaneName($tok);
            if ($norm && strcasecmp($norm, $normalizedSecondaryLane) === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Menganalisis profil Draft DNA spesifik tim (MPL ID Season 18)
     */
    public function getTeamDraftDna(?string $teamName): ?array
    {
        return $this->teamDnaService->getTeamDraftDna($teamName);
    }

    /**
     * Mengambil daftar profil Draft DNA seluruh tim peserta MPL ID Season 18
     */
    public function getAllTeamsDna(): array
    {
        return $this->teamDnaService->getAllTeamsDna();
    }

    /**
     * Mencari 2-3 pertandingan asli turnamen MPL ID S18 yang paling mirip dengan draft saat ini
     */
    public function getSimilarMatches(array $currentPicks = [], ?string $teamName = 'Alter Ego', int $limit = 3): array
    {
        return $this->teamDnaService->getSimilarMatches($currentPicks, $teamName, $limit);
    }

    /**
     * Memuat katalog hero dari tabel heroes (prioritas utama) dengan fallback ke CsvDataService.
     */
    protected function loadHeroCatalog(): array
    {
        try {
            if (Schema::hasTable('heroes')) {
                $dbHeroes = Hero::all();
                if ($dbHeroes->isNotEmpty()) {
                    $csvByKey = $this->csvService->getCsvHeroes()->keyBy(fn ($h) => $this->heroKey($h->hero_name));

                    return $dbHeroes->map(function (Hero $row) use ($csvByKey) {
                        $key = $this->heroKey($row->hero_name);
                        $csvFallback = $csvByKey[$key] ?? null;

                        $rawRole2 = $row->role_2 ?? ($csvFallback->role_2 ?? null);
                        $cleanRole2 = ($rawRole2 && strcasecmp(trim((string) $rawRole2), 'N/A') !== 0) ? trim((string) $rawRole2) : null;
                        $rawLane2 = $row->lane_2 ?? ($csvFallback->lane_2 ?? null);
                        $cleanLane2 = ($rawLane2 && strcasecmp(trim((string) $rawLane2), 'N/A') !== 0) ? trim((string) $rawLane2) : null;

                        $specRaw = $row->getRawOriginal('specialty');
                        if (is_string($specRaw) && trim($specRaw) !== '') {
                            $decoded = json_decode($specRaw, true);
                            if (is_array($decoded)) {
                                $specs = $decoded;
                            } else {
                                $specText = is_string($decoded) ? $decoded : trim($specRaw, " \t\n\r\0\x0B\"'");
                                $specs = array_filter(array_map('trim', explode(',', str_replace('•', ',', $specText))));
                            }
                        } else {
                            $specs = $csvFallback->specialties ?? [];
                        }

                        return (object) [
                            'id'             => (int) $row->id,
                            'hero_id'        => trim((string) ($row->hero_id ?? '')),
                            'hero_name'      => trim((string) $row->hero_name),
                            'portrait'       => $csvFallback->portrait ?? $this->csvService->resolveHeroPortrait($row->hero_name, (string) ($row->portrait ?? '')),
                            'class'          => (string) ($row->class ?? ($csvFallback->class ?? 'Hero')),
                            'primary_class'  => $csvFallback->primary_class ?? trim(explode('/', (string) ($row->class ?? 'Hero'))[0]),
                            'role_1'         => $row->role_1 ?? ($csvFallback->role_1 ?? null),
                            'role_2'         => $cleanRole2,
                            'laning'         => (string) ($row->laning ?? ($csvFallback->laning ?? '')),
                            'lane_1'         => $row->lane_1 ?? ($csvFallback->lane_1 ?? null),
                            'lane_2'         => $cleanLane2,
                            'specialties'    => array_values(array_slice(is_array($specs) ? $specs : [], 0, 2)),
                            'sustainability' => (int) ($row->sustainability ?? 5),
                            'attack_power'   => (int) ($row->attack_power ?? 5),
                            'crowd_control'  => (int) ($row->crowd_control ?? 5),
                            'mobility'       => (int) ($row->mobility ?? 5),
                            'lane_control'   => (int) ($row->lane_control ?? 5),
                        ];
                    })->values()->all();
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke CsvDataService bila DB belum siap
        }

        return $this->csvService->getCsvHeroes()->values()->all();
    }

    /**
     * Agregasi statistik pick global, pick tim, win rate, komposisi pemenang, H2H matchup, dan performa map dari match_games MPL ID S18.
     */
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

        try {
            if (Schema::hasTable('match_games') && Schema::hasTable('match_datasets')) {
                $games = MatchGame::with('dataset')
                    ->whereNotNull('team_1_picks')
                    ->where('team_1_picks', '!=', '[]')
                    ->where('team_1_picks', '!=', '')
                    ->whereNotNull('team_2_picks')
                    ->where('team_2_picks', '!=', '[]')
                    ->where('team_2_picks', '!=', '')
                    ->get();

                foreach ($games as $game) {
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

                        if ($gMapKey !== null) {
                            $mapDisplayNames[$gMapKey . '_games'] = ($mapDisplayNames[$gMapKey . '_games'] ?? 0);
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

                            // Catat head-to-head melawan setiap hero lawan di sisi seberang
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

                        // Simpan vektor rata-rata komposisi pemenang untuk Target Profil T_k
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
            }
        } catch (\Throwable $e) {
            // Kembalikan agregasi kosong bila tabel belum siap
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

    /**
     * Menghitung Target Profil Tim Pemenang T_k dengan Bayesian Shrinkage
     * jika sampel game menang tim < 5.
     */
    protected function computeWinningTargetProfile(
        array $teamWinningVectors,
        array $globalWinningVectors,
        ?int $mShrinkage = null
    ): array {
        $neutral = array_fill_keys(self::COACH_ATTRIBUTES, 0.5);
        $globalMean = !empty($globalWinningVectors) ? $this->meanVector($globalWinningVectors) : $neutral;

        $nWinTeam = count($teamWinningVectors);
        if ($nWinTeam === 0) {
            return $globalMean;
        }

        $teamMean = $this->meanVector($teamWinningVectors);
        if ($nWinTeam >= 5) {
            return $teamMean;
        }

        $m = $mShrinkage !== null ? max(0, $mShrinkage) : self::M_SHRINKAGE;
        if (($nWinTeam + $m) <= 0) {
            return $teamMean;
        }
        $shrunk = [];
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $shrunk[$attr] = (($nWinTeam * $teamMean[$attr]) + ($m * $globalMean[$attr])) / ($nWinTeam + $m);
        }

        return $shrunk;
    }

    /**
     * Mengekstrak 5 atribut Coach dari hero ke rentang [0, 1] (dibagi 10).
     */
    protected function extractNormalizedAttributes(?object $hero): array
    {
        $attrs = [];
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $raw = $hero ? (float) ($hero->{$attr} ?? 5) : 5.0;
            $attrs[$attr] = max(0.0, min(1.0, $raw / 10.0));
        }
        return $attrs;
    }

    /**
     * Rata-rata vektor 5 atribut dari sekumpulan hero/komposisi.
     */
    protected function meanVector(array $vectors): array
    {
        $count = count($vectors);
        if ($count === 0) {
            return array_fill_keys(self::COACH_ATTRIBUTES, 0.5);
        }

        $sums = array_fill_keys(self::COACH_ATTRIBUTES, 0.0);
        foreach ($vectors as $vec) {
            foreach (self::COACH_ATTRIBUTES as $attr) {
                $sums[$attr] += (float) ($vec[$attr] ?? 0.5);
            }
        }

        $mean = [];
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $mean[$attr] = $sums[$attr] / $count;
        }

        return $mean;
    }

    /**
     * Jarak L1 rata-rata 5 dimensi: D(C) = (1/5) * sum(|T_k - A_k(C)|).
     */
    protected function l1Distance(array $target, array $current): float
    {
        $sum = 0.0;
        foreach (self::COACH_ATTRIBUTES as $attr) {
            $sum += abs(($target[$attr] ?? 0.5) - ($current[$attr] ?? 0.5));
        }
        return $sum / count(self::COACH_ATTRIBUTES);
    }

    /**
     * Normalisasi Min-Max ke [0, 1]. Jika max == min, beri nilai 0.5 agar tidak division by zero.
     */
    protected function minMaxNormalize(array $values): array
    {
        if (empty($values)) {
            return [];
        }

        $min = min($values);
        $max = max($values);
        $range = $max - $min;

        $normalized = [];
        if (abs($range) < 1e-12) {
            foreach ($values as $key => $val) {
                $normalized[$key] = 0.5;
            }
            return $normalized;
        }

        foreach ($values as $key => $val) {
            $normalized[$key] = ($val - $min) / $range;
        }

        return $normalized;
    }

    protected function sanitizeNames(array $names): array
    {
        $clean = [];
        foreach ($names as $v) {
            if (!is_scalar($v)) {
                continue;
            }
            $trimmed = trim((string) $v);
            if ($trimmed !== '') {
                $clean[] = $trimmed;
            }
        }
        return $clean;
    }

    /**
     * Mengambil daftar nama map yang sedang aktif dari tabel map_pools (jika tersedia & sudah di-seed).
     * Mengembalikan null jika tabel map_pools belum terisi (agar isolated unit test tetap kompatibel).
     */
    public function getActiveMapPoolNames(): ?array
    {
        try {
            if (Schema::hasTable('map_pools') && MapPool::count() > 0) {
                return MapPool::active()
                    ->orderBy('id', 'asc')
                    ->pluck('name')
                    ->map(fn ($n) => trim((string) $n))
                    ->filter(fn ($n) => $n !== '')
                    ->values()
                    ->all();
            }
        } catch (\Throwable $e) {
            // Abaikan bila tabel belum siap
        }

        return null;
    }

    /**
     * Mengembalikan daftar map AKTIF untuk selector UI & Best-Fit Map (hanya map is_active = true).
     */
    public function getAvailableMaps(): array
    {
        $countsByKey = [];
        try {
            if (Schema::hasTable('match_games')) {
                $rows = MatchGame::whereNotNull('map_type')
                    ->where('map_type', '!=', '')
                    ->whereNotNull('team_1_picks')
                    ->where('team_1_picks', '!=', '[]')
                    ->where('team_1_picks', '!=', '')
                    ->pluck('map_type');

                foreach ($rows as $raw) {
                    $norm = $this->normalizeMapName((string) $raw);
                    if ($norm !== null) {
                        $mKey = $this->mapKey($norm);
                        $countsByKey[$mKey] = [
                            'name'  => $countsByKey[$mKey]['name'] ?? $norm,
                            'games' => ($countsByKey[$mKey]['games'] ?? 0) + 1,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // fallback ke default
        }

        $activePoolNames = $this->getActiveMapPoolNames();
        if ($activePoolNames !== null) {
            $maps = [];
            foreach ($activePoolNames as $activeName) {
                $mKey = $this->mapKey($activeName);
                $maps[] = [
                    'name'  => $activeName,
                    'games' => (int) ($countsByKey[$mKey]['games'] ?? 0),
                ];
            }
            usort($maps, fn (array $a, array $b) => $b['games'] <=> $a['games'] ?: strcmp($a['name'], $b['name']));
            return $maps;
        }

        if (!empty($countsByKey)) {
            $maps = array_values($countsByKey);
            usort($maps, fn (array $a, array $b) => $b['games'] <=> $a['games'] ?: strcmp($a['name'], $b['name']));
            return $maps;
        }

        $maps = [];
        foreach (self::ACTIVE_MAPS_FALLBACK as $std) {
            $maps[] = ['name' => $std, 'games' => 0];
        }

        return $maps;
    }

    /**
     * Endpoint helper untuk rekomendasi Best-Fit Map berdiri sendiri.
     */
    public function recommendBestFitMaps(array $allyPicks = [], ?string $teamName = null): array
    {
        $cleanAlly = $this->sanitizeNames($allyPicks);
        $normalizedTeam = ($teamName !== null && trim($teamName) !== '')
            ? $this->teamDnaService->normalizeTeamName($teamName)
            : null;

        $heroByKey = [];
        foreach ($this->loadHeroCatalog() as $hero) {
            $heroByKey[$this->heroKey($hero->hero_name)] = $hero;
        }
        $matchAgg = $this->aggregateMplMatchStats($normalizedTeam, $heroByKey);

        return $this->computeBestFitMaps($cleanAlly, $normalizedTeam, $matchAgg, $heroByKey);
    }

    /**
     * Menghitung peringkat kecocokan 8 map ("Best-Fit Map") dengan Bayesian Shrinkage m=5:
     * - Jika ally_picks kosong: berbasis shrunk win rate historis tim pada tiap map.
     * - Jika ally_picks terisi: gabungan shrunk win rate tim + rata-rata Pick-Affinity & shrunk WR hero ally_picks di tiap map.
     */
    protected function computeBestFitMaps(
        array $cleanAlly,
        ?string $normalizedTeam,
        array $matchAgg,
        array $heroByKey
    ): array {
        $m = self::M_SHRINKAGE;
        $wMapBan = self::MAP_BAN_WEIGHT;
        $displayNames = $matchAgg['map_display_names'] ?? [];
        $candidateMaps = [];

        $activePoolNames = $this->getActiveMapPoolNames();
        if ($activePoolNames !== null) {
            foreach ($activePoolNames as $activeName) {
                $mKey = $this->mapKey($activeName);
                $candidateMaps[$mKey] = $activeName;
            }
        } else {
            foreach ($displayNames as $k => $val) {
                if (!str_ends_with($k, '_games') && is_string($val)) {
                    $candidateMaps[$k] = $val;
                }
            }
            if (empty($candidateMaps)) {
                foreach (self::ACTIVE_MAPS_FALLBACK as $std) {
                    $candidateMaps[$this->mapKey($std)] = $std;
                }
            }
        }

        if (empty($candidateMaps)) {
            return [];
        }

        $teamTotalGames = max(0, (int) ($matchAgg['team_total_games'] ?? 0));
        $teamTotalWins = max(0, (int) ($matchAgg['team_total_wins'] ?? 0));
        $teamPriorWr = $teamTotalGames > 0 ? ($teamTotalWins / $teamTotalGames) : 0.5;
        $totalGlobalPicks = (int) ($matchAgg['total_global_picks'] ?? 0);
        $totalGlobalBans = (int) ($matchAgg['total_global_bans'] ?? 0);
        $totalGlobalMapWeighted = $totalGlobalPicks + ($wMapBan * $totalGlobalBans);

        $rawMapEntries = [];
        $rawAffinities = [];

        foreach ($candidateMaps as $mapKey => $mapName) {
            $tStat = $matchAgg['team_map_stats'][$mapKey] ?? ['games' => 0, 'wins' => 0];
            $tGames = (int) $tStat['games'];
            $tWins = (int) $tStat['wins'];
            $teamShrunkWr = ($tWins + ($m * $teamPriorWr)) / ($tGames + $m);
            $teamRawWr = $tGames > 0 ? round(($tWins / $tGames) * 100, 1) : null;

            $mapTotalPicks = (int) ($matchAgg['map_total_picks'][$mapKey] ?? 0);
            $mapTotalBans = (int) ($matchAgg['map_total_bans'][$mapKey] ?? 0);
            $mapTotalWeighted = $mapTotalPicks + ($wMapBan * $mapTotalBans);
            $mapGamesCount = (int) ($displayNames[$mapKey . '_games'] ?? 0);

            $sumHeroAff = 0.0;
            $sumHeroShrunkWr = 0.0;
            $sumHeroPicks = 0;

            if (!empty($cleanAlly)) {
                foreach ($cleanAlly as $allyName) {
                    $hKey = $this->heroKey($allyName);
                    $nGlobal = (int) ($matchAgg['global_pick_counts'][$hKey] ?? 0);
                    $nGlobalBan = (int) ($matchAgg['global_ban_counts'][$hKey] ?? 0);
                    $gGames = (int) ($matchAgg['global_game_counts'][$hKey] ?? 0);
                    $gWins = (int) ($matchAgg['global_win_counts'][$hKey] ?? 0);
                    $pGlobalWeighted = $totalGlobalMapWeighted > 0
                        ? (($nGlobal + ($wMapBan * $nGlobalBan)) / $totalGlobalMapWeighted)
                        : 0.0;
                    $wGlobal = $gGames > 0 ? ($gWins / $gGames) : 0.5;

                    $hMapStat = $matchAgg['map_hero_stats'][$mapKey][$hKey] ?? ['picks' => 0, 'wins' => 0];
                    $hMapPicks = (int) $hMapStat['picks'];
                    $hMapWins = (int) $hMapStat['wins'];
                    $hMapBans = (int) ($matchAgg['map_ban_counts'][$mapKey][$hKey] ?? 0);
                    $hMapWeighted = $hMapPicks + ($wMapBan * $hMapBans);

                    $sumHeroPicks += $hMapPicks;
                    $sumHeroAff += ($hMapWeighted + ($m * $pGlobalWeighted)) / ($mapTotalWeighted + $m);
                    $sumHeroShrunkWr += ($hMapWins + ($m * $wGlobal)) / ($hMapPicks + $m);
                }
                $cntAlly = count($cleanAlly);
                $avgAff = $sumHeroAff / $cntAlly;
                $avgHeroWr = $sumHeroShrunkWr / $cntAlly;
            } else {
                $avgAff = 0.0;
                $avgHeroWr = 0.0;
            }

            $rawAffinities[$mapKey] = $avgAff;
            $rawMapEntries[$mapKey] = [
                'map_type'           => $mapName,
                'total_map_games'    => $mapGamesCount,
                'team_games'         => $tGames,
                'team_wins'          => $tWins,
                'team_win_rate'      => $teamRawWr,
                'team_shrunk_wr'     => round($teamShrunkWr * 100, 1),
                'team_shrunk_raw'    => $teamShrunkWr,
                'ally_picks_in_map'  => $sumHeroPicks,
                'ally_shrunk_wr'     => !empty($cleanAlly) ? round($avgHeroWr * 100, 1) : null,
                'ally_shrunk_raw'    => $avgHeroWr,
            ];
        }

        $normAffinities = !empty($cleanAlly) ? $this->minMaxNormalize($rawAffinities) : [];
        $ranked = [];

        foreach ($rawMapEntries as $mapKey => $entry) {
            if (!empty($cleanAlly)) {
                $affNorm = $normAffinities[$mapKey] ?? 0.5;
                $composite = ($entry['team_shrunk_raw'] + $entry['ally_shrunk_raw'] + $affNorm) / 3.0;
                $fitScore = round($composite * 100, 1);
                $reason = ($entry['team_games'] > 0 ? "WR Tim {$entry['team_win_rate']}% ({$entry['team_wins']}/{$entry['team_games']})" : 'Prior tim netral')
                    . " • {$entry['ally_picks_in_map']}x pick sekutu ({$entry['ally_shrunk_wr']}% shrunk WR)";
            } else {
                $fitScore = $entry['team_shrunk_wr'];
                $reason = $entry['team_games'] > 0
                    ? "Win Rate historis tim {$entry['team_win_rate']}% ({$entry['team_wins']}/{$entry['team_games']} game)"
                    : 'Belum ada sampel tim (pakai prior tim)';
            }

            $ranked[] = [
                'map_type'          => $entry['map_type'],
                'fit_score'         => $fitScore,
                'team_games'        => $entry['team_games'],
                'team_wins'         => $entry['team_wins'],
                'team_win_rate'     => $entry['team_win_rate'],
                'team_shrunk_wr'    => $entry['team_shrunk_wr'],
                'ally_picks_in_map' => $entry['ally_picks_in_map'],
                'ally_shrunk_wr'    => $entry['ally_shrunk_wr'],
                'total_map_games'   => $entry['total_map_games'],
                'reason'            => $reason,
            ];
        }

        usort($ranked, function (array $a, array $b) {
            if ($b['fit_score'] !== $a['fit_score']) {
                return $b['fit_score'] <=> $a['fit_score'];
            }
            if ($b['team_games'] !== $a['team_games']) {
                return $b['team_games'] <=> $a['team_games'];
            }
            return $b['total_map_games'] <=> $a['total_map_games'];
        });

        return $ranked;
    }

    public function normalizeMapName(?string $mapType): ?string
    {
        if ($mapType === null) {
            return null;
        }
        $trimmed = trim($mapType);
        if ($trimmed === '' || in_array(strtolower($trimmed), ['auto', 'all', 'none', 'null'], true)) {
            return null;
        }

        foreach (self::STANDARD_MAPS as $std) {
            if (strcasecmp($trimmed, $std) === 0 || $this->mapKey($trimmed) === $this->mapKey($std)) {
                return $std;
            }
        }

        return ucwords(strtolower($trimmed));
    }

    protected function mapKey(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower(trim($name))) ?? '';
    }

    protected function heroKey(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower(trim($name))) ?? '';
    }

    protected function matchesTeamName(string $candidateName, string $targetTeam): bool
    {
        if ($candidateName === '' || $targetTeam === '') {
            return false;
        }
        $normalizedCandidate = $this->teamDnaService->normalizeTeamName($candidateName);
        return strcasecmp($normalizedCandidate, $targetTeam) === 0
            || stripos($candidateName, $targetTeam) !== false;
    }
}
