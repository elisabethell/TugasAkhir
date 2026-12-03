<?php

namespace App\Console\Commands;

use App\Services\HeroArchetypeService;
use App\Services\TeamDraftDnaService;
use Illuminate\Console\Command;

class HeroArchetypesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hero:archetypes-report
                            {--export=storage/app/coach_archetype_review.csv : Path file CSV review untuk Coach}
                            {--team= : Tampilkan breakdown khusus satu tim MPL ID S18}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate klasifikasi Combat Archetype otomatis (tanpa label manual) & ringkasan pola draft 9 tim MPL ID S18 untuk review Coach';

    public function handle(
        HeroArchetypeService $archetypeService,
        TeamDraftDnaService $teamDnaService
    ): int {
        $this->newLine();
        $this->line(' <bg=red;fg=white;options=bold> METASCOUT </><fg=gray> • Rule-Based Hero Archetype & Team Draft Pattern Report</>');
        $this->line(' <fg=gray>Sumber: 5 Atribut Coach (MLBB_Hero_Stats.csv) + Role/Specialty + Dataset Liquipedia MPL ID S18</>');
        $this->newLine();

        $allClassified = $archetypeService->classifyAll();

        // 1. Export CSV untuk validasi / revisi Coach
        $exportOpt = (string) $this->option('export');
        $exportPath = str_starts_with($exportOpt, '/') ? $exportOpt : base_path($exportOpt);
        $dir = dirname($exportPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $fp = fopen($exportPath, 'w');
        if ($fp !== false) {
            // UTF-8 BOM agar rapi dibuka langsung di Microsoft Excel / Google Sheets
            fwrite($fp, "\xEF\xBB\xBF");
            fputcsv($fp, [
                'Hero',
                'Role 1',
                'Role 2',
                'Lane 1',
                'Lane 2',
                'Sustainability',
                'Attack Power',
                'Crowd Control',
                'Mobility',
                'Lane Control',
                'Specialty',
                'Auto Primary Archetype',
                'Auto Combat Archetypes',
                'Auto Tank Subtype',
                'Auto Tactical Functions',
                'Coach Format Label',
                'Revisi Coach (Diisi jika koreksi)',
            ]);

            foreach ($allClassified as $item) {
                fputcsv($fp, [
                    $item['hero_name'],
                    $item['role_1'],
                    $item['role_2'] ?? '',
                    $item['lane_1'] ?? '',
                    $item['lane_2'] ?? '',
                    $item['stats']['sustainability'],
                    $item['stats']['attack_power'],
                    $item['stats']['crowd_control'],
                    $item['stats']['mobility'],
                    $item['stats']['lane_control'],
                    implode(', ', $item['specialties']),
                    $item['primary_archetype'],
                    implode(' | ', $item['combat_archetypes']),
                    $item['tank_archetype'] ?? '',
                    implode(' | ', $item['tactical_functions']),
                    $item['coach_label'],
                    '',
                ]);
            }
            fclose($fp);
        }

        $this->info("✓ Total hero terklasifikasi otomatis: " . count($allClassified));
        $this->info("✓ File CSV review Coach diekspor ke: {$exportPath}");
        $this->newLine();

        // 2. Ringkasan Pola Archetype 9 Tim MPL ID S18 (dari data Liquipedia)
        $teamFilter = $this->option('team') ? trim((string) $this->option('team')) : null;
        $teamsDna = $teamDnaService->getAllTeamsDna();

        $rows = [];
        foreach ($teamsDna as $dna) {
            if ($teamFilter && stripos($dna['team_name'], $teamFilter) === false) {
                continue;
            }
            $profile = $dna['archetype_profile'] ?? null;
            $topCombat = $profile ? array_slice($profile['combat_archetypes'], 0, 3) : [];
            $topTac = $profile ? array_slice($profile['tactical_functions'], 0, 2) : [];

            $combatSummary = implode(', ', array_map(
                fn ($c) => "{$c['archetype']} ({$c['avg_per_game']}/game, {$c['win_rate']}% WR)",
                $topCombat
            ));
            $tacSummary = implode(', ', array_map(
                fn ($t) => "{$t['function']} ({$t['game_rate']}%)",
                $topTac
            ));

            $rows[] = [
                $dna['team_name'],
                $dna['total_games'] . " ({$dna['win_rate_formatted']})",
                $profile['dominant_pattern'] ?? '—',
                $combatSummary ?: '—',
                $tacSummary ?: '—',
            ];
        }

        $this->info('=== POLA ARCHETYPE DRAFT 9 TIM MPL ID SEASON 18 (LIQUIPEDIA + RULE ENGINE) ===');
        $this->table(
            ['Tim MPL ID S18', 'Game (WR)', 'Pola Dominan', 'Top 3 Combat Archetypes', 'Top Tactical Functions'],
            $rows
        );
        $this->newLine();

        return Command::SUCCESS;
    }
}
