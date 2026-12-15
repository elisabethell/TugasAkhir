<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CsvDataService;
use App\Models\Hero;
use App\Models\MapPool;
use App\Models\MatchDataset;
use App\Models\MatchGame;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    protected CsvDataService $csvService;

    public function __construct(CsvDataService $csvService)
    {
        $this->csvService = $csvService;
    }

    /**
     * Dashboard Utama Admin Console (Protected - Hanya untuk Admin)
     */
    public function dashboard(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Akses terbatas. Anda harus login sebagai Admin untuk mengakses Dashboard Utama.');
        }

        $summary = $this->csvService->getTournamentSummary();
        $matches = $this->csvService->getMatches();
        $heroes = $this->csvService->getHeroes();

        $seriesMatches = collect();
        if (Schema::hasTable('match_datasets') && Schema::hasTable('match_games')) {
            try {
                // Pastikan pembeda babak Grand Final vs Lower Bracket Final tersimpan akurat
                MatchDataset::where('match_id', 'like', '%R03-M002%')->update(['stage_name' => 'Lower Bracket Final']);
                MatchDataset::where('match_id', 'like', '%R04-M001%')->update(['stage_name' => 'Grand Final Playoffs']);

                // Ambil data murni relasional dari database lokal (memfilter game kosong)
                $seriesMatches = MatchDataset::with(['games' => function($q) {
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

                $seriesMatches->each(function ($match) {
                    if ($match->games) {
                        $match->games->each(function ($game) use ($match) {
                            $game->setAttribute('vod_url', $game->resolveVodUrl($match));
                        });
                    }
                });
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('AdminController DB error: ' . $e->getMessage());
            }
        }

        $totalGames = $seriesMatches->isNotEmpty()
            ? $seriesMatches->sum(fn($m) => $m->games ? $m->games->count() : 0)
            : ($summary['totalGames'] ?? $matches->count());

        $totalSeries = $seriesMatches->count();
        $playoffSeries = $seriesMatches->filter(function ($m) {
            $stage = strtolower((string) ($m->formatted_stage_name ?? $m->stage_name ?? ''));
            return str_contains($stage, 'playoff') || str_contains($stage, 'final') || str_contains($stage, 'bracket');
        });
        $playoffsSeriesCount = $playoffSeries->count();
        $regularSeriesCount = max(0, $totalSeries - $playoffsSeriesCount);
        $playoffsGamesCount = $playoffSeries->sum(fn ($m) => $m->games ? $m->games->count() : 0);
        $regularGamesCount = max(0, $totalGames - $playoffsGamesCount);

        $lastDatasetSyncLabel = 'Belum ada sinkronisasi';
        if (Schema::hasTable('match_datasets')) {
            try {
                $latestSyncRaw = MatchDataset::max('updated_at');
                if ($latestSyncRaw) {
                    $lastDatasetSyncLabel = Carbon::parse($latestSyncRaw)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
                }
            } catch (\Throwable $e) {
            }
        }

        $activeMaps = collect();
        $activeMapsCount = 0;
        $totalMapsCount = 0;
        if (Schema::hasTable('map_pools')) {
            try {
                $allMaps = MapPool::orderBy('id')->get();
                $totalMapsCount = $allMaps->count();
                $activeMaps = $allMaps->where('is_active', true)->values();
                $activeMapsCount = $activeMaps->count();
            } catch (\Throwable $e) {
            }
        }

        $fastestDuration = $summary['fastestFormatted'] ?: '00:00';
        $longestDuration = $summary['longestFormatted'] ?: '00:00';
        $totalHeroes = $heroes->count();
        $heroPortraitsMap = $this->csvService->getCsvPortraitMap();

        return view('admin_dashboard', compact(
            'matches',
            'seriesMatches',
            'summary',
            'totalGames',
            'totalSeries',
            'regularSeriesCount',
            'playoffsSeriesCount',
            'regularGamesCount',
            'playoffsGamesCount',
            'lastDatasetSyncLabel',
            'activeMaps',
            'activeMapsCount',
            'totalMapsCount',
            'fastestDuration',
            'longestDuration',
            'totalHeroes',
            'heroes',
            'heroPortraitsMap'
        ));
    }

    /**
     * Tabel RU (Read & Update) Atribut Hero
     * Menampilkan daftar hero resmi untuk penyesuaian atribut bila terjadi perubahan patch meta.
     */
    public function heroes(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Akses terbatas. Anda harus login sebagai Admin.');
        }

        if (Schema::hasTable('heroes') && Hero::count() === 0) {
            try {
                (new \Database\Seeders\HeroSeeder())->run();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal auto-seed HeroSeeder: ' . $e->getMessage());
            }
        }

        $heroes = Hero::orderBy('hero_name', 'asc')->get();
        $heroPortraitsMap = $this->csvService->getCsvPortraitMap();

        return view('admin_heroes', compact('heroes', 'heroPortraitsMap'));
    }

    /**
     * Update Atribut Hero (Role, Lane, Specialty, Portrait)
     */
    public function updateHero(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Sesi login admin tidak sah.');
        }

        $hero = Hero::findOrFail($id);

        $validated = $request->validate([
            'class'     => 'required|string|max:100',
            'laning'    => 'required|string|max:150',
            'specialty' => 'nullable|string|max:200',
            'portrait'  => ['nullable', 'string', 'max:500', 'regex:/^(\/images\/|https?:\/\/)[^\s<>"\']+$/i'],
        ]);

        $hero->update([
            'class'     => strip_tags(trim($validated['class'])),
            'laning'    => strip_tags(trim($validated['laning'])),
            'specialty' => isset($validated['specialty']) ? strip_tags(trim($validated['specialty'])) : $hero->specialty,
            'portrait'  => isset($validated['portrait']) && trim($validated['portrait']) !== '' ? trim($validated['portrait']) : $hero->portrait,
        ]);

        \App\Services\CsvDataService::clearCache();
        \App\Services\TeamDraftDnaService::clearCache();

        return redirect()->route('admin.heroes')->with('success', "Atribut hero {$hero->hero_name} berhasil diperbarui.");
    }

    /**
     * Manajemen Rotasi Map (Active Map Pool) Admin
     */
    public function maps(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Akses terbatas. Anda harus login sebagai Admin.');
        }

        if (Schema::hasTable('map_pools') && MapPool::count() === 0) {
            try {
                (new \Database\Seeders\MapPoolSeeder())->run();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal auto-seed MapPoolSeeder: ' . $e->getMessage());
            }
        }

        $maps = Schema::hasTable('map_pools')
            ? MapPool::orderByDesc('is_active')->orderBy('id', 'asc')->get()
            : collect();

        $mapGameCounts = [];
        $totalHistoricalGames = 0;

        if (Schema::hasTable('match_games')) {
            $rows = MatchGame::whereNotNull('team_1_picks')
                ->where('team_1_picks', '!=', '[]')
                ->where('team_1_picks', '!=', '')
                ->whereNotNull('team_2_picks')
                ->where('team_2_picks', '!=', '[]')
                ->where('team_2_picks', '!=', '')
                ->pluck('map_type');

            foreach ($rows as $raw) {
                $totalHistoricalGames++;
                $trimmed = trim((string) $raw);
                $label = ($trimmed === '' || str_starts_with($trimmed, '{'))
                    ? 'Standard Map'
                    : ucwords(strtolower($trimmed));
                $k = preg_replace('/[^a-z0-9]/', '', strtolower($label)) ?? '';
                if ($k !== '') {
                    $mapGameCounts[$k] = ($mapGameCounts[$k] ?? 0) + 1;
                }
            }
        }

        return view('admin_maps', compact('maps', 'mapGameCounts', 'totalHistoricalGames'));
    }

    /**
     * Toggle status aktif/nonaktif map di map_pools (1-klik)
     */
    public function toggleMap(Request $request, MapPool $mapPool)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Sesi login admin tidak sah.');
        }

        $mapPool->is_active = !$mapPool->is_active;
        $mapPool->save();

        \App\Services\CsvDataService::clearCache();
        \App\Services\TeamDraftDnaService::clearCache();

        $statusLabel = $mapPool->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.maps')->with('success', "Map {$mapPool->name} berhasil {$statusLabel}.");
    }

    /**
     * Tambah nama map baru ke daftar rotasi map_pools
     */
    public function storeMap(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Sesi login admin tidak sah.');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $cleanName = ucwords(strtolower(trim(strip_tags((string) $validated['name']))));
        if ($cleanName === '') {
            return redirect()->route('admin.maps')->with('error', 'Nama map tidak boleh kosong.');
        }

        $exists = MapPool::whereRaw('LOWER(name) = ?', [strtolower($cleanName)])->exists();
        if ($exists) {
            return redirect()->route('admin.maps')->with('error', "Map {$cleanName} sudah terdaftar di rotasi map.");
        }

        $cleanDesc = isset($validated['description']) && trim((string) $validated['description']) !== ''
            ? strip_tags(trim((string) $validated['description']))
            : null;

        MapPool::create([
            'name'        => $cleanName,
            'is_active'   => $request->boolean('is_active', true),
            'description' => $cleanDesc,
        ]);

        \App\Services\CsvDataService::clearCache();
        \App\Services\TeamDraftDnaService::clearCache();

        return redirect()->route('admin.maps')->with('success', "Map {$cleanName} berhasil ditambahkan ke rotasi map.");
    }
}
