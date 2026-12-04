<?php

use App\Models\Hero;
use App\Models\MatchDataset;
use App\Models\MatchGame;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public routes handle malformed array query parameters safely without 500 or warnings', function () {
    $this->get('/matches?stage[]=evil')->assertStatus(200);
    $this->get('/statistics?stage[]=evil')->assertStatus(200);
    $this->get('/api/team-dna?team_name[]=evil')->assertStatus(200)->assertJson(['status' => 'success']);
    $this->get('/api/similar-matches?picks[0][x]=evil&team[]=evil&limit[]=999')->assertStatus(200)->assertJson(['status' => 'success']);
});

test('analyze draft api handles nested malformed arrays and non-string map cleanly', function () {
    $response = $this->postJson('/api/analyze-draft', [
        'my_team' => [['nested' => 'evil'], 'Layla'],
        'enemy_team' => [['bad' => 1]],
        'banned' => [['bad' => 2]],
        'my_lanes' => [['nested' => 'EXP']],
        'enemy_lanes' => ['bad' => ['nested']],
        'map' => ['not_a_string'],
        'team_name' => ['also_array'],
    ]);

    $response->assertStatus(200)->assertJsonStructure([
        'recommendations',
        'saw_recommendations',
        'needed_lanes',
        'filled_lanes',
    ]);
});

test('login rejects array payloads safely without TypeError', function () {
    $response = $this->post('/login', [
        'login_id' => ['admin'],
        'password' => ['secret'],
        'pin' => ['1234'],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('similar matches escapes SQL LIKE wildcards in team filter', function () {
    $dataset = MatchDataset::create([
        'match_id' => 'M-WILDCARD-01',
        'stage_name' => 'Regular Season',
        'team_1_name' => 'RRQ Hoshi',
        'team_2_name' => 'EVOS Glory',
        'team_1_score' => 2,
        'team_2_score' => 0,
    ]);

    MatchGame::create([
        'match_dataset_id' => $dataset->id,
        'match_id' => 'M-WILDCARD-01',
        'game_number' => 1,
        'team_1_picks' => ['Fanny', 'Yve', 'Lapu-Lapu', 'Harith', 'Tigreal'],
        'team_2_picks' => ['Nolan', 'Valentina', 'Terizla', 'Claude', 'Mathilda'],
        'team_1_bans' => ['Hayabusa', 'Zhuxin', 'Arlott', 'Chip', 'Hylos'],
        'team_2_bans' => ['Suyou', 'Aurora', 'Phoveus', 'Moskov', 'Edith'],
        'team_1_status' => 'W',
        'team_2_status' => 'L',
    ]);

    $wildcardResponse = $this->get('/api/similar-matches?team=%25&picks[]=Fanny');
    $wildcardResponse->assertStatus(200);
    expect($wildcardResponse->json('similar_matches'))->toBe([]);
});

test('unauthenticated users cannot call admin mutation endpoints', function () {
    $this->post('/admin/datasets/seed-mockup')->assertRedirect('/login');
    $this->post('/admin/datasets/sync', ['pagename' => 'MPL/Indonesia/Season_18'])->assertRedirect('/login');
    $this->post('/admin/heroes/1/update', ['class' => 'Mage', 'laning' => 'Mid Lane'])->assertRedirect('/login');
});

test('admin session is invalidated on IP change or 30 minute inactivity timeout', function () {
    $this->withSession([
        'admin_logged_in' => true,
        'admin_ip' => '10.0.0.99',
        'admin_last_activity' => now()->timestamp,
    ])->get('/admin/dashboard')->assertRedirect('/login');

    $this->withSession([
        'admin_logged_in' => true,
        'admin_ip' => '127.0.0.1',
        'admin_last_activity' => now()->subMinutes(31)->timestamp,
    ])->get('/admin/dashboard')->assertRedirect('/login');
});

test('admin updateHero rejects javascript scheme portraits and strips HTML tags', function () {
    $hero = Hero::create([
        'hero_id' => 'h_sec_1',
        'hero_name' => 'AuditHero',
        'class' => 'Mage',
        'laning' => 'Mid Lane',
        'role_1' => 'Mage',
        'lane_1' => 'Mid Lane',
        'damage_type' => 'Magic',
        'portrait' => 'https://example.com/audit.png',
    ]);

    $badPortraitResp = $this->withSession([
        'admin_logged_in' => true,
        'admin_ip' => '127.0.0.1',
        'admin_last_activity' => now()->timestamp,
    ])->post("/admin/heroes/{$hero->id}/update", [
        'class' => 'Mage',
        'laning' => 'Mid Lane',
        'portrait' => 'javascript:alert(1)',
    ]);

    $badPortraitResp->assertSessionHasErrors('portrait');

    $cleanResp = $this->withSession([
        'admin_logged_in' => true,
        'admin_ip' => '127.0.0.1',
        'admin_last_activity' => now()->timestamp,
    ])->post("/admin/heroes/{$hero->id}/update", [
        'class' => '<script>x</script>Mage',
        'laning' => '<b>Mid Lane</b>',
        'specialty' => '<img>Burst',
        'portrait' => '/images/heroes/audit.png',
    ]);

    $cleanResp->assertRedirect();
    $hero->refresh();
    expect($hero->class)->toBe('xMage')
        ->and($hero->laning)->toBe('Mid Lane')
        ->and($hero->specialty)->toBe('Burst')
        ->and($hero->portrait)->toBe('/images/heroes/audit.png');
});

test('admin syncLiquipedia validates pagename format against injection', function () {
    $resp = $this->withSession([
        'admin_logged_in' => true,
        'admin_ip' => '127.0.0.1',
        'admin_last_activity' => now()->timestamp,
    ])->post('/admin/datasets/sync', [
        'pagename' => 'MPL/ID]] OR [[1=1',
        'limit' => 50,
    ]);

    $resp->assertSessionHasErrors('pagename');
});

test('admin request access endpoint is rate limited after 5 attempts', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post('/admin/request-access', [
            'requester_name' => "User {$i}\r\nInjected: header",
            'reason' => 'Audit test',
        ])->assertRedirect();
    }

    $this->post('/admin/request-access', [
        'requester_name' => 'Blocked User',
        'reason' => '6th attempt',
    ])->assertStatus(429);
});

test('views escape dynamic innerHTML interpolation and do not use raw blade output', function () {
    $draftView = file_get_contents(resource_path('views/draft_recommendation.blade.php'));
    $datasetView = file_get_contents(resource_path('views/dataset_list.blade.php'));
    $adminView = file_get_contents(resource_path('views/admin_dashboard.blade.php'));

    expect($draftView)->toContain('function escHtml(')->toContain('function safeImgSrc(')
        ->and($datasetView)->toContain('function escHtml(')->toContain('function safeModalImgSrc(')
        ->and($adminView)->toContain('function escHtml(')->toContain('function safeModalImgSrc(');

    foreach (glob(resource_path('views/{,*/}*.blade.php'), GLOB_BRACE) as $bladeFile) {
        expect(file_get_contents($bladeFile))->not->toContain('{!!');
    }
});
