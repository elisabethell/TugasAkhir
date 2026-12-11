<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CsvDataService;
use App\Services\LiquipediaApiService;
use App\Models\MatchDataset;
use App\Models\MatchGame;
use App\Models\MapPool;
use App\Models\CoachReview;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class HomeController extends Controller
{
    protected CsvDataService $csvService;
    protected LiquipediaApiService $liquipediaService;

    public function __construct(CsvDataService $csvService, LiquipediaApiService $liquipediaService)
    {
        $this->csvService = $csvService;
        $this->liquipediaService = $liquipediaService;
    }

    public function landing()
    {
        $totalHeroes = 133;
        $totalGames = 0;
        $totalMatches = 0;
        $activeMaps = [];
        $coachReviews = collect();

        try {
            if (Schema::hasTable('match_games')) {
                $totalGames = MatchGame::whereNotNull('team_1_picks')
                    ->where('team_1_picks', '!=', '[]')
                    ->where('team_1_picks', '!=', '')
                    ->count();
            }
            if (Schema::hasTable('match_datasets')) {
                $totalMatches = MatchDataset::count();
            }
            if (Schema::hasTable('map_pools') && MapPool::count() > 0) {
                $activeMaps = MapPool::active()->orderBy('id', 'asc')->limit(4)->get()->map(function (MapPool $m) {
                    return [
                        'name'  => $m->name,
                        'image' => $this->csvService->getMapImage($m->name),
                    ];
                })->values()->all();
            }
            if (Schema::hasTable('coach_reviews')) {
                $coachReviews = CoachReview::visible()->latest()->limit(15)->get();
            }
        } catch (\Throwable $e) {
            // Gunakan default aman bila tabel belum tersedia
        }

        if (empty($activeMaps)) {
            $activeMaps = [
                ['name' => 'Flying Cloud',    'image' => asset('images/maps/flying_cloud.webp')],
                ['name' => 'Healing Turtle',  'image' => asset('images/maps/healing_turtle.webp')],
                ['name' => 'Revealing Wisps', 'image' => asset('images/maps/revealing_wisps.webp')],
                ['name' => 'Golden Turret',   'image' => asset('images/maps/golden_turret.webp')],
            ];
        }

        return view('landing', compact('totalHeroes', 'totalGames', 'totalMatches', 'activeMaps', 'coachReviews'));
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'reviewer_name' => 'required|string|min:2|max:80',
            'reviewer_role' => 'nullable|string|max:60',
            'quote'         => 'required|string|min:2|max:360',
            'rating'        => 'nullable|integer|min:1|max:5',
        ]);

        $name  = trim(strip_tags((string) $validated['reviewer_name']));
        $role  = trim(strip_tags((string) ($validated['reviewer_role'] ?? '')));
        $quote = trim(strip_tags((string) $validated['quote']));

        if ($name === '' || $quote === '') {
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Nama dan pesan wajib diisi dengan teks yang valid.',
                ], 422);
            }

            return redirect(route('landing') . '#absenDuluSection')
                ->withErrors(['quote' => 'Nama dan pesan wajib diisi dengan teks yang valid.'])
                ->withInput();
        }

        $finalRole = $role !== '' ? $role : 'Player';
        $created = null;

        if (Schema::hasTable('coach_reviews')) {
            $attributes = [
                'reviewer_name' => $name,
                'reviewer_role' => $finalRole,
                'quote'         => $quote,
                'is_visible'    => true,
            ];

            if (Schema::hasColumn('coach_reviews', 'rating')) {
                $attributes['rating'] = (int) ($validated['rating'] ?? 5);
            }

            $created = CoachReview::create($attributes);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Absen dan masukan berhasil ditambahkan.',
                'review'  => [
                    'id'     => $created?->id,
                    'author' => $name,
                    'role'   => $finalRole,
                    'quote'  => $quote,
                    'rating' => $created?->rating ?? 5,
                    'time'   => 'Baru saja',
                    'isUser' => true,
                ],
            ], 201);
        }

        return redirect(route('landing') . '#absenDuluSection')
            ->with('review_success', 'Terima kasih, absen dan masukan berhasil ditampilkan.');
    }

    public function index()
    {
        try {
            if (Schema::hasTable('match_datasets') && Schema::hasTable('match_games')) {
                if (MatchDataset::count() === 0) {
                    $this->liquipediaService->seedMockupSampleMatch();
                }
            }
        } catch (\Throwable $e) {
        }

        $summary = $this->csvService->getTournamentSummary();

        $totalGames = $summary['totalGames'] ?? 0;
        $fastestFormatted = $summary['fastestFormatted'] ?? '11:00';
        $longestFormatted = $summary['longestFormatted'] ?? '29:28';
        $avgFormatted = $summary['avgFormatted'] ?? '16:10';
        $bluePct = $summary['bluePct'] ?? 50.0;
        $redPct = $summary['redPct'] ?? 50.0;
        $blueCount = $summary['blueWins'] ?? 0;
        $redCount = $summary['redWins'] ?? 0;

        $lastUpdatedDate = '09 November 2026';
        $lastUpdatedTime = '00:30 WIB';

        try {
            if (Schema::hasTable('match_datasets')) {
                $latestMatch = MatchDataset::orderBy('match_date', 'desc')->first();
                if ($latestMatch && $latestMatch->match_date) {
                    $dt = $latestMatch->match_date instanceof Carbon 
                        ? $latestMatch->match_date->copy()->setTimezone('Asia/Jakarta')
                        : Carbon::parse($latestMatch->match_date)->setTimezone('Asia/Jakarta');
                    $lastUpdatedDate = $dt->locale('id')->isoFormat('D MMMM Y');
                    $lastUpdatedTime = $dt->format('H:i') . ' WIB';
                } else {
                    $lastUpdatedDate = Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM Y');
                    $lastUpdatedTime = Carbon::now('Asia/Jakarta')->format('H:i') . ' WIB';
                }
            }
        } catch (\Throwable $e) {
            $lastUpdatedDate = Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM Y');
            $lastUpdatedTime = Carbon::now('Asia/Jakarta')->format('H:i') . ' WIB';
        }

        $patchVersion = '1.9.14';

        $topStats = $this->csvService->getTournamentStatistics();
        $topHeroesRaw = array_slice($topStats, 0, 8);

        $topHeroes = array_map(function($h, $idx) {
            $highlight = match($idx) {
                0 => 'ban',
                1 => 'pick',
                2 => 'win',
                default => 'normal',
            };
            return [
                'initial'   => $h['initial'],
                'name'      => $h['name'],
                'portrait'  => $h['portrait'],
                'role'      => strtoupper($h['role'] ?: 'HERO'),
                'ban_rate'  => number_format($h['ban_rate'], 1) . '%',
                'pick_rate' => number_format($h['pick_rate'], 1) . '%',
                'win_rate'  => number_format($h['wr'], 1) . '%',
                'highlight' => $highlight,
            ];
        }, $topHeroesRaw, array_keys($topHeroesRaw));

        // Hitung metadata dinamis tiap map dari tabel match_games (jumlah game & hero top presence)
        $dynamicMapMeta = [];
        try {
            if (Schema::hasTable('match_games')) {
                $validGames = MatchGame::whereNotNull('team_1_picks')
                    ->where('team_1_picks', '!=', '[]')
                    ->where('team_1_picks', '!=', '')
                    ->whereNotNull('team_2_picks')
                    ->where('team_2_picks', '!=', '[]')
                    ->where('team_2_picks', '!=', '')
                    ->get();

                foreach ($validGames as $g) {
                    $rawMap = trim((string) ($g->map_type ?? ''));
                    if ($rawMap === '' || str_starts_with($rawMap, '{')) {
                        $mapLabel = 'Standard Map';
                    } else {
                        $mapLabel = ucwords(strtolower($rawMap));
                    }
                    $mKey = preg_replace('/[^a-z0-9]/', '', strtolower($mapLabel)) ?? '';
                    if ($mKey === '') {
                        continue;
                    }
                    if (!isset($dynamicMapMeta[$mKey])) {
                        $dynamicMapMeta[$mKey] = ['games' => 0, 'heroes' => []];
                    }
                    $dynamicMapMeta[$mKey]['games']++;

                    foreach (array_merge($g->team_1_picks ?? [], $g->team_2_picks ?? []) as $pk) {
                        $hn = trim((string) $pk);
                        if ($hn === '') continue;
                        if (!isset($dynamicMapMeta[$mKey]['heroes'][$hn])) {
                            $dynamicMapMeta[$mKey]['heroes'][$hn] = ['pres' => 0, 'picks' => 0];
                        }
                        $dynamicMapMeta[$mKey]['heroes'][$hn]['pres']++;
                        $dynamicMapMeta[$mKey]['heroes'][$hn]['picks']++;
                    }
                    foreach (array_merge($g->team_1_bans ?? [], $g->team_2_bans ?? []) as $bn) {
                        $hn = trim((string) $bn);
                        if ($hn === '') continue;
                        if (!isset($dynamicMapMeta[$mKey]['heroes'][$hn])) {
                            $dynamicMapMeta[$mKey]['heroes'][$hn] = ['pres' => 0, 'picks' => 0];
                        }
                        $dynamicMapMeta[$mKey]['heroes'][$hn]['pres']++;
                    }
                }
            }
        } catch (\Throwable $e) {
            $dynamicMapMeta = [];
        }

        $resolveMapMeta = function (string $mapName) use ($dynamicMapMeta): array {
            $mKey = preg_replace('/[^a-z0-9]/', '', strtolower($mapName)) ?? '';
            $entry = $dynamicMapMeta[$mKey] ?? ['games' => 0, 'heroes' => []];
            $gamesCnt = (int) $entry['games'];
            $topHero = null;
            $topPct = null;

            if ($gamesCnt > 0 && !empty($entry['heroes'])) {
                $heroes = $entry['heroes'];
                uasort($heroes, fn (array $a, array $b) => $b['pres'] <=> $a['pres'] ?: $b['picks'] <=> $a['picks']);
                $topHero = (string) array_key_first($heroes);
                $topPct = round(($heroes[$topHero]['pres'] / $gamesCnt) * 100, 1);
            }

            return [
                'games_count'       => $gamesCnt,
                'top_hero'          => $topHero,
                'top_hero_pres_pct' => $topPct,
            ];
        };

        if (Schema::hasTable('map_pools') && MapPool::count() > 0) {
            $activeMaps = MapPool::active()->orderBy('id', 'asc')->get();
            $mapVariants = $activeMaps->map(function (MapPool $m) use ($resolveMapMeta) {
                $clean = strtolower($m->name);
                $meta = $resolveMapMeta($m->name);
                return array_merge([
                    'name'   => strtoupper($m->name),
                    'desc'   => $m->description ?: 'Varian map aktif rotasi turnamen patch terkini.',
                    'image'  => $this->csvService->getMapImage($m->name),
                    'type'   => $clean,
                    'is_new' => true,
                ], $meta);
            })->values()->all();
        } else {
            $defaults = [
                ['name' => 'REVEALING WISPS', 'desc' => 'Vision wisps mengungkap area river & semak rotasi dari gank.', 'image' => asset('images/maps/revealing_wisps.webp'), 'type' => 'wisps'],
                ['name' => 'HEALING TURTLE',  'desc' => 'Regenerasi HP & shield protektif di area pit Turtle.', 'image' => asset('images/maps/healing_turtle.webp'), 'type' => 'turtle'],
                ['name' => 'GOLDEN TURRET',   'desc' => 'Bonus gold ekstra dan ketahanan pada outer lane turret.', 'image' => asset('images/maps/golden_turret.webp'), 'type' => 'turret'],
                ['name' => 'FLYING CLOUD',    'desc' => 'Zone speed boost koridor Lord pit & river crossing untuk rotasi cepat.', 'image' => asset('images/maps/flying_cloud.webp'), 'type' => 'cloud'],
            ];
            $mapVariants = array_map(function (array $d) use ($resolveMapMeta) {
                return array_merge($d, ['is_new' => true], $resolveMapMeta($d['name']));
            }, $defaults);
        }

        return view('home', compact(
            'totalGames',
            'fastestFormatted',
            'longestFormatted',
            'avgFormatted',
            'bluePct',
            'redPct',
            'blueCount',
            'redCount',
            'lastUpdatedDate',
            'lastUpdatedTime',
            'patchVersion',
            'topHeroes',
            'mapVariants'
        ));
    }
}
