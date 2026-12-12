<?php

use App\Models\Hero;
use App\Models\MatchDataset;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('matches page is accessible by public without login', function () {
    $response = $this->get('/matches');

    $response->assertStatus(200);
    $response->assertSee('REGULAR SEASON');
    $response->assertSee('PLAYOFFS');
    $response->assertDontSee('ANALITIK HERO PER MAP');
    $response->assertSee('hirara.png');
    $response->assertSee('sora.png');
    $response->assertSee('DATA PERTANDINGAN');
    // Sinkronisasi button should NOT be visible to public
    $response->assertDontSee('Sinkronisasi Data Liquipedia');
});

test('api analyze-draft supports map_type 4 criteria and recommend-map endpoint returns ranked maps', function () {
    $res = $this->postJson('/api/analyze-draft', [
        'my_team' => ['Paquito'],
        'enemy_team' => ['Fanny'],
        'team_name' => 'Alter Ego',
        'map_type' => 'Flying Cloud',
    ]);

    $res->assertStatus(200)
        ->assertJsonPath('map_type', 'Flying Cloud')
        ->assertJsonStructure(['best_fit_maps', 'saw_meta' => ['weights' => ['alpha', 'beta', 'gamma', 'delta']]]);

    $mapRes = $this->getJson('/api/recommend-map?team_name=Alter%20Ego');
    $mapRes->assertStatus(200)
        ->assertJsonPath('status', 'success')
        ->assertJsonStructure(['best_fit_maps']);
});

test('datasets route redirects to matches', function () {
    $response = $this->get('/datasets');
    $response->assertRedirect('/matches');
});

test('admin can see sync liquipedia button on matches page', function () {
    $response = $this->withSession(['admin_logged_in' => true])->get('/matches');

    $response->assertStatus(200);
    $response->assertSee('Sinkronisasi Data Liquipedia');
});

test('admin heroes page requires login', function () {
    $response = $this->get('/admin/heroes');
    $response->assertRedirect('/login');
});

test('admin can access hero ru table and update hero attributes', function () {
    // Pastikan minimal ada 1 hero
    $hero = Hero::first();
    if (!$hero) {
        $hero = Hero::create([
            'hero_id' => 'h999',
            'hero_name' => 'TestHero',
            'class' => 'Mage',
            'laning' => 'Mid Lane',
            'specialty' => 'Burst',
        ]);
    }

    $response = $this->withSession(['admin_logged_in' => true])->get('/admin/heroes');
    $response->assertStatus(200);
    $response->assertSee('MANAJEMEN HERO');
    $response->assertSee($hero->hero_name);

    // Update hero attribute
    $updateResponse = $this->withSession(['admin_logged_in' => true])->post("/admin/heroes/{$hero->id}/update", [
        'class' => 'Fighter / Tank',
        'laning' => 'Exp Lane',
        'specialty' => 'Initiator, Crowd Control',
        'portrait' => $hero->portrait,
    ]);

    $updateResponse->assertRedirect('/admin/heroes');
    $updateResponse->assertSessionHas('success');

    $hero->refresh();
    expect($hero->class)->toBe('Fighter / Tank');
    expect($hero->laning)->toBe('Exp Lane');
});

test('modal header has right margin on stage badge to prevent overlap with close button', function () {
    $response = $this->get('/matches');
    $response->assertStatus(200);
    // Badge stage memiliki margin kanan mr-10 / mr-12 agar tidak tertimpa tombol close X
    $response->assertSee('mr-10 sm:mr-12');
});

test('matches page excludes ghost games with empty picks from games relation', function () {
    $match = MatchDataset::create([
        'match_id' => 'GHOST-CHECK-001',
        'tournament_name' => 'MPL Indonesia Season 18',
        'match_date' => now(),
        'team_1_name' => 'Team Alpha',
        'team_2_name' => 'Team Beta',
        'team_1_score' => 2,
        'team_2_score' => 0,
        'best_of' => 'Bo3',
        'stage_name' => 'Regular Season',
    ]);

    // Game 1: valid
    \App\Models\MatchGame::create([
        'match_id' => 'GHOST-CHECK-001',
        'match_dataset_id' => $match->id,
        'game_number' => 1,
        'winner' => 'Team Alpha',
        'winner_team' => 'Team Alpha',
        'team_1_picks' => ['Fanny', 'Miya'],
        'team_2_picks' => ['Tigreal', 'Nana'],
    ]);

    // Game 2: valid
    \App\Models\MatchGame::create([
        'match_id' => 'GHOST-CHECK-001',
        'match_dataset_id' => $match->id,
        'game_number' => 2,
        'winner' => 'Team Alpha',
        'winner_team' => 'Team Alpha',
        'team_1_picks' => ['Ling', 'Layla'],
        'team_2_picks' => ['Franco', 'Gord'],
    ]);

    // Game 3: ghost game (empty picks / unplayed)
    \App\Models\MatchGame::create([
        'match_id' => 'GHOST-CHECK-001',
        'match_dataset_id' => $match->id,
        'game_number' => 3,
        'team_1_picks' => [],
        'team_2_picks' => [],
    ]);

    $response = $this->get('/matches');
    $response->assertStatus(200);

    // Dapatkan data matches dari view
    $matches = $response->viewData('matches');
    $checkMatch = $matches->firstWhere('match_id', 'GHOST-CHECK-001');

    expect($checkMatch)->not->toBeNull();
    // Hanya 2 game yang lolos relasi (game 3 kosong diabaikan)
    expect($checkMatch->games->count())->toBe(2);
});

test('admin map rotation routes require authentication', function () {
    (new \Database\Seeders\MapPoolSeeder())->run();
    $map = \App\Models\MapPool::firstOrFail();

    $this->get('/admin/maps')->assertRedirect('/login');
    $this->post('/admin/maps', ['name' => 'New Test Map'])->assertRedirect('/login');
    $this->patch("/admin/maps/{$map->id}/toggle")->assertRedirect('/login');
});

test('admin can manage map rotation toggle and store new map', function () {
    (new \Database\Seeders\MapPoolSeeder())->run();
    $flyingCloud = \App\Models\MapPool::where('name', 'Flying Cloud')->firstOrFail();
    expect($flyingCloud->is_active)->toBeTrue();

    $this->withSession(['admin_logged_in' => true])
        ->get('/admin/maps')
        ->assertStatus(200)
        ->assertSee('ROTASI MAP TURNAMEN')
        ->assertSee('Flying Cloud');

    // Toggle nonaktif
    $this->withSession(['admin_logged_in' => true])
        ->patch("/admin/maps/{$flyingCloud->id}/toggle")
        ->assertRedirect('/admin/maps')
        ->assertSessionHas('success');

    $flyingCloud->refresh();
    expect($flyingCloud->is_active)->toBeFalse();

    // Tambah map baru
    $this->withSession(['admin_logged_in' => true])
        ->post('/admin/maps', [
            'name' => 'crimson canyon',
            'description' => 'Efek buff baru patch test',
            'is_active' => 1,
        ])
        ->assertRedirect('/admin/maps')
        ->assertSessionHas('success');

    $created = \App\Models\MapPool::where('name', 'Crimson Canyon')->first();
    expect($created)->not->toBeNull();
    expect($created->is_active)->toBeTrue();
});

test('draft arena, best fit map, and matches map analytics only include active maps while match history keeps all games', function () {
    (new \Database\Seeders\MapPoolSeeder())->run();
    Hero::create(['hero_id' => 'h_mm', 'hero_name' => 'Claude', 'role_1' => 'Marksman', 'laning' => 'gold lane', 'lane_1' => 'Gold Lane']);
    Hero::create(['hero_id' => 'h_fg', 'hero_name' => 'Yu Zhong', 'role_1' => 'Fighter', 'laning' => 'exp lane', 'lane_1' => 'EXP Lane']);

    $match = MatchDataset::create([
        'match_id' => 'ACTIVE-POOL-001',
        'tournament_name' => 'MPL Indonesia Season 18',
        'match_date' => now(),
        'team_1_name' => 'Alter Ego',
        'team_2_name' => 'ONIC',
        'team_1_score' => 2,
        'team_2_score' => 0,
        'best_of' => 'Bo3',
        'stage_name' => 'Regular Season',
    ]);

    \App\Models\MatchGame::create([
        'match_id' => 'ACTIVE-POOL-001',
        'match_dataset_id' => $match->id,
        'game_number' => 1,
        'map_type' => 'Flying Cloud',
        'team_1_picks' => ['Yu Zhong', 'Suyou', 'Zhuxin', 'Claude', 'Tigreal'],
        'team_2_picks' => ['Freya', 'Fanny', 'Lylia', 'Moskov', 'Kalea'],
        'team_1_bans' => ['Masha'],
        'team_2_bans' => ['Atlas'],
        'team_1_status' => 'W',
        'team_2_status' => 'L',
    ]);

    \App\Models\MatchGame::create([
        'match_id' => 'ACTIVE-POOL-001',
        'match_dataset_id' => $match->id,
        'game_number' => 2,
        'map_type' => 'Standard Map',
        'team_1_picks' => ['Yu Zhong', 'Suyou', 'Zhuxin', 'Claude', 'Tigreal'],
        'team_2_picks' => ['Freya', 'Fanny', 'Lylia', 'Moskov', 'Kalea'],
        'team_1_bans' => ['Hirara'],
        'team_2_bans' => ['Gloo'],
        'team_1_status' => 'W',
        'team_2_status' => 'L',
    ]);

    // 1. Draft Arena & /api/recommend-map hanya menampilkan 4 map aktif
    $draftView = $this->get('/rekomendasi-draft');
    $draftView->assertStatus(200);
    $availableMaps = array_column($draftView->viewData('availableMaps'), 'name');
    expect($availableMaps)->toHaveCount(4);
    expect($availableMaps)->toContain('Flying Cloud', 'Healing Turtle', 'Revealing Wisps', 'Golden Turret');
    expect($availableMaps)->not->toContain('Standard Map', 'Broken Walls');

    $recMap = $this->getJson('/api/recommend-map?team_name=Alter%20Ego')->assertStatus(200);
    $bestFitMapNames = array_column($recMap->json('best_fit_maps'), 'map_type');
    expect($bestFitMapNames)->toHaveCount(4);
    expect($bestFitMapNames)->not->toContain('Standard Map');

    // 2. Halaman Statistik Hero: Analitik Map hanya memuat map aktif (tanpa distribusi role lane), sementara /matches tetap fokus pada arsip seri
    $statsResp = $this->get('/statistics?tab=maps')->assertStatus(200);
    $statsResp->assertSee('STATISTIK HERO PER MAP');
    $mapAnalytics = $statsResp->viewData('mapAnalytics');
    $analyticsNames = array_column($mapAnalytics, 'name');
    expect($analyticsNames)->toContain('Flying Cloud');
    expect($analyticsNames)->not->toContain('Standard Map');
    expect($mapAnalytics[0])->not->toHaveKeys(['gold_lane_roles', 'exp_lane_roles']);

    $matchesRedirect = $this->get('/matches?stage=maps');
    $matchesRedirect->assertRedirect(route('hero.statistics', ['tab' => 'maps']));

    $matchesResp = $this->get('/matches')->assertStatus(200);
    $seriesMatch = $matchesResp->viewData('matches')->firstWhere('match_id', 'ACTIVE-POOL-001');
    expect($seriesMatch->games)->toHaveCount(2);
    expect($seriesMatch->games->pluck('map_type')->all())->toContain('Flying Cloud', 'Standard Map');

    // 3. draft:evaluate tetap mengevaluasi game historis meskipun map-nya nonaktif
    $this->artisan('draft:evaluate')->assertExitCode(0);
});

