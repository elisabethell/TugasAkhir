<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CsvDataService;
use App\Services\LiquipediaApiService;
use App\Models\Hero;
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

    public function latestReviews(Request $request)
    {
        $afterId = max(0, (int) $request->query('after_id', 0));

        if (!Schema::hasTable('coach_reviews')) {
            return response()->json([
                'status'    => 'success',
                'reviews'   => [],
                'latest_id' => $afterId,
            ]);
        }

        $rows = $afterId > 0
            ? CoachReview::visible()->where('id', '>', $afterId)->orderBy('id', 'asc')->limit(20)->get()
            : CoachReview::visible()->orderBy('id', 'desc')->limit(20)->get()->reverse()->values();

        $reviews = $rows->map(fn (CoachReview $r) => [
            'id'     => (int) $r->id,
            'author' => $r->reviewer_name,
            'role'   => $r->reviewer_role ?: 'Player',
            'quote'  => $r->quote,
            'time'   => $r->created_at ? $r->created_at->diffForHumans(null, true) . ' lalu' : 'Baru saja',
            'isUser' => false,
        ])->values()->all();

        $latestId = $rows->isNotEmpty()
            ? (int) $rows->max('id')
            : $afterId;

        return response()->json([
            'status'    => 'success',
            'reviews'   => $reviews,
            'latest_id' => $latestId,
        ]);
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

        $parseSec = static function (string $mmss): int {
            $parts = explode(':', $mmss);
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                return ((int) $parts[0] * 60) + (int) $parts[1];
            }
            return 0;
        };

        $fastestSec = (int) ($summary['fastestSec'] ?? $parseSec($fastestFormatted));
        $longestSec = (int) ($summary['longestSec'] ?? $parseSec($longestFormatted));
        $avgSec = (int) ($summary['avgSec'] ?? $parseSec($avgFormatted));
        $avgScalePct = ($longestSec > $fastestSec)
            ? round(max(4.0, min(96.0, (($avgSec - $fastestSec) / ($longestSec - $fastestSec)) * 100.0)), 1)
            : 50.0;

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
        $totalHeroCount = 0;
        try {
            if (Schema::hasTable('heroes')) {
                $totalHeroCount = Hero::count();
            }
        } catch (\Throwable $e) {
            $totalHeroCount = 0;
        }
        if ($totalHeroCount === 0) {
            $totalHeroCount = count($this->csvService->getHeroes());
        }

        $formatHeroBar = static fn (array $h): array => [
            'initial'   => $h['initial'] ?? strtoupper(substr((string) ($h['name'] ?? 'H'), 0, 1)),
            'name'      => $h['name'],
            'portrait'  => $h['portrait'],
            'role'      => strtoupper($h['primary_role'] ?: ($h['role'] ?: 'HERO')),
            'picks'     => (int) ($h['picks'] ?? 0),
            'bans'      => (int) ($h['bans'] ?? 0),
            'wins'      => (int) ($h['wins'] ?? 0),
            'ban_num'   => round((float) ($h['ban_rate'] ?? 0), 1),
            'pick_num'  => round((float) ($h['pick_rate'] ?? 0), 1),
            'win_num'   => round((float) ($h['wr'] ?? 0), 1),
            'ban_rate'  => number_format((float) ($h['ban_rate'] ?? 0), 1) . '%',
            'pick_rate' => number_format((float) ($h['pick_rate'] ?? 0), 1) . '%',
            'win_rate'  => number_format((float) ($h['wr'] ?? 0), 1) . '%',
        ];

        $bannedSorted = $topStats;
        usort($bannedSorted, fn (array $a, array $b) =>
            ($b['ban_rate'] <=> $a['ban_rate'])
            ?: ($b['bans'] <=> $a['bans'])
            ?: ($b['contest_rate'] <=> $a['contest_rate'])
        );
        $topBannedHeroes = array_map($formatHeroBar, array_slice($bannedSorted, 0, 10));

        $pickedSorted = $topStats;
        usort($pickedSorted, fn (array $a, array $b) =>
            ($b['pick_rate'] <=> $a['pick_rate'])
            ?: ($b['picks'] <=> $a['picks'])
            ?: ($b['wr'] <=> $a['wr'])
        );
        $topPickedHeroes = array_map($formatHeroBar, array_slice($pickedSorted, 0, 10));

        $wrCandidates = array_values(array_filter($topStats, fn (array $h) => ($h['picks'] ?? 0) >= 10));
        if (count($wrCandidates) < 10) {
            $wrCandidates = array_values(array_filter($topStats, fn (array $h) => ($h['picks'] ?? 0) >= 3));
        }
        if (count($wrCandidates) < 10) {
            $wrCandidates = array_values(array_filter($topStats, fn (array $h) => ($h['picks'] ?? 0) > 0));
        }
        if (empty($wrCandidates)) {
            $wrCandidates = $topStats;
        }
        usort($wrCandidates, fn (array $a, array $b) =>
            ($b['wr'] <=> $a['wr'])
            ?: ($b['picks'] <=> $a['picks'])
            ?: ($b['wins'] <=> $a['wins'])
        );
        $topWinRateHeroes = array_map($formatHeroBar, array_slice($wrCandidates, 0, 10));

        $initialUniqueTopCount = count(array_unique(array_merge(
            array_column($topBannedHeroes, 'name'),
            array_column($topPickedHeroes, 'name')
        )));

        $allThreeUniqueTopCount = count(array_unique(array_merge(
            array_column($topBannedHeroes, 'name'),
            array_column($topPickedHeroes, 'name'),
            array_column($topWinRateHeroes, 'name')
        )));

        $topHeroesRaw = array_slice($topStats, 0, 8);
        $topHeroes = array_map(function($h, $idx) use ($formatHeroBar) {
            $highlight = match($idx) {
                0 => 'ban',
                1 => 'pick',
                2 => 'win',
                default => 'normal',
            };
            return array_merge($formatHeroBar($h), ['highlight' => $highlight]);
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

        $mapColorPalette = [
            'flying cloud'    => ['color' => '#38BDF8', 'dot_class' => 'bg-sky-400'],
            'healing turtle'  => ['color' => '#34D399', 'dot_class' => 'bg-emerald-400'],
            'revealing wisps' => ['color' => '#A78BFA', 'dot_class' => 'bg-violet-400'],
            'golden turret'   => ['color' => '#FBBF24', 'dot_class' => 'bg-amber-400'],
        ];

        if (Schema::hasTable('map_pools') && MapPool::count() > 0) {
            $activeMaps = MapPool::active()->orderBy('id', 'asc')->get();
            $mapVariants = $activeMaps->map(function (MapPool $m) use ($resolveMapMeta, $mapColorPalette) {
                $clean = strtolower(trim($m->name));
                $meta = $resolveMapMeta($m->name);
                $pal = $mapColorPalette[$clean] ?? ['color' => '#F43F5E', 'dot_class' => 'bg-rose-400'];
                return array_merge([
                    'name'      => $m->name,
                    'desc'      => $m->description ?: 'Varian map aktif rotasi turnamen patch terkini.',
                    'image'     => $this->csvService->getMapImage($m->name),
                    'type'      => $clean,
                    'color'     => $pal['color'],
                    'dot_class' => $pal['dot_class'],
                    'is_new'    => true,
                ], $meta);
            })->values()->all();
        } else {
            $defaults = [
                ['name' => 'Flying Cloud',    'desc' => 'Memperkuat rotasi dan kontrol area river serta kontes Lord.', 'image' => asset('images/maps/flying_cloud.webp'),    'type' => 'flying cloud'],
                ['name' => 'Healing Turtle',  'desc' => 'Regenerasi HP & shield protektif di area pit Turtle.',       'image' => asset('images/maps/healing_turtle.webp'),  'type' => 'healing turtle'],
                ['name' => 'Revealing Wisps', 'desc' => 'Vision wisps mengungkap area river & semak rotasi.',         'image' => asset('images/maps/revealing_wisps.webp'), 'type' => 'revealing wisps'],
                ['name' => 'Golden Turret',   'desc' => 'Bonus gold ekstra dan ketahanan pada outer lane turret.',     'image' => asset('images/maps/golden_turret.webp'),   'type' => 'golden turret'],
            ];
            $mapVariants = array_map(function (array $d) use ($resolveMapMeta, $mapColorPalette) {
                $pal = $mapColorPalette[$d['type']] ?? ['color' => '#F43F5E', 'dot_class' => 'bg-rose-400'];
                return array_merge($d, $pal, ['is_new' => true], $resolveMapMeta($d['name']));
            }, $defaults);
        }

        $activeMapTotalGames = array_sum(array_map(fn (array $m) => (int) ($m['games_count'] ?? 0), $mapVariants));
        $mapVariants = array_map(function (array $m) use ($activeMapTotalGames, $totalGames) {
            $cnt = (int) ($m['games_count'] ?? 0);
            $m['pct_bar'] = $activeMapTotalGames > 0 ? round(($cnt / $activeMapTotalGames) * 100, 1) : 25.0;
            $m['pct_total'] = $totalGames > 0 ? round(($cnt / $totalGames) * 100, 1) : 0.0;
            return $m;
        }, $mapVariants);

        return view('home', compact(
            'totalGames',
            'fastestFormatted',
            'longestFormatted',
            'avgFormatted',
            'fastestSec',
            'longestSec',
            'avgSec',
            'avgScalePct',
            'bluePct',
            'redPct',
            'blueCount',
            'redCount',
            'lastUpdatedDate',
            'lastUpdatedTime',
            'patchVersion',
            'totalHeroCount',
            'initialUniqueTopCount',
            'allThreeUniqueTopCount',
            'topBannedHeroes',
            'topPickedHeroes',
            'topWinRateHeroes',
            'topHeroes',
            'mapVariants'
        ));
    }
}
