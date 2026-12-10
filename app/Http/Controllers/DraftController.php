<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CsvDataService;
use App\Services\DraftRecommendationService;
use App\Services\TeamDraftDnaService;

class DraftController extends Controller
{
    protected CsvDataService $csvService;
    protected DraftRecommendationService $inferenceService;
    protected TeamDraftDnaService $teamDnaService;

    public function __construct(
        CsvDataService $csvService,
        DraftRecommendationService $inferenceService,
        TeamDraftDnaService $teamDnaService
    ) {
        $this->csvService = $csvService;
        $this->inferenceService = $inferenceService;
        $this->teamDnaService = $teamDnaService;
    }

    public function counterPicks()
    {
        return redirect()->route('draft.recommendation');
    }

    /**
     * Halaman Rekomendasi Draft Pick & Ban (Sinergi & Counter Ancaman)
     */
    public function draftRecommendation()
    {
        return view('draft_recommendation', $this->prepareDraftRecommendationViewData());
    }

    /**
     * Halaman Preview Layout Baru (sudah dipromosikan ke halaman utama /rekomendasi-draft)
     */
    public function draftRecommendationPreview()
    {
        return redirect()->route('draft.recommendation');
    }

    /**
     * Menyiapkan seluruh dataset untuk halaman Rekomendasi Draft
     */
    private function prepareDraftRecommendationViewData(): array
    {
        $heroes = $this->csvService->getHeroes()->sortBy('hero_name')->values();

        $heroPortraits = [];
        foreach ($heroes as $h) {
            $heroPortraits[$h->clean_key] = $h->portrait;
        }

        $powerSpikesMap = $this->csvService->getEmpiricalPowerSpikes();

        $pickerHeroes = $heroes->map(function($h) use ($powerSpikesMap) {
            $dmgType = $this->csvService->resolveHeroDamageType($h) ?? 'Physical';
            $spikeInfo = $powerSpikesMap[$h->hero_name] ?? null;
            $spike = $spikeInfo['empirical_spike'] ?? null;
            $specialties = array_values(array_filter(is_array($h->specialties ?? null) ? $h->specialties : []));

            return [
                'name'        => $h->hero_name,
                'initial'     => $h->tag,
                'lane'        => strtolower($h->laning),
                'role'        => strtolower($h->primary_class),
                'portrait'    => $h->portrait,
                'damage_type' => $dmgType,
                'power_spike' => $spike,
                'specialties' => $specialties,
                'coach_attrs' => [
                    'sustainability' => (int) ($h->sustainability ?? 5),
                    'attack_power'   => (int) ($h->attack_power ?? 5),
                    'crowd_control'  => (int) ($h->crowd_control ?? 5),
                    'mobility'       => (int) ($h->mobility ?? 5),
                    'lane_control'   => (int) ($h->lane_control ?? 5),
                ],
            ];
        });

        $leagueData = $this->teamDnaService->getLeagueSynergiesAndCounters();
        $heroCounterMap = [];
        $heroSynergyMap = [];
        $tournamentStats = $this->csvService->getTournamentStatistics();
        $heroStatsLookup = [];

        foreach ($heroes as $h) {
            $hLower = strtolower($h->hero_name);

            $synergies = [];
            foreach ($leagueData['synergies'] as $synItem) {
                if (strtolower($synItem['hero_a']) === $hLower && $synItem['picks'] >= 2 && $synItem['win_rate'] >= 50.0) {
                    $synergies[] = $synItem['hero_b'];
                } elseif (strtolower($synItem['hero_b']) === $hLower && $synItem['picks'] >= 2 && $synItem['win_rate'] >= 50.0) {
                    $synergies[] = $synItem['hero_a'];
                }
            }
            if (empty($synergies)) {
                foreach ($leagueData['synergies'] as $synItem) {
                    if ((strtolower($synItem['hero_a']) === $hLower || strtolower($synItem['hero_b']) === $hLower) && $synItem['wins'] > 0) {
                        $synergies[] = (strtolower($synItem['hero_a']) === $hLower) ? $synItem['hero_b'] : $synItem['hero_a'];
                    }
                }
            }
            $heroSynergyMap[$h->hero_name] = array_values(array_unique($synergies));

            $counters = [];
            foreach ($leagueData['counters'] as $ctrItem) {
                if (strtolower($ctrItem['hero']) === $hLower && $ctrItem['matches'] >= 2 && $ctrItem['win_rate'] >= 50.0) {
                    $counters[] = $ctrItem['enemy'];
                }
            }
            if (empty($counters)) {
                foreach ($leagueData['counters'] as $ctrItem) {
                    if (strtolower($ctrItem['hero']) === $hLower && $ctrItem['wins'] > 0) {
                        $counters[] = $ctrItem['enemy'];
                    }
                }
            }
            $heroCounterMap[$h->hero_name] = array_values(array_unique($counters));

            $stat = $tournamentStats[$h->clean_key] ?? null;
            $wrVal = ($stat && $stat['picks'] > 0) ? round($stat['wr'], 1) : 50.0;
            $banVal = ($stat && $stat['bans'] > 0) ? round($stat['ban_rate'], 1) : 0.0;

            $heroStatsLookup[$h->hero_name] = [
                'hero'            => $h->hero_name,
                'role'            => $h->class ?: $h->primary_class,
                'primary_role'    => $h->primary_class,
                'lane'            => $h->laning ?: 'Flex',
                'portrait'        => $h->portrait,
                'initial'         => $h->tag,
                'win_rate'        => $wrVal . '%',
                'ban_rate'        => $banVal . '%',
                'tier'            => $wrVal >= 60 ? 'TIER S' : ($wrVal >= 52 ? 'TIER A' : 'TIER B'),
                'impact_score'    => min(5.0, round(2.5 + ($wrVal / 25), 1)),
                'ban_score'       => min(10.0, round(max(2.0, $banVal / 10), 1)),
            ];
        }

        $initialInference = $this->inferenceService->evaluateDraft(teamName: '');
        $recSource = $initialInference['saw_recommendations'] ?? $initialInference['recommendations'];
        $defaultPicks = array_map(function($rec) {
            $totalScore = (float) ($rec['total_score'] ?? (($rec['saw_score'] ?? 0.5) * 100));
            return array_merge($rec, [
                'hero'          => $rec['nama'] ?? $rec['hero'],
                'nama'          => $rec['nama'] ?? $rec['hero'],
                'score'         => number_format($totalScore / 20.0, 1),
                'priority'      => $totalScore >= 75.0 ? 'P1' : ($totalScore >= 50.0 ? 'P2' : 'P3'),
                'progress'      => (int) min(98, max(25, round($totalScore))),
                'subtitle_type' => 'META',
                'subtitle_hero' => 'Hybrid SAW + Bayesian Shrinkage',
                'win_rate'      => ($rec['breakdown']['data']['win_rate'] ?? 50) . '%',
                'rationale'     => $rec['alasan_ringkas'] ?? '',
            ]);
        }, $recSource);

        $bannedStats = array_values(array_filter($tournamentStats, fn($s) => ($s['bans'] ?? 0) > 0));
        usort($bannedStats, fn($a, $b) => ($b['bans'] ?? 0) <=> ($a['bans'] ?? 0));
        $defaultBans = array_map(function($s) {
            $banRate = round((float) ($s['ban_rate'] ?? 0), 1);
            return [
                'hero'          => $s['name'],
                'role'          => $s['role'] ?? 'Hero',
                'score'         => number_format(min(10.0, max(1.0, $banRate / 10.0)), 1),
                'priority'      => $banRate >= 50.0 ? 'P1' : 'P2',
                'progress'      => (int) min(100, round($banRate)),
                'portrait'      => $s['portrait'],
                'subtitle_type' => 'BAN',
                'subtitle_hero' => "Ban Turnamen ({$banRate}%)",
                'ban_rate'      => $banRate . '%',
            ];
        }, array_slice($bannedStats, 0, 8));

        $datasetTotalGames = 0;
        $datasetLastUpdated = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('match_games')) {
                $datasetTotalGames = \App\Models\MatchGame::whereNotNull('team_1_picks')
                    ->where('team_1_picks', '!=', '[]')
                    ->where('team_1_picks', '!=', '')
                    ->count();
                $latestDateVal = \App\Models\MatchGame::latest('updated_at')->value('updated_at');
                if ($latestDateVal) {
                    $datasetLastUpdated = \Carbon\Carbon::parse($latestDateVal)->translatedFormat('d F Y');
                }
            }
        } catch (\Throwable $e) {
            $datasetTotalGames = 0;
            $datasetLastUpdated = null;
        }

        $allTeamsDna = $this->teamDnaService->getAllTeamsDna();
        $availableMaps = $this->inferenceService->getAvailableMaps();

        return compact(
            'heroes',
            'pickerHeroes',
            'heroPortraits',
            'heroCounterMap',
            'heroSynergyMap',
            'heroStatsLookup',
            'defaultPicks',
            'defaultBans',
            'powerSpikesMap',
            'datasetTotalGames',
            'datasetLastUpdated',
            'initialInference',
            'allTeamsDna',
            'availableMaps'
        );
    }

    public function index()
    {
        return $this->draftRecommendation();
    }

    public function analyze(Request $request)
    {
        $filterScalars = static fn ($items): array => array_values(array_filter(
            (array) $items,
            static fn ($v): bool => is_string($v) || is_int($v) || is_float($v)
        ));
        $filterScalarMap = static function ($items): array {
            $out = [];
            foreach ((array) $items as $k => $v) {
                if ((is_string($k) || is_int($k)) && (is_string($v) || is_int($v) || is_float($v))) {
                    $out[$k] = $v;
                }
            }
            return $out;
        };

        $myTeam = $filterScalars($request->input('my_team', $request->input('ally_team', $request->input('ally_heroes', []))));
        $enemyTeam = $filterScalars($request->input('enemy_team', $request->input('enemy_heroes', [])));
        $banned = $filterScalars($request->input('banned', $request->input('bans', $request->input('banned_heroes', []))));
        $rawMap = $request->input('map_type', $request->input('map', null));
        $map = is_string($rawMap) && trim($rawMap) !== '' ? trim($rawMap) : null;
        $myLanes = $filterScalarMap($request->input('my_lanes', $request->input('ally_lanes', [])));
        $enemyLanes = $filterScalarMap($request->input('enemy_lanes', []));
        $teamInput = $request->input('team_name', $request->input('team', ''));
        $teamName = is_string($teamInput) ? trim($teamInput) : '';

        // Evaluasi murni berbasis data via DraftRecommendationService (SAW + Bayesian Shrinkage + Jaccard)
        $inference = $this->inferenceService->evaluateDraft(
            allyTeam: $myTeam,
            enemyTeam: $enemyTeam,
            bannedHeroes: $banned,
            allyLanes: $myLanes,
            enemyLanes: $enemyLanes,
            map: $map,
            teamName: $teamName
        );

        return response()->json([
            'inference'           => $inference,
            'recommendations'     => $inference['recommendations'] ?? [],
            'saw_recommendations' => $inference['saw_recommendations'] ?? [],
            'saw_meta'            => $inference['saw_meta'] ?? null,
            'map_type'            => $inference['map_type'] ?? null,
            'best_fit_maps'       => $inference['best_fit_maps'] ?? [],
            'needed_lanes'        => $inference['needed_lanes'] ?? ($inference['saw_meta']['needed_lanes'] ?? []),
            'filled_lanes'        => $inference['filled_lanes'] ?? ($inference['saw_meta']['filled_lanes'] ?? []),
            'rbr_explanation'     => $inference['rbr_explanation'] ?? null,
            'similar_matches'     => $inference['similar_matches'] ?? [],
            'team_dna'            => $inference['team_dna'] ?? null,
        ]);
    }

    /**
     * Endpoint API Rekomendasi Best-Fit Map berbasis 215 game MPL ID S18 (Bayesian Shrinkage m=5).
     */
    public function recommendMap(Request $request)
    {
        $rawAlly = $request->input('ally_picks', $request->input('my_team', $request->input('ally_team', [])));
        $allyPicks = array_values(array_filter(
            (array) $rawAlly,
            static fn ($v): bool => is_string($v) || is_int($v) || is_float($v)
        ));
        $rawTeam = $request->input('team_name', $request->input('team', 'Alter Ego'));
        $teamName = is_string($rawTeam) && trim($rawTeam) !== '' ? trim($rawTeam) : 'Alter Ego';

        $maps = $this->inferenceService->recommendBestFitMaps($allyPicks, $teamName);

        return response()->json([
            'status'        => 'success',
            'team_name'     => $this->teamDnaService->normalizeTeamName($teamName) ?: $teamName,
            'ally_picks'    => $allyPicks,
            'best_fit_maps' => $maps,
        ]);
    }

    /**
     * Endpoint API Profil Draft DNA Tim (MPL ID Season 18)
     */
    public function getTeamDraftDna(Request $request, ?string $team = null)
    {
        $rawTeam = $team ?? $request->query('team_name', $request->query('team', ''));
        $teamName = is_string($rawTeam) ? trim($rawTeam) : '';

        if ($teamName === '') {
            return response()->json([
                'status' => 'success',
                'teams'  => $this->teamDnaService->getAllTeamsDna(),
            ]);
        }

        $dna = $this->teamDnaService->getTeamDraftDna($teamName);
        if (!$dna) {
            return response()->json([
                'status'  => 'error',
                'message' => "Data Draft DNA untuk tim '{$teamName}' tidak ditemukan di database turnamen MPL ID S18.",
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $dna,
        ]);
    }

    /**
     * Endpoint API Match Mirip (Similar Matches) Turnamen MPL ID Season 18
     */
    public function getSimilarMatches(Request $request, ?string $team = null)
    {
        $teamInput = $team ?? $request->query('team_name', $request->query('team', ''));
        $teamName = is_string($teamInput) ? trim($teamInput) : '';
        $rawPicks = $request->query('picks', $request->input('picks', []));
        $currentPicks = array_values(array_filter(
            (array) $rawPicks,
            static fn ($v): bool => is_string($v) || is_int($v) || is_float($v)
        ));
        $rawLimit = $request->query('limit', 3);
        $limit = max(1, min(20, is_scalar($rawLimit) ? (int) $rawLimit : 3));

        $matches = $this->teamDnaService->getSimilarMatches($currentPicks, $teamName, $limit);

        return response()->json([
            'status'          => 'success',
            'team_name'       => $this->teamDnaService->normalizeTeamName($teamName),
            'similar_matches' => $matches,
        ]);
    }
}
