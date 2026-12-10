<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MapPool;
use App\Models\MatchDataset;
use App\Services\LiquipediaApiService;
use App\Services\CsvDataService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class DatasetController extends Controller
{
    protected LiquipediaApiService $liquipediaService;
    protected CsvDataService $csvService;

    public function __construct(LiquipediaApiService $liquipediaService, CsvDataService $csvService)
    {
        $this->liquipediaService = $liquipediaService;
        $this->csvService = $csvService;
    }

    /**
     * Halaman Dataset Pertandingan (Publik & Terbuka untuk Umum)
     * Mengambil HANYA data riil dari database turnamen MPL ID Season 18.
     */
    public function index(Request $request)
    {
        $seriesMatches = collect();
        $matches = collect();
        $dbConnected = false;
        $dbErrorMessage = null;

        try {
            $hasDatabaseTable = Schema::hasTable('match_datasets') && Schema::hasTable('match_games');

            if ($hasDatabaseTable) {
                $dbConnected = true;

                // Pastikan pembeda babak Grand Final vs Lower Bracket Final tersimpan akurat
                MatchDataset::where('match_id', 'like', '%R03-M002%')->update(['stage_name' => 'Lower Bracket Final']);
                MatchDataset::where('match_id', 'like', '%R04-M001%')->update(['stage_name' => 'Grand Final Playoffs']);

                // Query murni relasi database: MatchDataset beserta games (hanya game valid yang dimainkan) dan details
                $matchesQuery = function() {
                    return MatchDataset::with(['games' => function($q) {
                        $q->where(function($sub) {
                            $sub->whereNotNull('team_1_picks')
                                ->where('team_1_picks', '!=', '[]')
                                ->where('team_1_picks', '!=', '');
                        })->orWhere(function($sub) {
                            $sub->whereNotNull('team_2_picks')
                                ->where('team_2_picks', '!=', '[]')
                                ->where('team_2_picks', '!=', '');
                        });
                    }, 'games.details'])->orderBy('match_date', 'desc')->get();
                };

                $matches = $matchesQuery();

                // Jika tabel masih kosong atau belum lengkap (<10 seri), sinkronkan dataset lengkap MPL ID Season 18 (215+ games)
                if ($matches->isEmpty() || $matches->count() < 10) {
                    try {
                        $this->liquipediaService->seedCompleteMplSeason18Dataset();
                        $matches = $matchesQuery();
                    } catch (\Throwable $seedEx) {
                        \Illuminate\Support\Facades\Log::warning('Gagal auto-seed match dataset: ' . $seedEx->getMessage());
                    }
                }
                $matches->each(function ($match) {
                    if ($match->games) {
                        $match->games->each(function ($game) use ($match) {
                            $game->setAttribute('vod_url', $game->resolveVodUrl($match));
                        });
                    }
                });

                $seriesMatches = $matches;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('DatasetController index DB error: ' . $e->getMessage());
            $dbConnected = false;
            $dbErrorMessage = $e->getMessage();
        }

        $totalSeries = $matches->count();
        $totalGames = $matches->sum(fn($m) => $m->games ? $m->games->count() : 0);

        $regularCount = $matches->filter(fn($m) => stripos($m->stage_name, 'regular') !== false)->count();
        $playoffsCount = $matches->filter(fn($m) => stripos($m->stage_name, 'playoff') !== false || stripos($m->stage_name, 'final') !== false)->count();

        $rawStage = $request->query('stage', 'regular');
        $activeStage = is_string($rawStage) ? strtolower(trim($rawStage)) : 'regular';
        if (!in_array($activeStage, ['regular', 'playoffs', 'maps', 'all'], true)) {
            $activeStage = 'regular';
        }

        $csvSummary = $this->csvService->getTournamentSummary();
        $heroPortraitsMap = $this->csvService->getCsvPortraitMap();
        $mapAnalytics = $this->buildMapAnalytics($matches);

        return view('dataset_list', compact(
            'matches',
            'seriesMatches',
            'totalSeries',
            'totalGames',
            'regularCount',
            'playoffsCount',
            'activeStage',
            'csvSummary',
            'dbConnected',
            'dbErrorMessage',
            'heroPortraitsMap',
            'mapAnalytics'
        ));
    }

    /**
     * Menghitung statistik Analitik Hero per Map (Pick, Ban, Presence, Role Gold/EXP Lane)
     * secara dinamis dari tabel match_games dan difilter ke map yang berstatus is_active = true.
     */
    protected function buildMapAnalytics($matches): array
    {
        $activeMapKeys = null;
        try {
            if (Schema::hasTable('map_pools') && MapPool::count() > 0) {
                $activeMapKeys = [];
                foreach (MapPool::active()->pluck('name') as $activeName) {
                    $mKey = preg_replace('/[^a-z0-9]/', '', strtolower((string) $activeName)) ?? '';
                    if ($mKey !== '') {
                        $activeMapKeys[$mKey] = trim((string) $activeName);
                    }
                }
            }
        } catch (\Throwable $e) {
            $activeMapKeys = null;
        }

        $heroRoleByKey = [];
        foreach ($this->csvService->getHeroes() as $hero) {
            $hKey = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($hero->hero_name ?? ''))) ?? '';
            if ($hKey !== '') {
                $heroRoleByKey[$hKey] = trim((string) ($hero->role_1 ?? $hero->primary_class ?? 'Unknown')) ?: 'Unknown';
            }
        }

        $globalHeroStats = [];
        $mapBuckets = [];

        foreach ($matches as $match) {
            foreach ($match->games ?? [] as $game) {
                $t1Picks = is_array($game->team_1_picks) ? array_values(array_filter(array_map('trim', $game->team_1_picks))) : [];
                $t2Picks = is_array($game->team_2_picks) ? array_values(array_filter(array_map('trim', $game->team_2_picks))) : [];
                if (empty($t1Picks) && empty($t2Picks)) {
                    continue;
                }

                $t1Bans = is_array($game->team_1_bans) ? array_values(array_filter(array_map('trim', $game->team_1_bans))) : [];
                $t2Bans = is_array($game->team_2_bans) ? array_values(array_filter(array_map('trim', $game->team_2_bans))) : [];

                $rawMap = trim((string) ($game->map_type ?? ''));
                if ($rawMap === '' || str_starts_with($rawMap, '{')) {
                    $decoded = str_starts_with($rawMap, '{') ? json_decode($rawMap, true) : null;
                    $mapName = is_array($decoded) ? trim((string) ($decoded['name'] ?? 'Standard Map')) : 'Standard Map';
                } else {
                    $mapName = ucwords(strtolower($rawMap));
                }

                if (!isset($mapBuckets[$mapName])) {
                    $mapBuckets[$mapName] = [
                        'name'        => $mapName,
                        'total_games' => 0,
                        'heroes'      => [],
                        'gold_roles'  => [],
                        'exp_roles'   => [],
                    ];
                }
                $mapBuckets[$mapName]['total_games']++;

                $sides = [
                    ['picks' => $t1Picks, 'win' => ($game->team_1_status ?? '') === 'W'],
                    ['picks' => $t2Picks, 'win' => ($game->team_2_status ?? '') === 'W'],
                ];

                foreach ($sides as $side) {
                    foreach ($side['picks'] as $pIdx => $heroName) {
                        $hKey = preg_replace('/[^a-z0-9]/', '', strtolower($heroName)) ?? '';
                        if ($hKey === '') {
                            continue;
                        }

                        if (!isset($globalHeroStats[$hKey])) {
                            $globalHeroStats[$hKey] = ['games' => 0, 'wins' => 0];
                        }
                        $globalHeroStats[$hKey]['games']++;
                        if ($side['win']) {
                            $globalHeroStats[$hKey]['wins']++;
                        }

                        if (!isset($mapBuckets[$mapName]['heroes'][$hKey])) {
                            $mapBuckets[$mapName]['heroes'][$hKey] = [
                                'name'     => $heroName,
                                'portrait' => $this->csvService->resolveHeroPortrait($heroName),
                                'picks'    => 0,
                                'bans'     => 0,
                                'wins'     => 0,
                            ];
                        }
                        $mapBuckets[$mapName]['heroes'][$hKey]['picks']++;
                        if ($side['win']) {
                            $mapBuckets[$mapName]['heroes'][$hKey]['wins']++;
                        }

                        $roleName = $heroRoleByKey[$hKey] ?? 'Unknown';
                        if ($pIdx === 0) {
                            if (!isset($mapBuckets[$mapName]['exp_roles'][$roleName])) {
                                $mapBuckets[$mapName]['exp_roles'][$roleName] = ['picks' => 0, 'wins' => 0];
                            }
                            $mapBuckets[$mapName]['exp_roles'][$roleName]['picks']++;
                            if ($side['win']) {
                                $mapBuckets[$mapName]['exp_roles'][$roleName]['wins']++;
                            }
                        } elseif ($pIdx === 3) {
                            if (!isset($mapBuckets[$mapName]['gold_roles'][$roleName])) {
                                $mapBuckets[$mapName]['gold_roles'][$roleName] = ['picks' => 0, 'wins' => 0];
                            }
                            $mapBuckets[$mapName]['gold_roles'][$roleName]['picks']++;
                            if ($side['win']) {
                                $mapBuckets[$mapName]['gold_roles'][$roleName]['wins']++;
                            }
                        }
                    }
                }

                foreach (array_merge($t1Bans, $t2Bans) as $banName) {
                    $bKey = preg_replace('/[^a-z0-9]/', '', strtolower($banName)) ?? '';
                    if ($bKey === '') {
                        continue;
                    }
                    if (!isset($mapBuckets[$mapName]['heroes'][$bKey])) {
                        $mapBuckets[$mapName]['heroes'][$bKey] = [
                            'name'     => $banName,
                            'portrait' => $this->csvService->resolveHeroPortrait($banName),
                            'picks'    => 0,
                            'bans'     => 0,
                            'wins'     => 0,
                        ];
                    }
                    $mapBuckets[$mapName]['heroes'][$bKey]['bans']++;
                }
            }
        }

        $m = 5;
        $result = [];
        foreach ($mapBuckets as $mapName => $bucket) {
            $mapKey = preg_replace('/[^a-z0-9]/', '', strtolower($mapName)) ?? '';
            if ($activeMapKeys !== null && !isset($activeMapKeys[$mapKey])) {
                continue;
            }

            $totalMapGames = max(1, (int) $bucket['total_games']);
            $heroRows = [];

            foreach ($bucket['heroes'] as $hKey => $hData) {
                $gStat = $globalHeroStats[$hKey] ?? ['games' => 0, 'wins' => 0];
                $wGlobal = $gStat['games'] > 0 ? ($gStat['wins'] / $gStat['games']) : 0.5;

                $picks = (int) $hData['picks'];
                $bans = (int) $hData['bans'];
                $wins = (int) $hData['wins'];
                $presence = $picks + $bans;

                $pickRate = round(($picks / $totalMapGames) * 100, 1);
                $banRate = round(($bans / $totalMapGames) * 100, 1);
                $presenceRate = round(($presence / $totalMapGames) * 100, 1);
                $winRate = $picks > 0 ? round(($wins / $picks) * 100, 1) : 0.0;
                $shrunkWr = round((($wins + ($m * $wGlobal)) / ($picks + $m)) * 100, 1);

                $heroRows[] = [
                    'name'            => $hData['name'],
                    'portrait'        => $hData['portrait'],
                    'picks'           => $picks,
                    'pick_rate'       => $pickRate,
                    'bans'            => $bans,
                    'ban_rate'        => $banRate,
                    'presence'        => $presence,
                    'presence_rate'   => $presenceRate,
                    'wins'            => $wins,
                    'win_rate'        => $winRate,
                    'shrunk_win_rate' => $shrunkWr,
                ];
            }

            usort($heroRows, function (array $a, array $b) {
                if ($b['presence'] !== $a['presence']) {
                    return $b['presence'] <=> $a['presence'];
                }
                if ($b['picks'] !== $a['picks']) {
                    return $b['picks'] <=> $a['picks'];
                }
                if ($b['shrunk_win_rate'] !== $a['shrunk_win_rate']) {
                    return $b['shrunk_win_rate'] <=> $a['shrunk_win_rate'];
                }
                return strcmp($a['name'], $b['name']);
            });

            $formatRoles = static function (array $roleMap): array {
                $tot = max(1, array_sum(array_column($roleMap, 'picks')));
                $out = [];
                foreach ($roleMap as $rName => $rs) {
                    $pk = (int) $rs['picks'];
                    $wn = (int) $rs['wins'];
                    $out[] = [
                        'role'     => $rName,
                        'picks'    => $pk,
                        'pct'      => round(($pk / $tot) * 100, 1),
                        'wins'     => $wn,
                        'win_rate' => $pk > 0 ? round(($wn / $pk) * 100, 1) : 0.0,
                    ];
                }
                usort($out, fn (array $a, array $b) => $b['picks'] <=> $a['picks'] ?: strcmp($a['role'], $b['role']));
                return $out;
            };

            $result[] = [
                'name'            => $mapName,
                'total_games'     => (int) $bucket['total_games'],
                'heroes'          => $heroRows,
                'gold_lane_roles' => $formatRoles($bucket['gold_roles']),
                'exp_lane_roles'  => $formatRoles($bucket['exp_roles']),
            ];
        }

        usort($result, fn (array $a, array $b) => $b['total_games'] <=> $a['total_games']);

        return $result;
    }

    /**
     * Endpoint untuk Tombol Sinkronisasi Data Liquipedia di Panel Admin
     */
    public function syncLiquipedia(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Sesi login tidak sah.');
        }

        $validated = $request->validate([
            'pagename' => ['nullable', 'string', 'max:150', 'regex:/^[A-Za-z0-9_\/-]+$/'],
            'limit'    => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $pageName = $validated['pagename'] ?? 'MPL/Indonesia/Season_18';
        $limit = (int) ($validated['limit'] ?? 1000);

        $result = $this->liquipediaService->syncTournamentMatches($pageName, $limit);

        if ($result['success']) {
            return redirect()->route('matches')->with('success', $result['message']);
        } else {
            return redirect()->route('matches')->with('error', $result['message']);
        }
    }

    public function seedMockup()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login');
        }

        $this->liquipediaService->seedMockupSampleMatch();
        return redirect()->route('matches')->with('success', 'Sample data mockup Alter Ego 3 - 1 ONIC berhasil disinkronkan ke database lokal.');
    }
}
