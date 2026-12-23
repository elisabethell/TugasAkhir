<?php

namespace App\Console\Commands;

use App\Models\MatchGame;
use App\Services\DraftRecommendationService;
use App\Services\TeamDraftDnaService;
use Illuminate\Console\Command;

class EvaluateDraftSensitivity extends Command
{
    protected $signature = 'draft:sensitivity
                            {--limit= : Batasi jumlah game yang dievaluasi per konfigurasi}';

    protected $description = 'Uji sensitivitas & ablasi Leave-One-Out Validation (215 game MPL ID S18) untuk 10 konfigurasi model';

    public function handle(
        DraftRecommendationService $recommendationService,
        TeamDraftDnaService $teamDnaService
    ): int {
        $this->newLine();
        $this->line(' <bg=red;fg=white;options=bold> METASCOUT : LAND OF DAWN </><fg=gray> • Sensitivity & Ablation Evaluator (Leave-One-Out)</>');
        $this->newLine();

        $limit = $this->option('limit') ? max(1, (int) $this->option('limit')) : null;

        $allGames = MatchGame::with('dataset')
            ->whereNotNull('team_1_picks')
            ->where('team_1_picks', '!=', '[]')
            ->where('team_1_picks', '!=', '')
            ->orderBy('id', 'asc')
            ->get();

        if ($allGames->isEmpty()) {
            $this->error(' Tidak ada data pertandingan turnamen di database.');
            return Command::FAILURE;
        }

        $evalCases = [];
        foreach ($allGames as $game) {
            $isTeam1Win = ($game->team_1_status === 'W');
            $isTeam2Win = ($game->team_2_status === 'W');
            if (!$isTeam1Win && !$isTeam2Win) {
                continue;
            }

            $allyPicks = $isTeam1Win ? $game->team_1_picks : $game->team_2_picks;
            $enemyPicks = $isTeam1Win ? $game->team_2_picks : $game->team_1_picks;
            if (!is_array($allyPicks) || count($allyPicks) < 5) {
                continue;
            }
            if (!is_array($enemyPicks) || count($enemyPicks) < 5) {
                continue;
            }

            $dataset = $game->dataset;
            $rawTeamName = $isTeam1Win ? ($dataset->team_1_name ?? '') : ($dataset->team_2_name ?? '');
            $teamName = $teamDnaService->normalizeTeamName($rawTeamName) ?: $rawTeamName;

            $bannedHeroes = array_values(array_unique(array_filter(array_map('trim', array_merge(
                is_array($game->team_1_bans) ? $game->team_1_bans : [],
                is_array($game->team_2_bans) ? $game->team_2_bans : []
            )))));

            $evalCases[] = [
                'game_id'      => (int) $game->id,
                'team_name'    => $teamName,
                'map_type'     => $game->map_type ?? null,
                'ally_picks'   => array_slice($allyPicks, 0, 4),
                'enemy_picks'  => array_slice($enemyPicks, 0, 5),
                'banned'       => $bannedHeroes,
                'ground_truth' => trim((string) $allyPicks[4]),
            ];

            if ($limit && count($evalCases) >= $limit) {
                break;
            }
        }

        $totalCases = count($evalCases);
        if ($totalCases === 0) {
            $this->warn(' Tidak ada game valid yang memenuhi kriteria evaluasi.');
            return Command::SUCCESS;
        }

        $configs = [
            [
                'label'            => '1. Baseline: Global most-picked saja',
                'm'                => 0,
                'respect_ban'      => 0.0,
                'map_ban'          => 0.0,
                'active_criteria'  => ['global_pick'],
            ],
            [
                'label'            => '2. Baseline: S_dna saja',
                'm'                => 5,
                'respect_ban'      => 0.25,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna'],
            ],
            [
                'label'            => '3. Sensitivity m = 0 (tanpa shrinkage)',
                'm'                => 0,
                'respect_ban'      => 0.25,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna', 'comp', 'counter', 'map'],
            ],
            [
                'label'            => '4. Sensitivity m = 2',
                'm'                => 2,
                'respect_ban'      => 0.25,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna', 'comp', 'counter', 'map'],
            ],
            [
                'label'            => '5. Model Final (m = 5, respect_ban = 0.25, ban_map = 0.50)',
                'm'                => 5,
                'respect_ban'      => 0.25,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna', 'comp', 'counter', 'map'],
            ],
            [
                'label'            => '6. Sensitivity m = 10',
                'm'                => 10,
                'respect_ban'      => 0.25,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna', 'comp', 'counter', 'map'],
            ],
            [
                'label'            => '7. Model Awal (3 kriteria, respect_ban = 0, tanpa S_map)',
                'm'                => 5,
                'respect_ban'      => 0.0,
                'map_ban'          => 0.0,
                'active_criteria'  => ['dna', 'comp', 'counter'],
            ],
            [
                'label'            => '8. Ablasi: 3 kriteria + respect_ban = 0.25 (tanpa S_map)',
                'm'                => 5,
                'respect_ban'      => 0.25,
                'map_ban'          => 0.0,
                'active_criteria'  => ['dna', 'comp', 'counter'],
            ],
            [
                'label'            => '9. Ablasi: 4 kriteria + S_map (ban_map = 0.50), respect_ban = 0',
                'm'                => 5,
                'respect_ban'      => 0.0,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna', 'comp', 'counter', 'map'],
            ],
            [
                'label'            => '10. Sensitivity bobot ban sama: m = 5, respect_ban = 0.50, ban_map = 0.50',
                'm'                => 5,
                'respect_ban'      => 0.50,
                'map_ban'          => 0.50,
                'active_criteria'  => ['dna', 'comp', 'counter', 'map'],
            ],
        ];

        $this->info(" Mengevaluasi {$totalCases} game × " . count($configs) . ' konfigurasi (strict anti-leak Leave-One-Out)...');
        $startTime = microtime(true);

        $tableRows = [];
        foreach ($configs as $cfg) {
            $hit1 = 0;
            $hit3 = 0;
            $hit5 = 0;
            $hit10 = 0;
            $mrrSum = 0.0;

            foreach ($evalCases as $case) {
                $res = $recommendationService->recommend(
                    allyPicks: $case['ally_picks'],
                    enemyPicks: $case['enemy_picks'],
                    bannedHeroes: $case['banned'],
                    teamName: $case['team_name'],
                    limit: 10,
                    mapType: $case['map_type'],
                    excludeMapGameId: $case['game_id'],
                    excludeMapHero: $case['ground_truth'],
                    mShrinkage: $cfg['m'],
                    respectBanWeight: $cfg['respect_ban'],
                    mapBanWeight: $cfg['map_ban'],
                    activeCriteria: $cfg['active_criteria']
                );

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

            $hr1 = number_format(($hit1 / $totalCases) * 100, 2) . '%';
            $hr3 = number_format(($hit3 / $totalCases) * 100, 2) . '%';
            $hr5 = number_format(($hit5 / $totalCases) * 100, 2) . '%';
            $hr10 = number_format(($hit10 / $totalCases) * 100, 2) . '%';
            $mrr = number_format($mrrSum / $totalCases, 4);

            $tableRows[] = [$cfg['label'], $hr1, $hr3, $hr5, $hr10, $mrr];
            $this->line("  <fg=gray>✓ Selesai:</> {$cfg['label']} <fg=green>(MRR {$mrr})</>");
        }

        $elapsed = round(microtime(true) - $startTime, 2);
        $this->newLine();
        $this->table(['Konfigurasi', 'HR@1', 'HR@3', 'HR@5', 'HR@10', 'MRR'], $tableRows);
        $this->line(" <fg=green;options=bold>✓ Total waktu komputasi ({$totalCases} game × 10 konfigurasi):</> {$elapsed} detik");
        $this->newLine();

        return Command::SUCCESS;
    }
}
