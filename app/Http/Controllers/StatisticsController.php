<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CsvDataService;
use App\Models\MapPool;
use App\Models\MatchGame;
use Illuminate\Support\Facades\Schema;

class StatisticsController extends Controller
{
    protected CsvDataService $csvService;

    public function __construct(CsvDataService $csvService)
    {
        $this->csvService = $csvService;
    }

    public function index(Request $request)
    {
        $heroes = $this->csvService->getHeroes();

        $rawStage = $request->query('stage', 'overall');
        $activeStage = is_string($rawStage) ? strtolower(trim($rawStage)) : 'overall';
        if (!in_array($activeStage, ['overall', 'regular', 'playoffs'], true)) {
            $activeStage = 'overall';
        }

        $rawTab = $request->query('tab', 'overall');
        $activeTab = (is_string($rawTab) && strtolower(trim($rawTab)) === 'maps') ? 'maps' : 'overall';

        $baseValidQuery = MatchGame::whereNotNull('team_1_picks')
            ->where('team_1_picks', '!=', '[]')
            ->where('team_1_picks', '!=', '');

        $totalOverallGames = (clone $baseValidQuery)->count();
        $totalRegularGames = (clone $baseValidQuery)->whereHas('dataset', fn($q) => $q->where('stage_name', 'like', '%Regular%'))->count();
        $totalPlayoffGames = (clone $baseValidQuery)->whereHas('dataset', fn($q) => $q->where('stage_name', 'like', '%Playoff%'))->count();

        $validGamesQuery = clone $baseValidQuery;
        if ($activeStage === 'regular') {
            $validGamesQuery->whereHas('dataset', fn($q) => $q->where('stage_name', 'like', '%Regular%'));
            $totalGames = $totalRegularGames;
        } elseif ($activeStage === 'playoffs') {
            $validGamesQuery->whereHas('dataset', fn($q) => $q->where('stage_name', 'like', '%Playoff%'));
            $totalGames = $totalPlayoffGames;
        } else {
            $totalGames = $totalOverallGames;
        }

        $statsMap = [];
        foreach ($heroes as $h) {
            $key = $h->clean_key;
            $statsMap[$key] = [
                'name'            => $h->hero_name,
                'clean_key'       => $key,
                'portrait'        => $h->portrait,
                'role'            => $h->class ?: ($h->primary_class ?: 'Hero'),
                'primary_role'    => $h->primary_class ?: 'Hero',
                'lane'            => $h->lanes_array ?? [],
                'speciality'      => $h->specialties ?? [],
                'picks'           => 0,
                'wins'            => 0,
                'losses'          => 0,
                'wr'              => 0.0,
                'pick_rate'       => 0.0,
                'blue_picks'      => 0,
                'blue_wins'       => 0,
                'blue_losses'     => 0,
                'blue_wr'         => 0.0,
                'red_picks'       => 0,
                'red_wins'        => 0,
                'red_losses'      => 0,
                'red_wr'          => 0.0,
                'bans'            => 0,
                'ban_rate'        => 0.0,
                'picks_bans'      => 0,
                'picks_bans_rate' => 0.0,
                'wr_tag'          => 'LOW',
                'pick_tag'        => 'RARE',
                'ban_tag'         => 'LOW',
                'initial'         => strtoupper(substr($h->hero_name, 0, 1)),
                'initial_bg'      => 'bg-[#FCECEE] text-[#700B1A]',
            ];
        }

        if ($totalGames > 0) {
            $games = $validGamesQuery->with('details')->get();

            foreach ($games as $game) {
                $t1Win = ($game->team_1_status === 'W');
                $t2Win = ($game->team_2_status === 'W');
                $t1Side = $game->team_1_side ?: 'Blue';
                $t2Side = $game->team_2_side ?: ($t1Side === 'Blue' ? 'Red' : 'Blue');

                $t1Picks = is_array($game->team_1_picks) ? $game->team_1_picks : (json_decode($game->team_1_picks, true) ?: []);
                $t2Picks = is_array($game->team_2_picks) ? $game->team_2_picks : (json_decode($game->team_2_picks, true) ?: []);
                $t1Bans  = is_array($game->team_1_bans) ? $game->team_1_bans : (json_decode($game->team_1_bans, true) ?: []);
                $t2Bans  = is_array($game->team_2_bans) ? $game->team_2_bans : (json_decode($game->team_2_bans, true) ?: []);

                if (empty($t1Picks) && $game->relationLoaded('details') && $game->details->isNotEmpty()) {
                    $t1Picks = $game->details->where('team_position', 1)->where('type', 'pick')->pluck('hero_name')->all();
                    $t2Picks = $game->details->where('team_position', 2)->where('type', 'pick')->pluck('hero_name')->all();
                    $t1Bans  = $game->details->where('team_position', 1)->where('type', 'ban')->pluck('hero_name')->all();
                    $t2Bans  = $game->details->where('team_position', 2)->where('type', 'ban')->pluck('hero_name')->all();
                }

                foreach ($t1Picks as $hName) {
                    $k = preg_replace('/[^a-z0-9]/', '', strtolower($hName));
                    if (!isset($statsMap[$k])) {
                        $statsMap[$k] = $this->createEmptyStatItem($hName);
                    }
                    $statsMap[$k]['picks']++;
                    if ($t1Win) {
                        $statsMap[$k]['wins']++;
                        if ($t1Side === 'Blue') $statsMap[$k]['blue_wins']++; else $statsMap[$k]['red_wins']++;
                    } else {
                        $statsMap[$k]['losses']++;
                        if ($t1Side === 'Blue') $statsMap[$k]['blue_losses']++; else $statsMap[$k]['red_losses']++;
                    }
                    if ($t1Side === 'Blue') $statsMap[$k]['blue_picks']++; else $statsMap[$k]['red_picks']++;
                }

                foreach ($t2Picks as $hName) {
                    $k = preg_replace('/[^a-z0-9]/', '', strtolower($hName));
                    if (!isset($statsMap[$k])) {
                        $statsMap[$k] = $this->createEmptyStatItem($hName);
                    }
                    $statsMap[$k]['picks']++;
                    if ($t2Win) {
                        $statsMap[$k]['wins']++;
                        if ($t2Side === 'Blue') $statsMap[$k]['blue_wins']++; else $statsMap[$k]['red_wins']++;
                    } else {
                        $statsMap[$k]['losses']++;
                        if ($t2Side === 'Blue') $statsMap[$k]['blue_losses']++; else $statsMap[$k]['red_losses']++;
                    }
                    if ($t2Side === 'Blue') $statsMap[$k]['blue_picks']++; else $statsMap[$k]['red_picks']++;
                }

                foreach (array_merge($t1Bans, $t2Bans) as $hName) {
                    $k = preg_replace('/[^a-z0-9]/', '', strtolower($hName));
                    if (!isset($statsMap[$k])) {
                        $statsMap[$k] = $this->createEmptyStatItem($hName);
                    }
                    $statsMap[$k]['bans']++;
                }
            }

            foreach ($statsMap as &$s) {
                $s['wr'] = $s['picks'] > 0 ? round(($s['wins'] / $s['picks']) * 100, 2) : 0.0;
                $s['pick_rate'] = round(($s['picks'] / $totalGames) * 100, 2);
                $s['blue_wr'] = $s['blue_picks'] > 0 ? round(($s['blue_wins'] / $s['blue_picks']) * 100, 2) : 0.0;
                $s['red_wr'] = $s['red_picks'] > 0 ? round(($s['red_wins'] / $s['red_picks']) * 100, 2) : 0.0;
                $s['ban_rate'] = round(($s['bans'] / $totalGames) * 100, 2);
                $s['picks_bans'] = $s['picks'] + $s['bans'];
                $s['picks_bans_rate'] = round(($s['picks_bans'] / $totalGames) * 100, 2);

                $s['wr_tag'] = $s['wr'] >= 58 ? 'HIGH' : ($s['wr'] >= 50 ? 'AVERAGE' : 'LOW');
                $s['pick_tag'] = match (true) {
                    $s['pick_rate'] >= 30 => 'CORE PICK',
                    $s['pick_rate'] >= 20 => 'POPULAR',
                    $s['pick_rate'] >= 15 => 'STANDARD',
                    $s['pick_rate'] >= 5  => 'CONTESTED',
                    $s['pick_rate'] >= 1  => 'POCKET PICK',
                    default               => 'RARE',
                };
                $s['ban_tag'] = match (true) {
                    $s['ban_rate'] >= 50 => 'OFTEN BANNED',
                    $s['ban_rate'] >= 20 => 'MODERATE',
                    default              => 'LOW',
                };
            }
            unset($s);
        }

        $heroRows = array_values($statsMap);
        usort($heroRows, function ($a, $b) {
            if ($a['picks'] !== $b['picks']) {
                return $b['picks'] <=> $a['picks'];
            }
            if ($a['wr'] != $b['wr']) {
                return $b['wr'] <=> $a['wr'];
            }
            if ($a['bans'] !== $b['bans']) {
                return $b['bans'] <=> $a['bans'];
            }
            return strcmp($a['name'], $b['name']);
        });

        if (!empty($heroRows)) {
            $heroRows[0]['initial_bg'] = 'bg-[#700B1A] text-white';
        }

        $topBanHero = collect($heroRows)->sortByDesc('ban_rate')->first();
        $topPickHero = collect($heroRows)->sortByDesc('pick_rate')->first();
        // Prioritaskan hero dengan sample pick representatif agar top WR tidak bias sampel kecil
        $topWrHero = collect($heroRows)->where('picks', '>=', min(10, max(2, (int)($totalGames * 0.05))))->sortByDesc('wr')->first() 
            ?? collect($heroRows)->where('picks', '>=', 2)->sortByDesc('wr')->first() 
            ?? ($heroRows[0] ?? null);

        $mapAnalytics = $this->buildMapAnalytics();

        return view('hero_statistics', compact(
            'heroRows',
            'totalGames',
            'activeStage',
            'activeTab',
            'totalOverallGames',
            'totalRegularGames',
            'totalPlayoffGames',
            'topBanHero',
            'topPickHero',
            'topWrHero',
            'mapAnalytics'
        ));
    }

    /**
     * Menghitung statistik Hero per Map aktif (Pick, Ban, Presence, Win Rate, Shrunk WR m=5)
     * secara dinamis dari tabel match_games tanpa distribusi role lane.
     */
    protected function buildMapAnalytics(): array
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

        try {
            if (!Schema::hasTable('match_games')) {
                return [];
            }

            $allValidGames = MatchGame::whereNotNull('team_1_picks')
                ->where('team_1_picks', '!=', '[]')
                ->where('team_1_picks', '!=', '')
                ->get();
        } catch (\Throwable $e) {
            return [];
        }

        $globalHeroStats = [];
        $mapBuckets = [];

        foreach ($allValidGames as $game) {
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
                ];
            }
            $mapBuckets[$mapName]['total_games']++;

            $sides = [
                ['picks' => $t1Picks, 'win' => ($game->team_1_status ?? '') === 'W'],
                ['picks' => $t2Picks, 'win' => ($game->team_2_status ?? '') === 'W'],
            ];

            foreach ($sides as $side) {
                foreach ($side['picks'] as $heroName) {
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
                if ($b['picks'] !== $a['picks']) {
                    return $b['picks'] <=> $a['picks'];
                }
                if ($b['presence'] !== $a['presence']) {
                    return $b['presence'] <=> $a['presence'];
                }
                if ($b['shrunk_win_rate'] !== $a['shrunk_win_rate']) {
                    return $b['shrunk_win_rate'] <=> $a['shrunk_win_rate'];
                }
                return strcmp($a['name'], $b['name']);
            });

            $result[] = [
                'name'        => $mapName,
                'total_games' => (int) $bucket['total_games'],
                'heroes'      => $heroRows,
            ];
        }

        usort($result, fn (array $a, array $b) => $b['total_games'] <=> $a['total_games']);

        return $result;
    }

    protected function createEmptyStatItem(string $heroName): array
    {
        $portrait = $this->csvService->resolveHeroPortrait($heroName);
        return [
            'name'            => trim($heroName),
            'clean_key'       => preg_replace('/[^a-z0-9]/', '', strtolower($heroName)),
            'portrait'        => $portrait,
            'role'            => 'Hero',
            'primary_role'    => 'Hero',
            'lane'            => ['Mid'],
            'speciality'      => ['Damage'],
            'picks'           => 0,
            'wins'            => 0,
            'losses'          => 0,
            'wr'              => 0.0,
            'pick_rate'       => 0.0,
            'blue_picks'      => 0,
            'blue_wins'       => 0,
            'blue_losses'     => 0,
            'blue_wr'         => 0.0,
            'red_picks'       => 0,
            'red_wins'        => 0,
            'red_losses'      => 0,
            'red_wr'          => 0.0,
            'bans'            => 0,
            'ban_rate'        => 0.0,
            'picks_bans'      => 0,
            'picks_bans_rate' => 0.0,
            'wr_tag'          => 'LOW',
            'pick_tag'        => 'RARE',
            'ban_tag'         => 'LOW',
            'initial'         => strtoupper(substr(trim($heroName), 0, 1)),
            'initial_bg'      => 'bg-[#FCECEE] text-[#700B1A]',
        ];
    }
}
