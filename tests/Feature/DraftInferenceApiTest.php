<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\MatchDataset;
use App\Models\MatchGame;
use App\Services\TeamDraftDnaService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DraftInferenceApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Services\CsvDataService::clearCache();
        \App\Services\HeroArchetypeService::clearCache();
        TeamDraftDnaService::clearCache();

        // Buat data sampel match MPL ID S18 untuk pengujian Draft DNA
        $match = MatchDataset::create([
            'match_id'     => 'm_ae_rrq',
            'team_1_name'  => 'Alter Ego',
            'team_2_name'  => 'RRQ',
            'team_1_score' => 2,
            'team_2_score' => 1,
            'stage'        => 'Regular Season',
            'match_date'   => now(),
        ]);

        $match->games()->createMany([
            [
                'match_id'      => $match->match_id,
                'game_number'   => 1,
                'team_1_picks'  => ['Paquito', 'Zhuxin', 'Belerick', 'Claude', 'Nolan'],
                'team_2_picks'  => ['Hirara', 'Aulus', 'Atlas', 'Freya', 'Gloo'],
                'team_1_bans'   => ['Fanny', 'Ling'],
                'team_2_bans'   => ['Hayabusa', 'Valentina'],
                'team_1_status' => 'W',
                'team_2_status' => 'L',
            ],
            [
                'match_id'      => $match->match_id,
                'game_number'   => 2,
                'team_1_picks'  => ['Paquito', 'Zhuxin', 'Belerick', 'Claude', 'Nolan'],
                'team_2_picks'  => ['Hirara', 'Aulus', 'Atlas', 'Freya', 'Gloo'],
                'team_1_bans'   => ['Fanny', 'Ling'],
                'team_2_bans'   => ['Hayabusa', 'Valentina'],
                'team_1_status' => 'W',
                'team_2_status' => 'L',
            ],
            [
                'match_id'      => $match->match_id,
                'game_number'   => 3,
                'team_1_picks'  => ['Paquito', 'Zhuxin', 'Belerick', 'Claude', 'Nolan'],
                'team_2_picks'  => ['Hirara', 'Aulus', 'Atlas', 'Freya', 'Gloo'],
                'team_1_bans'   => ['Fanny', 'Ling'],
                'team_2_bans'   => ['Hayabusa', 'Valentina'],
                'team_1_status' => 'L',
                'team_2_status' => 'W',
            ],
        ]);

        $match2 = MatchDataset::create([
            'match_id'     => 'm_onic_rrq',
            'team_1_name'  => 'ONIC',
            'team_2_name'  => 'RRQ',
            'team_1_score' => 2,
            'team_2_score' => 0,
            'stage'        => 'Playoffs',
            'match_date'   => now(),
        ]);
        $match2->games()->create([
            'match_id'      => $match2->match_id,
            'game_number'   => 1,
            'team_1_picks'  => ['Ling', 'Angela', 'Fredrinn', 'Claude', 'Pharsa'],
            'team_2_picks'  => ['Hirara', 'Paquito', 'Atlas', 'Zhuxin', 'Aulus'],
            'team_1_bans'   => ['Fanny', 'Gloo'],
            'team_2_bans'   => ['Hayabusa', 'Valentina'],
            'team_1_status' => 'W',
            'team_2_status' => 'L',
        ]);
    }
    /**
     * Test endpoint web page /rekomendasi-draft status 200
     */
    public function test_rekomendasi_draft_page_renders_successfully(): void
    {
        $response = $this->get('/rekomendasi-draft');
        $response->assertStatus(200);
        $response->assertSee('Rekomendasi Draft');
        $response->assertDontSee('Engine RBR: Aktif');
        $response->assertSee('Pilih DNA Tim');
        $response->assertSee('stepSelectDnaView');
        $response->assertSee('stepDraftArenaView');
        $response->assertSee('carouselStage');
        $response->assertSee('draftDarkBackdrop');
        $response->assertSee('allySlotsContainer');
        $response->assertSee('enemySlotsContainer');
        $response->assertSee('recommendedPicksList');
        $response->assertSee('Match Mirip');
        $response->assertSee('Rumus');
        $response->assertSee('inferenceTraceModal');
        $response->assertSee('recLoadingBar');
        $response->assertSee('MPL ID S18');
        $response->assertSee('Game');
        $response->assertSee('Rumus Utama Hybrid SAW');
        $response->assertDontSee('powerSpikeComparisonSummary');
        $response->assertDontSee('allyCompositionAlerts');
        $response->assertDontSee('enemyCompositionAlerts');
        $response->assertDontSee('Skenario Demo');
        $response->assertDontSee('allyIdentityBadge');
        $response->assertDontSee('enemyIdentityBadge');
        $response->assertDontSee('allyWinConditionText');
        $response->assertDontSee('enemyCounterAdviceText');
        $response->assertSee('Alter Ego');
        $response->assertDontSeeText('undefined');
        $response->assertDontSee('OP-01 PICKS');
        $response->assertDontSee('OP-02 BANS');
        $response->assertDontSee('Early: 0');
        $response->assertDontSee('Mid: 0');
        $response->assertDontSee('Late: 0');
    }

    /**
     * Test endpoint API POST /api/analyze-draft returns required contract
     */
    public function test_analyze_draft_api_returns_structured_inference_contract(): void
    {
        $payload = [
            'my_team'     => ['Tigreal', 'Harith'],
            'enemy_team'  => ['Ling', 'Fredrinn'],
            'banned'      => ['Fanny', 'Gloo'],
            'my_lanes'    => ['ROAM', 'MID'],
            'enemy_lanes' => ['JGL', 'EXP'],
        ];

        $response = $this->postJson('/api/analyze-draft', $payload);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'working_memory' => [
                'ally_heroes',
                'enemy_heroes',
                'banned_heroes',
                'ally_damage',
                'enemy_damage',
                'ally_power_spikes',
            ],
            'rule_evaluations',
            'composition_alerts' => [
                'ally',
                'enemy',
            ],
            'power_spikes' => [
                'ally',
                'enemy',
                'comparison',
            ],
            'recommendations' => [
                '*' => [
                    'hero_id',
                    'nama',
                    'role',
                    'lane_flex',
                    'total_score',
                    'confidence',
                    'sample_size',
                    'low_data',
                    'breakdown' => [
                        'data' => ['score', 'win_rate', 'n', 'synergy', 'counter'],
                        'rule' => ['score', 'fired', 'not_fired'],
                    ],
                    'alasan_ringkas',
                ]
            ]
        ]);

        $data = $response->json();
        $this->assertNotEmpty($data['recommendations']);
        $first = $data['recommendations'][0];

        // Ensure picked and banned heroes are excluded
        $recNames = array_column($data['recommendations'], 'nama');
        $this->assertNotContains('Tigreal', $recNames);
        $this->assertNotContains('Harith', $recNames);
        $this->assertNotContains('Ling', $recNames);
        $this->assertNotContains('Fredrinn', $recNames);
        $this->assertNotContains('Fanny', $recNames);
        $this->assertNotContains('Gloo', $recNames);

        // Ensure confidence has % format
        $this->assertMatchesRegularExpression('/^[0-9]+(\.[0-9]+)?%$/', $first['confidence']);
    }

    /**
     * Test endpoint API GET /api/teams/{team}/dna mengembalikan profil Draft DNA tim lengkap
     */
    public function test_get_team_draft_dna_endpoint_returns_expected_structure_and_stats(): void
    {
        // 1. Uji akses spesifik tim Alter Ego (termasuk alias case-insensitive 'ae')
        $response = $this->getJson('/api/teams/Alter%20Ego/dna');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'data' => [
                'team_name',
                'team_logo',
                'total_games',
                'wins',
                'losses',
                'win_rate',
                'top_heroes' => [
                    '*' => ['hero', 'picks', 'wins', 'losses', 'win_rate', 'pick_rate', 'portrait', 'role']
                ],
                'top_bans' => [
                    '*' => ['hero', 'bans', 'ban_rate', 'portrait']
                ],
                'playstyle_tag',
                'playstyle_frequency',
                'playstyle_description',
                'composition_breakdown',
            ]
        ]);

        $data = $response->json('data');
        $this->assertEquals('Alter Ego', $data['team_name']);
        $this->assertGreaterThan(0, $data['total_games']);
        $this->assertNotEmpty($data['top_heroes']);
        $this->assertLessThanOrEqual(8, count($data['top_heroes']));
        $this->assertNotEmpty($data['top_bans']);
        $this->assertLessThanOrEqual(5, count($data['top_bans']));
        $this->assertNotEmpty($data['playstyle_tag']);

        // 2. Uji menggunakan alias huruf kecil 'ae'
        $responseAlias = $this->getJson('/api/teams/ae/dna');
        $responseAlias->assertStatus(200);
        $this->assertEquals('Alter Ego', $responseAlias->json('data.team_name'));

        // 3. Uji tim yang tidak ada
        $responseNotFound = $this->getJson('/api/teams/TimKhayalan/dna');
        $responseNotFound->assertStatus(404);
        $responseNotFound->assertJson(['status' => 'error']);
    }

    /**
     * Test endpoint API GET /api/team-dna mengembalikan daftar ringkasan seluruh tim MPL ID S18
     */
    public function test_get_all_teams_dna_list_endpoint(): void
    {
        $response = $this->getJson('/api/team-dna');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'teams' => [
                '*' => ['team_name', 'team_logo', 'total_games', 'win_rate', 'playstyle_tag', 'top_hero_names']
            ]
        ]);

        $teams = $response->json('teams');
        $this->assertNotEmpty($teams);
        $teamNames = array_column($teams, 'team_name');
        $this->assertContains('Alter Ego', $teamNames);
        $this->assertContains('RRQ', $teamNames);
        $this->assertContains('ONIC', $teamNames);
    }

    /**
     * Test POST /api/analyze-draft dengan parameter team_name:
     * - Mengembalikan objek 'team_dna' di root response dan tiap rekomendasi
     * - Menghitung smoothed WR & synergy/counter tim
     * - Fallback MPL overall jika musuh unfaced (n=0) dengan prioritas hero pool
     */
    public function test_analyze_draft_with_team_name_incorporates_team_draft_dna_and_fallback(): void
    {
        $payload = [
            'team_name'   => 'Alter Ego',
            'my_team'     => ['Paquito'],
            'enemy_team'  => ['Layla'], // Layla tidak pernah dihadapi di MPL S18 (n = 0)
            'banned'      => ['Fanny'],
            'my_lanes'    => ['EXP'],
            'enemy_lanes' => ['GOLD'],
        ];

        $response = $this->postJson('/api/analyze-draft', $payload);
        $response->assertStatus(200);

        $json = $response->json();
        $this->assertNotNull($json['team_dna'], 'Response harus memuat profil team_dna');
        $this->assertEquals('Alter Ego', $json['team_dna']['team_name']);
        $this->assertNotEmpty($json['team_dna']['top_heroes']);
        $this->assertNotEmpty($json['team_dna']['playstyle_tag']);

        // Pastikan rekomendasi memiliki metadata team_dna
        $recs = $json['recommendations'];
        $this->assertNotEmpty($recs);
        $this->assertArrayHasKey('team_dna', $recs[0]);

        // Cari hero yang masuk dalam top_heroes Alter Ego (misal Zhuxin, Hirara, atau Paquito)
        $topPoolHero = null;
        foreach ($recs as $r) {
            if (!empty($r['team_dna']['in_hero_pool'])) {
                $topPoolHero = $r;
                break;
            }
        }
        $this->assertNotNull($topPoolHero, 'Harus ada hero rekomendasi yang masuk dalam Hero Pool Alter Ego');
        $this->assertTrue($topPoolHero['team_dna']['in_hero_pool']);

        // Verifikasi mekanisme fallback: periksa apakah ada counter yang menggunakan fallback dengan priority
        $hasHeroPoolFallback = false;
        foreach ($recs as $r) {
            foreach ($r['breakdown']['data']['counter'] as $ctr) {
                if (($ctr['source'] ?? '') === 'hero_pool_comfort_fallback' || ($ctr['source'] ?? '') === 'overall_meta_fallback_hero_pool') {
                    $hasHeroPoolFallback = true;
                    break 2;
                }
            }
        }
        $this->assertTrue($hasHeroPoolFallback, 'Mekanisme fallback harus memprioritaskan hero pool saat menghadapi unfaced enemy');
    }

    /**
     * Test aturan Rule-Based Reasoning (RBR) tetap berjalan normal saat team_name diisi
     * serta memastikan RBR-COMP-01 sudah dihapus dan RBR-COMP-02 / RBR-CTR-02 / RBR-DMG-01 bekerja.
     */
    public function test_rbr_rules_continue_to_fire_normally_when_team_name_is_specified(): void
    {
        $payload = [
            'team_name'   => 'Alter Ego',
            'my_team'     => ['Bruno', 'Layla', 'Miya'], // 3 hero tanpa frontliner (dan 100% physical)
            'enemy_team'  => ['Tigreal'],
            'banned'      => [],
        ];

        $response = $this->postJson('/api/analyze-draft', $payload);
        $response->assertStatus(200);

        $json = $response->json();

        // 1. RBR-COMP-01 sudah dihapus, sementara RBR-COMP-02 (Frontline Wajib) & RBR-CTR-02 harus aktif
        $this->assertArrayNotHasKey(
            'RBR-COMP-01',
            $json['rule_evaluations'],
            'RBR-COMP-01 harus sudah dihapus dari evaluasi rule'
        );
        $this->assertTrue(
            $json['rule_evaluations']['RBR-COMP-02']['fired'],
            'RBR-COMP-02 harus tetap fired meskipun ada parameter team_name'
        );
        $this->assertTrue(
            $json['rule_evaluations']['RBR-CTR-02']['fired'],
            'RBR-CTR-02 harus aktif terhadap inisiator Tigreal'
        );

        // 2. Rekomendasi tetap tersedia dan memiliki rasional RBR / hybrid
        $this->assertNotEmpty($json['recommendations']);
        $topRec = $json['recommendations'][0];
        $this->assertArrayHasKey('alasan_ringkas', $topRec);
        $this->assertNotEmpty($topRec['alasan_ringkas']);
    }

    /**
     * Test DraftRecommendationService dapat digunakan langsung dan mewarisi fungsionalitas DraftInferenceService
     */
    public function test_draft_recommendation_service_inherits_and_exposes_dna_methods(): void
    {
        $service = app(\App\Services\DraftRecommendationService::class);
        $dna = $service->getTeamDraftDna('Alter Ego');

        $this->assertNotNull($dna);
        $this->assertEquals('Alter Ego', $dna['team_name']);
        $this->assertGreaterThan(0, $dna['total_games']);
        $this->assertNotEmpty($dna['top_heroes']);
        $this->assertNotEmpty($dna['top_bans']);

        $allDna = $service->getAllTeamsDna();
        $this->assertNotEmpty($allDna);

        $similar = $service->getSimilarMatches(['Paquito'], 'Alter Ego', 2);
        $this->assertIsArray($similar);
    }

    /**
     * Test endpoint API POST /api/analyze-draft mengembalikan draft_strategy dan similar_matches
     */
    public function test_analyze_draft_api_returns_draft_strategy_and_similar_matches(): void
    {
        $payload = [
            'my_team'   => ['Paquito', 'Yu Zhong'],
            'team_name' => 'Alter Ego',
        ];

        $response = $this->postJson('/api/analyze-draft', $payload);
        $response->assertStatus(200);

        $response->assertJsonStructure([
            'draft_strategy' => [
                'draft_identity',
                'power_spike',
                'playstyle',
                'winning_condition',
            ],
            'similar_matches',
            'team_dna',
        ]);

        $data = $response->json();
        $this->assertEquals('Double Fighter / Bruiser', $data['draft_strategy']['draft_identity']);
        $this->assertEquals('Early-to-Mid (0–12m)', $data['draft_strategy']['power_spike']);
        $this->assertEquals('Pick-off / Ganking', $data['draft_strategy']['playstyle']);
        $this->assertIsArray($data['similar_matches']);
    }

    /**
     * Test endpoint API GET /api/teams/{team}/similar-matches dan /api/similar-matches
     */
    public function test_get_similar_matches_api_endpoints(): void
    {
        $responseParam = $this->getJson('/api/teams/Alter Ego/similar-matches?picks[]=Paquito&picks[]=Zhuxin');
        $responseParam->assertStatus(200);
        $responseParam->assertJsonStructure([
            'status',
            'team_name',
            'similar_matches',
        ]);
        $this->assertEquals('Alter Ego', $responseParam->json('team_name'));

        $responseQuery = $this->getJson('/api/similar-matches?team=Alter Ego');
        $responseQuery->assertStatus(200);
        $this->assertEquals('Alter Ego', $responseQuery->json('team_name'));
    }

    /**
     * Test TC-08: Deteksi playstyle_tag menggunakan Relative Deviation vs rata-rata liga MPL ID S18
     */
    public function test_tc08_relative_deviation_playstyle_detection_differentiates_teams(): void
    {
        $dnaService = app(\App\Services\TeamDraftDnaService::class);
        \App\Services\TeamDraftDnaService::clearCache();

        $allTeams = $dnaService->getAllTeamsDna();
        $this->assertCount(9, $allTeams);

        $tags = array_column($allTeams, 'playstyle_tag');
        $uniqueTags = array_unique($tags);

        // Memastikan tidak seragam hanya 1 playstyle (tidak semuanya Assassin Snowball)
        $this->assertGreaterThan(1, count($uniqueTags), 'Playstyle tags must differentiate teams across the league.');

        $teamsMap = collect($allTeams)->keyBy('team_name');
        $this->assertTrue($teamsMap->has('RRQ'));
        $this->assertTrue($teamsMap->has('Dewa United'));
        $this->assertTrue($teamsMap->has('Alter Ego'));

        // Tim dengan deviasi spesifik >= +10%
        $this->assertEquals('Double Fighter', $teamsMap['RRQ']['playstyle_tag']);
        $this->assertEquals('Assassin Snowball', $teamsMap['Dewa United']['playstyle_tag']);
        $this->assertEquals('Late Game Scaling', $teamsMap['Geek Fam']['playstyle_tag']);

        // Tim yang berada di sekitar rata-rata liga mendapatkan Flexible / Adaptive Meta
        $this->assertEquals('Flexible / Adaptive Meta', $teamsMap['Alter Ego']['playstyle_tag']);
    }

    /**
     * Test TC-09: Sinkronisasi pembaruan hero oleh Admin langsung tercermin pada CsvDataService dan sistem draf
     */
    public function test_tc09_admin_hero_update_syncs_with_csv_data_service_and_consumers(): void
    {
        // Pastikan hero Paquito ada di tabel database heroes
        $hero = \App\Models\Hero::firstOrCreate(
            ['hero_name' => 'Paquito'],
            [
                'hero_id'   => 'h103',
                'portrait'  => 'https://akmweb.youngjoygame.com/web/svnres/img/mlbb/homepage/100_e2b6d9c6d82b4a27f0bb2710c8ead3e8.png',
                'laning'    => 'exp lane',
                'class'     => 'Fighter / Assassin',
                'specialty' => 'Chase, Damage',
            ]
        );

        $this->actingAsAdmin();

        // Admin mengubah role Paquito menjadi Tank
        $response = $this->post('/admin/heroes/' . $hero->id . '/update', [
            'class'     => 'Tank',
            'laning'    => 'roam',
            'specialty' => 'Crowd Control, Initiator',
            'portrait'  => $hero->portrait,
        ]);
        $response->assertRedirect(route('admin.heroes'));

        // Cek CsvDataService::getHeroes() langsung membaca atribut 'Tank' dari database
        $csvService = app(\App\Services\CsvDataService::class);
        $paquitoObj = $csvService->getHeroes()->firstWhere('hero_name', 'Paquito');

        $this->assertNotNull($paquitoObj);
        $this->assertEquals('Tank', $paquitoObj->class);
        $this->assertEquals('Tank', $paquitoObj->primary_class);
        $this->assertEquals('roam', $paquitoObj->laning);
        $this->assertEquals('TK', $paquitoObj->tag);

        // Kembalikan ke Fighter / Assassin
        $hero->update([
            'class'     => 'Fighter / Assassin',
            'laning'    => 'exp lane',
            'specialty' => 'Chase, Damage',
        ]);
        \App\Services\CsvDataService::clearCache();
    }

    /**
     * Test RBR Ringan Dynamic Lookup: Hirara terdeteksi Assassin dan Healer Comp terdeteksi
     */
    public function test_draft_strategy_dynamic_lookup_recognizes_hirara_and_healer_comp(): void
    {
        $inferenceService = app(\App\Services\DraftInferenceService::class);

        // Hirara sebagai assassin otomatis menghasilkan Pick-off / High Mobility
        $hiraraStrat = $inferenceService->evaluateDraftStrategyEngine(['Hirara']);
        $this->assertEquals('Pick-off / High Mobility', $hiraraStrat['draft_identity']);
        $this->assertEquals('Pick-off / Ganking', $hiraraStrat['playstyle']);

        // Healer murni seperti Estes otomatis menghasilkan Healer / Sustain Comp
        $estesStrat = $inferenceService->evaluateDraftStrategyEngine(['Estes']);
        $this->assertEquals('Healer / Sustain Comp', $estesStrat['draft_identity']);
        $this->assertEquals('Teamfight / War (Grouping)', $estesStrat['playstyle']);
        $this->assertStringContainsString('grouping rapat (5v5)', $estesStrat['winning_condition']);
    }

    /**
     * Test: Sinergi dan Counter 100% Liquipedia Data-Driven (Tanpa CSV Statis)
     */
    public function test_synergy_and_counter_are_purely_liquipedia_driven(): void
    {
        $teamDnaService = app(\App\Services\TeamDraftDnaService::class);
        $leagueData = $teamDnaService->getLeagueSynergiesAndCounters();

        $this->assertIsArray($leagueData);
        $this->assertArrayHasKey('synergies', $leagueData);
        $this->assertArrayHasKey('counters', $leagueData);

        // Pastikan relasi sinergi turnamen terpetakan dari MatchGame
        $this->assertNotEmpty($leagueData['synergies']);
        $firstSyn = reset($leagueData['synergies']);
        $this->assertArrayHasKey('hero_a', $firstSyn);
        $this->assertArrayHasKey('hero_b', $firstSyn);
        $this->assertArrayHasKey('picks', $firstSyn);
        $this->assertArrayHasKey('win_rate', $firstSyn);

        // Uji rekomendasi draft menghasilkan sinergi atau counter berbasis Liquipedia
        // Dalam setup(), Alter Ego memainkan Paquito bersama [Zhuxin, Belerick, Claude, Nolan] melawan Hirara
        $response = $this->postJson('/api/analyze-draft', [
            'team_name'     => 'Alter Ego',
            'ally_heroes'   => ['Paquito'],
            'enemy_heroes'  => ['Hirara'],
            'banned_heroes' => [],
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEmpty($data['recommendations']);

        // Verifikasi bahwa hero rekomendasi memiliki data sinergi atau counter turnamen
        $hasLiquipediaDrivenSynergyOrCounter = false;
        foreach ($data['recommendations'] as $rec) {
            $syns = $rec['breakdown']['data']['synergy'] ?? [];
            $ctrs = $rec['breakdown']['data']['counter'] ?? [];

            foreach ($syns as $s) {
                if (in_array($s['source'] ?? '', ['team_dna', 'league_mpl_s18'])) {
                    $hasLiquipediaDrivenSynergyOrCounter = true;
                    break 2;
                }
            }
            foreach ($ctrs as $c) {
                if (in_array($c['source'] ?? '', ['team_h2h', 'league_h2h', 'hero_pool_comfort_fallback'])) {
                    $hasLiquipediaDrivenSynergyOrCounter = true;
                    break 2;
                }
            }
        }

        $this->assertTrue($hasLiquipediaDrivenSynergyOrCounter, 'Rekomendasi harus memuat data sinergi atau counter empiris dari Liquipedia.');
    }

    /**
     * Helper login admin untuk pengujian
     */
    private function actingAsAdmin(): void
    {
        session(['admin_logged_in' => true]);
    }
}
