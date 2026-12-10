<?php

namespace Tests\Unit;

use App\Models\Hero;
use App\Models\MatchDataset;
use App\Models\MatchGame;
use App\Services\CsvDataService;
use App\Services\DraftRecommendationService;
use App\Services\TeamDraftDnaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DraftRecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected DraftRecommendationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        CsvDataService::clearCache();
        TeamDraftDnaService::clearCache();
        $this->service = app(DraftRecommendationService::class);
    }

    public function test_saw_constants_and_shrinkage_are_exposed(): void
    {
        $this->assertEqualsWithDelta(0.25, DraftRecommendationService::ALPHA, 1e-6);
        $this->assertEqualsWithDelta(0.25, DraftRecommendationService::BETA, 1e-6);
        $this->assertEqualsWithDelta(0.25, DraftRecommendationService::GAMMA, 1e-6);
        $this->assertEqualsWithDelta(0.25, DraftRecommendationService::DELTA, 1e-6);
        $this->assertSame(5, DraftRecommendationService::M_SHRINKAGE);
    }

    public function test_hybrid_saw_bayesian_shrinkage_filters_and_scores_top_10(): void
    {
        // Seed 12 hero dengan variasi 5 atribut Coach
        $heroes = [
            ['hero_id' => 'h01', 'hero_name' => 'Tigreal',  'sustainability' => 9, 'attack_power' => 3, 'crowd_control' => 10, 'mobility' => 4, 'lane_control' => 6],
            ['hero_id' => 'h02', 'hero_name' => 'Harith',   'sustainability' => 4, 'attack_power' => 9, 'crowd_control' => 3,  'mobility' => 9, 'lane_control' => 8],
            ['hero_id' => 'h03', 'hero_name' => 'Paquito',  'sustainability' => 7, 'attack_power' => 8, 'crowd_control' => 6,  'mobility' => 8, 'lane_control' => 7],
            ['hero_id' => 'h04', 'hero_name' => 'Pharsa',   'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 5,  'mobility' => 6, 'lane_control' => 9],
            ['hero_id' => 'h05', 'hero_name' => 'Claude',   'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 2,  'mobility' => 8, 'lane_control' => 8],
            ['hero_id' => 'h06', 'hero_name' => 'Khufra',   'sustainability' => 9, 'attack_power' => 3, 'crowd_control' => 10, 'mobility' => 6, 'lane_control' => 5],
            ['hero_id' => 'h07', 'hero_name' => 'Fanny',    'sustainability' => 4, 'attack_power' => 9, 'crowd_control' => 2,  'mobility' => 10,'lane_control' => 6],
            ['hero_id' => 'h08', 'hero_name' => 'Ling',     'sustainability' => 4, 'attack_power' => 9, 'crowd_control' => 3,  'mobility' => 10,'lane_control' => 6],
            ['hero_id' => 'h09', 'hero_name' => 'Belerick', 'sustainability' => 10,'attack_power' => 4, 'crowd_control' => 8,  'mobility' => 3, 'lane_control' => 5],
            ['hero_id' => 'h10', 'hero_name' => 'Zhuxin',   'sustainability' => 5, 'attack_power' => 7, 'crowd_control' => 9,  'mobility' => 5, 'lane_control' => 8],
            ['hero_id' => 'h11', 'hero_name' => 'Fredrinn', 'sustainability' => 9, 'attack_power' => 5, 'crowd_control' => 8,  'mobility' => 4, 'lane_control' => 6],
            ['hero_id' => 'h12', 'hero_name' => 'Moskov',   'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 4,  'mobility' => 7, 'lane_control' => 7],
        ];

        foreach ($heroes as $h) {
            Hero::create($h);
        }

        // Seed pertandingan MPL ID S18: Alter Ego sering menang bersama Tigreal & Harith melawan Fanny
        $match = MatchDataset::create([
            'match_id'     => 'm_saw_1',
            'team_1_name'  => 'Alter Ego',
            'team_2_name'  => 'RRQ',
            'team_1_score' => 2,
            'team_2_score' => 0,
            'stage'        => 'Regular Season',
        ]);

        $match->games()->createMany([
            [
                'match_id'      => 'm_saw_1',
                'game_number'   => 1,
                'team_1_picks'  => ['Paquito', 'Harith', 'Pharsa', 'Claude', 'Tigreal'],
                'team_2_picks'  => ['Belerick', 'Fanny', 'Zhuxin', 'Moskov', 'Ling'],
                'team_1_status' => 'W',
                'team_2_status' => 'L',
            ],
            [
                'match_id'      => 'm_saw_1',
                'game_number'   => 2,
                'team_1_picks'  => ['Paquito', 'Harith', 'Pharsa', 'Claude', 'Tigreal'],
                'team_2_picks'  => ['Belerick', 'Fanny', 'Zhuxin', 'Moskov', 'Fredrinn'],
                'team_1_status' => 'W',
                'team_2_status' => 'L',
            ],
        ]);

        // 1. Uji kondisi ally & enemy kosong -> S_comp & S_counter nonaktif, bobot S_dna ternormalisasi menjadi 1.0
        $emptyDraft = $this->service->recommend([], [], ['Ling'], 'Alter Ego', 10);
        $this->assertCount(10, $emptyDraft['recommendations']);
        $this->assertFalse($emptyDraft['active_components']['s_comp']);
        $this->assertFalse($emptyDraft['active_components']['s_counter']);
        $this->assertEqualsWithDelta(1.0, $emptyDraft['weights']['alpha'], 1e-6);
        $this->assertEqualsWithDelta(0.0, $emptyDraft['weights']['beta'], 1e-6);
        $this->assertEqualsWithDelta(0.0, $emptyDraft['weights']['gamma'], 1e-6);

        $namesEmpty = array_column($emptyDraft['recommendations'], 'hero');
        $this->assertNotContains('Ling', $namesEmpty);

        // 2. Uji kondisi dengan ally_picks & enemy_picks terisi -> semua 3 komponen aktif (total bobot 1.0)
        $activeDraft = $this->service->recommend(
            allyPicks: ['Harith'],
            enemyPicks: ['Fanny'],
            bannedHeroes: ['Ling'],
            teamName: 'Alter Ego',
            limit: 10
        );

        $this->assertCount(7, $activeDraft['recommendations']); // 12 total - 3 excluded (Harith, Fanny, Ling) - 2 duplicate Mid Lane (Pharsa, Zhuxin) = 7
        $this->assertTrue($activeDraft['active_components']['s_dna']);
        $this->assertTrue($activeDraft['active_components']['s_comp']);
        $this->assertTrue($activeDraft['active_components']['s_counter']);
        $this->assertEqualsWithDelta(1 / 3, $activeDraft['weights']['alpha'], 1e-4);
        $this->assertEqualsWithDelta(1 / 3, $activeDraft['weights']['beta'], 1e-4);
        $this->assertEqualsWithDelta(1 / 3, $activeDraft['weights']['gamma'], 1e-4);

        $namesActive = array_column($activeDraft['recommendations'], 'hero');
        $this->assertNotContains('Harith', $namesActive);
        $this->assertNotContains('Fanny', $namesActive);
        $this->assertNotContains('Ling', $namesActive);
        $this->assertNotContains('Claude', $namesActive, 'Claude terfilter karena Harith sudah mengisi Gold Lane');
        $this->assertNotContains('Moskov', $namesActive, 'Moskov terfilter karena Harith sudah mengisi Gold Lane');

        // Verifikasi struktur transparan & urutan descending
        $top = $activeDraft['recommendations'][0];
        $this->assertArrayHasKey('total_score', $top);
        $this->assertArrayHasKey('s_dna', $top);
        $this->assertArrayHasKey('s_comp', $top);
        $this->assertArrayHasKey('s_counter', $top);
        $this->assertArrayHasKey('coach_attributes', $top);
        $this->assertCount(5, $top['coach_attributes']['normalized']);

        for ($i = 1; $i < count($activeDraft['recommendations']); $i++) {
            $this->assertGreaterThanOrEqual(
                $activeDraft['recommendations'][$i]['saw_score'],
                $activeDraft['recommendations'][$i - 1]['saw_score']
            );
        }
    }

    public function test_weight_renormalization_when_only_ally_or_only_enemy_is_present(): void
    {
        Hero::create(['hero_id' => 'h1', 'hero_name' => 'Alpha', 'sustainability' => 8, 'attack_power' => 7, 'crowd_control' => 6, 'mobility' => 5, 'lane_control' => 7]);
        Hero::create(['hero_id' => 'h2', 'hero_name' => 'Beta',  'sustainability' => 4, 'attack_power' => 9, 'crowd_control' => 3, 'mobility' => 8, 'lane_control' => 6]);
        Hero::create(['hero_id' => 'h3', 'hero_name' => 'Gamma', 'sustainability' => 5, 'attack_power' => 5, 'crowd_control' => 5, 'mobility' => 5, 'lane_control' => 5]);

        // Hanya ally_picks -> ALPHA (1/3) + BETA (1/3) dinormalisasi menjadi 0.50 / 0.50
        $allyOnly = $this->service->recommend(['Alpha'], [], [], null, 10);
        $this->assertEqualsWithDelta(0.50, $allyOnly['weights']['alpha'], 1e-4);
        $this->assertEqualsWithDelta(0.50, $allyOnly['weights']['beta'], 1e-4);
        $this->assertEqualsWithDelta(0.0, $allyOnly['weights']['gamma'], 1e-4);

        // Hanya enemy_picks -> ALPHA (1/3) + GAMMA (1/3) dinormalisasi menjadi 0.50 / 0.50
        $enemyOnly = $this->service->recommend([], ['Alpha'], [], null, 10);
        $this->assertEqualsWithDelta(0.50, $enemyOnly['weights']['alpha'], 1e-4);
        $this->assertEqualsWithDelta(0.0, $enemyOnly['weights']['beta'], 1e-4);
        $this->assertEqualsWithDelta(0.50, $enemyOnly['weights']['gamma'], 1e-4);

        // Ketika semua nilai mentah sama (max == min), Min-Max mengembalikan 0.5 tanpa division by zero
        $this->assertEqualsWithDelta(0.5, $enemyOnly['recommendations'][0]['s_dna']['norm'], 1e-6);
    }

    public function test_quantitative_rbr_explanation_layer_detects_deficits_identity_and_winning_condition(): void
    {
        Hero::create(['hero_id' => 'h1', 'hero_name' => 'Tigreal', 'sustainability' => 9, 'attack_power' => 3, 'crowd_control' => 10, 'mobility' => 4, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'h2', 'hero_name' => 'Atlas',   'sustainability' => 8, 'attack_power' => 4, 'crowd_control' => 9,  'mobility' => 5, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'h3', 'hero_name' => 'Fanny',   'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 2,  'mobility' => 10,'lane_control' => 5]);
        Hero::create(['hero_id' => 'h4', 'hero_name' => 'Ling',    'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 2,  'mobility' => 10,'lane_control' => 5]);
        Hero::create(['hero_id' => 'h5', 'hero_name' => 'Zilong',  'sustainability' => 8, 'attack_power' => 5, 'crowd_control' => 4,  'mobility' => 6, 'lane_control' => 9]);

        // Target pemenang T_k memiliki crowd_control = 0.60 (6.0), attack_power = 0.70 (7.0)
        $target = [
            'sustainability' => 0.70,
            'attack_power'   => 0.70,
            'crowd_control'  => 0.60,
            'mobility'       => 0.60,
            'lane_control'   => 0.60,
        ];

        // 1. Sustainability + Crowd Control dominan -> Teamfight / Front-to-Back + menang CC/Sus vs Fanny+Ling -> paksa teamfight 5v5
        $teamfight = $this->service->evaluateQuantitativeStrategyExplanation(['Tigreal', 'Atlas'], ['Fanny', 'Ling'], $target);
        $this->assertTrue($teamfight['has_ally']);
        $this->assertEquals('Teamfight / Front-to-Back', $teamfight['draft_identity']);
        $this->assertStringContainsString('Paksa teamfight 5v5', $teamfight['winning_condition']);
        // Attack Power rata-rata (3.5) vs target (7.0) -> selisih 3.5 > 1.5 -> warning dengan angka nyata
        $atkWarn = collect($teamfight['attribute_warnings'])->firstWhere('attribute', 'attack_power');
        $this->assertNotNull($atkWarn);
        $this->assertStringContainsString('3.5', $atkWarn['message']);
        $this->assertStringContainsString('7.0', $atkWarn['message']);

        // 2. Mobility + Attack Power dominan -> Pick-off / Skirmish
        $pickoff = $this->service->evaluateQuantitativeStrategyExplanation(['Fanny', 'Ling'], [], $target);
        $this->assertEquals('Pick-off / Skirmish', $pickoff['draft_identity']);
        $ccWarn = collect($pickoff['attribute_warnings'])->firstWhere('attribute', 'crowd_control');
        $this->assertNotNull($ccWarn);
        $this->assertStringContainsString('2.0', $ccWarn['message']);
        $this->assertStringContainsString('6.0', $ccWarn['message']);

        // 3. Lane Control + Sustainability dominan -> Macro / Split Push + unggul Lane Control vs musuh
        $macro = $this->service->evaluateQuantitativeStrategyExplanation(['Zilong'], ['Fanny'], $target);
        $this->assertEquals('Macro / Split Push', $macro['draft_identity']);
    }

    public function test_empty_lane_hard_constraint_filter_in_layer_1(): void
    {
        // 1. Verifikasi konstanta STANDARD_LANES
        $expectedLanes = ['EXP Lane', 'Jungle', 'Mid Lane', 'Gold Lane', 'Roaming'];
        $this->assertSame($expectedLanes, DraftRecommendationService::STANDARD_LANES);

        // 2. Verifikasi fungsi normalizeLaneName
        $this->assertSame('EXP Lane', $this->service->normalizeLaneName('exp lane'));
        $this->assertSame('Jungle', $this->service->normalizeLaneName('jungle'));
        $this->assertSame('Mid Lane', $this->service->normalizeLaneName('mid lane'));
        $this->assertSame('Gold Lane', $this->service->normalizeLaneName('gold lane'));
        $this->assertSame('Roaming', $this->service->normalizeLaneName('roam'));
        $this->assertSame('Roaming', $this->service->normalizeLaneName('roaming'));

        // 3. Seed 6 hero dengan variasi lane_1 & lane_2
        Hero::create(['hero_id' => 'h_roam_1', 'hero_name' => 'Tigreal', 'lane_1' => 'Roaming',  'lane_2' => null,       'sustainability' => 9, 'attack_power' => 3, 'crowd_control' => 10, 'mobility' => 4, 'lane_control' => 6]);
        Hero::create(['hero_id' => 'h_roam_2', 'hero_name' => 'Khufra',  'lane_1' => 'Roaming',  'lane_2' => null,       'sustainability' => 9, 'attack_power' => 3, 'crowd_control' => 10, 'mobility' => 6, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'h_mid',    'hero_name' => 'Pharsa',   'lane_1' => 'Mid Lane', 'lane_2' => null,       'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 5,  'mobility' => 6, 'lane_control' => 9]);
        Hero::create(['hero_id' => 'h_gold',   'hero_name' => 'Claude',   'lane_1' => 'Gold Lane','lane_2' => null,       'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 2,  'mobility' => 8, 'lane_control' => 8]);
        Hero::create(['hero_id' => 'h_jgl',    'hero_name' => 'Fanny',    'lane_1' => 'Jungle',   'lane_2' => null,       'sustainability' => 4, 'attack_power' => 9, 'crowd_control' => 2,  'mobility' => 10,'lane_control' => 6]);
        Hero::create(['hero_id' => 'h_flex',   'hero_name' => 'Paquito',  'lane_1' => 'EXP Lane', 'lane_2' => 'Jungle',   'sustainability' => 7, 'attack_power' => 8, 'crowd_control' => 6,  'mobility' => 8, 'lane_control' => 7]);

        // Skenario A: Draft awal kosong (0 ally picks)
        // Semua 5 lane dibutuhkan, semua kandidat hero lolos filter
        $emptyResult = $this->service->recommend([], [], [], 'Alter Ego', 10);
        $this->assertSame($expectedLanes, $emptyResult['needed_lanes']);
        $this->assertEmpty($emptyResult['filled_lanes']);
        $this->assertCount(6, $emptyResult['recommendations']);

        // Skenario B: Ally sudah pick Tigreal (lane_1: Roaming)
        // Roaming sudah terisi -> needed_lanes tersisa ['EXP Lane', 'Jungle', 'Mid Lane', 'Gold Lane']
        // Khufra (hanya Roaming) harus TERFILTER / TIDAK LOLOS
        // Pharsa (Mid Lane), Claude (Gold Lane), Fanny (Jungle), Paquito (EXP Lane / Jungle) HARUS LOLOS
        $roamPickedResult = $this->service->recommend(['Tigreal'], [], [], 'Alter Ego', 10);
        $this->assertContains('Roaming', $roamPickedResult['filled_lanes']);
        $this->assertNotContains('Roaming', $roamPickedResult['needed_lanes']);
        $this->assertCount(4, $roamPickedResult['needed_lanes']);

        $recNames = array_column($roamPickedResult['recommendations'], 'hero');
        $this->assertNotContains('Khufra', $recNames, 'Khufra harus terfilter karena lane Roaming sudah terisi oleh Tigreal');
        $this->assertContains('Pharsa', $recNames);
        $this->assertContains('Claude', $recNames);
        $this->assertContains('Fanny', $recNames);
        $this->assertContains('Paquito', $recNames);

        // Skenario C: Skenario Fallback Keamanan jika semua 5 hero sudah di-pick
        $fiveAllyResult = $this->service->recommend(['Tigreal', 'Pharsa', 'Claude', 'Fanny', 'Paquito'], [], [], 'Alter Ego', 10);
        $this->assertEmpty($fiveAllyResult['needed_lanes']);
        // Khufra tetap bisa muncul sebagai fallback daripada array kosong
        $fiveRecNames = array_column($fiveAllyResult['recommendations'], 'hero');
        $this->assertContains('Khufra', $fiveRecNames);
    }

    public function test_secondary_lane_filter_excludes_pure_jungler_with_theoretical_lane_2_when_jungle_filled(): void
    {
        Hero::create(['hero_id' => 'h_hirara', 'hero_name' => 'Hirara', 'laning' => 'jungle', 'lane_1' => 'Jungle', 'lane_2' => null, 'sustainability' => 5, 'attack_power' => 7, 'crowd_control' => 3, 'mobility' => 5, 'lane_control' => 3]);
        Hero::create(['hero_id' => 'h_suyou',  'hero_name' => 'Suyou',  'laning' => 'jungle', 'lane_1' => 'Jungle', 'lane_2' => 'EXP Lane', 'specialty' => 'Chase, Burst', 'sustainability' => 6, 'attack_power' => 7, 'crowd_control' => 5, 'mobility' => 7, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'h_khaleed','hero_name' => 'Khaleed','laning' => 'exp lane, roam', 'lane_1' => 'Roaming', 'lane_2' => 'EXP Lane', 'sustainability' => 8, 'attack_power' => 6, 'crowd_control' => 6, 'mobility' => 7, 'lane_control' => 7]);
        Hero::create(['hero_id' => 'h_zhuxin', 'hero_name' => 'Zhuxin', 'laning' => 'mid lane', 'lane_1' => 'Mid Lane', 'lane_2' => null, 'sustainability' => 6, 'attack_power' => 7, 'crowd_control' => 8, 'mobility' => 3, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'h_kalea',  'hero_name' => 'Kalea',  'laning' => 'roam', 'lane_1' => 'Roaming', 'lane_2' => null, 'sustainability' => 7, 'attack_power' => 4, 'crowd_control' => 8, 'mobility' => 5, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'h_claude', 'hero_name' => 'Claude', 'laning' => 'gold lane', 'lane_1' => 'Gold Lane', 'lane_2' => null, 'role_1' => 'Marksman', 'role_2' => 'N/A', 'sustainability' => 3, 'attack_power' => 9, 'crowd_control' => 2, 'mobility' => 8, 'lane_control' => 8]);

        // Hirara (JGL), Zhuxin (MID), Kalea (ROAM) sudah terisi -> sisa EXP Lane & Gold Lane
        $res = $this->service->recommend(['Hirara', 'Zhuxin', 'Kalea'], [], [], 'Alter Ego', 10, ['JGL', 'MID', 'ROAM']);
        $recNames = array_column($res['recommendations'], 'hero');

        $this->assertNotContains('Suyou', $recNames, 'Suyou (laning murni jungle) tidak boleh direkomendasikan ketika Jungle sudah terisi oleh Hirara');
        $this->assertContains('Khaleed', $recNames, 'Khaleed (true flex exp lane, roam) tetap direkomendasikan untuk EXP Lane');
        $this->assertContains('Claude', $recNames);

        // Pastikan N/A pada role_2 dibersihkan menjadi null
        $claude = collect($res['recommendations'])->firstWhere('hero', 'Claude');
        $this->assertNull($claude['role_2']);
    }

    public function test_team_dna_flex_lane_recommends_team_specific_picks(): void
    {
        Hero::create(['hero_id' => 'h_belerick', 'hero_name' => 'Belerick', 'laning' => 'exp lane', 'lane_1' => 'EXP Lane', 'lane_2' => null, 'sustainability' => 9, 'attack_power' => 4, 'crowd_control' => 8, 'mobility' => 3, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'h_suyou',    'hero_name' => 'Suyou',    'laning' => 'jungle',   'lane_1' => 'Jungle',   'lane_2' => null, 'sustainability' => 6, 'attack_power' => 8, 'crowd_control' => 5, 'mobility' => 8, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'h_kimmy',    'hero_name' => 'Kimmy',    'laning' => 'gold lane, mid lane', 'lane_1' => 'Mid Lane', 'lane_2' => 'Gold Lane', 'sustainability' => 4, 'attack_power' => 8, 'crowd_control' => 3, 'mobility' => 7, 'lane_control' => 7]);
        Hero::create(['hero_id' => 'h_kalea',    'hero_name' => 'Kalea',    'laning' => 'roam',     'lane_1' => 'Roaming',  'lane_2' => null, 'sustainability' => 7, 'attack_power' => 4, 'crowd_control' => 8, 'mobility' => 5, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'h_estes',    'hero_name' => 'Estes',    'laning' => 'roam',     'lane_1' => 'Roaming',  'lane_2' => 'N/A', 'role_1' => 'Support', 'sustainability' => 7, 'attack_power' => 2, 'crowd_control' => 3, 'mobility' => 2, 'lane_control' => 3]);
        Hero::create(['hero_id' => 'h_freya',    'hero_name' => 'Freya',    'laning' => 'exp lane, jungle', 'lane_1' => 'EXP Lane', 'lane_2' => 'Jungle', 'role_1' => 'Fighter', 'sustainability' => 7, 'attack_power' => 8, 'crowd_control' => 5, 'mobility' => 5, 'lane_control' => 6]);
        Hero::create(['hero_id' => 'h_zhuxin',   'hero_name' => 'Zhuxin',   'laning' => 'mid lane', 'lane_1' => 'Mid Lane', 'lane_2' => null, 'role_1' => 'Mage', 'sustainability' => 5, 'attack_power' => 8, 'crowd_control' => 8, 'mobility' => 4, 'lane_control' => 6]);

        $ds1 = MatchDataset::create([
            'match_id' => 'm_dna_flex_1', 'team_1_name' => 'Team Liquid ID', 'team_2_name' => 'ONIC',
            'team_1_score' => 2, 'team_2_score' => 0, 'stage_name' => 'Regular Season',
        ]);
        // Slot order: [0: EXP, 1: Jungle, 2: Mid, 3: Gold, 4: Roam]
        MatchGame::create([
            'match_dataset_id' => $ds1->id, 'match_id' => 'm_dna_flex_1', 'game_number' => 1,
            'team_1_picks' => ['Belerick', 'Suyou', 'Estes', 'Kimmy', 'Kalea'], // TLID main Estes di Mid (slot 2)
            'team_2_picks' => ['Freya', 'Suyou', 'Zhuxin', 'Kimmy', 'Kalea'],   // ONIC main Freya di EXP (slot 0)
            'team_1_status' => 'W', 'team_2_status' => 'L',
        ]);

        $ds2 = MatchDataset::create([
            'match_id' => 'm_dna_flex_2', 'team_1_name' => 'Team Liquid ID', 'team_2_name' => 'RRQ',
            'team_1_score' => 2, 'team_2_score' => 0, 'stage_name' => 'Regular Season',
        ]);
        MatchGame::create([
            'match_dataset_id' => $ds2->id, 'match_id' => 'm_dna_flex_2', 'game_number' => 1,
            'team_1_picks' => ['Belerick', 'Suyou', 'Zhuxin', 'Freya', 'Kalea'], // TLID main Freya di Gold (slot 3)
            'team_2_picks' => ['Belerick', 'Suyou', 'Zhuxin', 'Kimmy', 'Kalea'],
            'team_1_status' => 'W', 'team_2_status' => 'L',
        ]);

        // 1. TLID sisa Mid Lane (EXP, JGL, GOLD, ROAM terisi): Estes HARUS lolos dengan matched_lane = Mid Lane
        $tlidMid = $this->service->recommend(
            ['Belerick', 'Suyou', 'Kimmy', 'Kalea'], [], [], 'Team Liquid ID', 10,
            ['EXP Lane', 'Jungle', 'Gold Lane', 'Roaming']
        );
        $estesTlid = collect($tlidMid['recommendations'])->firstWhere('hero', 'Estes');
        $this->assertNotNull($estesTlid, 'Estes harus direkomendasikan ke Mid Lane untuk TLID karena histori DNA Mid');
        $this->assertSame('Mid Lane', $estesTlid['matched_lane']);
        $this->assertTrue($estesTlid['s_dna']['is_team_flex_lane']);
        $this->assertSame(1, $estesTlid['s_dna']['n_team_matched_lane']);

        // 2. ONIC sisa Mid Lane (EXP, JGL, GOLD, ROAM terisi): Estes TIDAK BOLEH lolos karena ONIC tidak pernah pakai Estes Mid
        $onicMid = $this->service->recommend(
            ['Belerick', 'Suyou', 'Kimmy', 'Kalea'], [], [], 'ONIC', 10,
            ['EXP Lane', 'Jungle', 'Gold Lane', 'Roaming']
        );
        $this->assertNull(collect($onicMid['recommendations'])->firstWhere('hero', 'Estes'));

        // 3. TLID sisa Gold Lane: Freya HARUS lolos sebagai Gold Lane karena TLID pernah main Freya di Gold (slot 3)
        $tlidGold = $this->service->recommend(
            ['Belerick', 'Suyou', 'Zhuxin', 'Kalea'], [], [], 'Team Liquid ID', 10,
            ['EXP Lane', 'Jungle', 'Mid Lane', 'Roaming']
        );
        $freyaTlid = collect($tlidGold['recommendations'])->firstWhere('hero', 'Freya');
        $this->assertNotNull($freyaTlid);
        $this->assertSame('Gold Lane', $freyaTlid['matched_lane']);

        // 4. ONIC sisa Gold Lane: Freya TIDAK BOLEH lolos sebagai Gold Lane karena ONIC hanya main Freya di EXP (slot 0)
        $onicGold = $this->service->recommend(
            ['Belerick', 'Suyou', 'Zhuxin', 'Kalea'], [], [], 'ONIC', 10,
            ['EXP Lane', 'Jungle', 'Mid Lane', 'Roaming']
        );
        $this->assertNull(collect($onicGold['recommendations'])->firstWhere('hero', 'Freya'));
    }

    public function test_four_criteria_s_map_and_best_fit_map_recommendation(): void
    {
        Hero::create(['hero_id' => 'h_t', 'hero_name' => 'Tigreal', 'laning' => 'roaming', 'lane_1' => 'Roaming', 'role_1' => 'Tank', 'sustainability' => 9, 'attack_power' => 3, 'crowd_control' => 10, 'mobility' => 4, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'h_k', 'hero_name' => 'Kalea', 'laning' => 'roaming', 'lane_1' => 'Roaming', 'role_1' => 'Support', 'sustainability' => 8, 'attack_power' => 4, 'crowd_control' => 9, 'mobility' => 6, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'h_p', 'hero_name' => 'Paquito', 'laning' => 'exp lane', 'lane_1' => 'EXP Lane', 'role_1' => 'Fighter', 'sustainability' => 7, 'attack_power' => 8, 'crowd_control' => 6, 'mobility' => 8, 'lane_control' => 7]);
        Hero::create(['hero_id' => 'h_s', 'hero_name' => 'Suyou', 'laning' => 'jungle', 'lane_1' => 'Jungle', 'role_1' => 'Assassin', 'sustainability' => 6, 'attack_power' => 9, 'crowd_control' => 4, 'mobility' => 9, 'lane_control' => 6]);

        $ds1 = MatchDataset::create([
            'match_id' => 'm_map_1', 'team_1_name' => 'Alter Ego', 'team_2_name' => 'ONIC',
            'team_1_score' => 2, 'team_2_score' => 0, 'stage_name' => 'Regular Season',
        ]);
        MatchGame::create([
            'match_dataset_id' => $ds1->id, 'match_id' => 'm_map_1', 'game_number' => 1, 'map_type' => 'Flying Cloud',
            'team_1_picks' => ['Paquito', 'Suyou', 'Zhuxin', 'Claude', 'Kalea'],
            'team_2_picks' => ['Belerick', 'Fanny', 'Pharsa', 'Moskov', 'Tigreal'],
            'team_1_status' => 'W', 'team_2_status' => 'L',
        ]);
        MatchGame::create([
            'match_dataset_id' => $ds1->id, 'match_id' => 'm_map_1', 'game_number' => 2, 'map_type' => 'Standard Map',
            'team_1_picks' => ['Paquito', 'Suyou', 'Zhuxin', 'Claude', 'Tigreal'],
            'team_2_picks' => ['Belerick', 'Fanny', 'Pharsa', 'Moskov', 'Kalea'],
            'team_1_status' => 'L', 'team_2_status' => 'W',
        ]);

        // Saat map_type dipilih + ally + enemy aktif -> 4 bobot = 0.25 masing-masing
        $fourCriteria = $this->service->recommend(['Paquito'], ['Fanny'], [], 'Alter Ego', 10, [], 'Flying Cloud');
        $this->assertEqualsWithDelta(0.25, $fourCriteria['weights']['alpha'], 1e-4);
        $this->assertEqualsWithDelta(0.25, $fourCriteria['weights']['beta'], 1e-4);
        $this->assertEqualsWithDelta(0.25, $fourCriteria['weights']['gamma'], 1e-4);
        $this->assertEqualsWithDelta(0.25, $fourCriteria['weights']['delta'], 1e-4);
        $this->assertTrue($fourCriteria['active_components']['s_map']);
        $this->assertSame('Flying Cloud', $fourCriteria['map_type']);
        $this->assertNotEmpty($fourCriteria['best_fit_maps']);
        $this->assertSame('Flying Cloud', $fourCriteria['best_fit_maps'][0]['map_type']);

        // Strict anti-leak LOO: saat excludeMapHero = Kalea di game 1, Kalea tidak mendapat pick_in_map dari game 1
        $antiLeak = $this->service->recommend(['Paquito'], ['Fanny'], [], 'Alter Ego', 10, [], 'Flying Cloud', (int) MatchGame::where('map_type', 'Flying Cloud')->value('id'), 'Kalea');
        $kaleaAntiLeak = collect($antiLeak['recommendations'])->firstWhere('hero', 'Kalea');
        $this->assertNotNull($kaleaAntiLeak);
        $this->assertSame(0, $kaleaAntiLeak['s_map']['picks_in_map']);
    }

    public function test_model3_respect_ban_dna_and_weighted_map_presence_with_active_pool(): void
    {
        $this->assertSame(0.25, DraftRecommendationService::DNA_RESPECT_BAN_WEIGHT);
        $this->assertSame(0.50, DraftRecommendationService::MAP_BAN_WEIGHT);

        Hero::create(['hero_id' => 'h_fanny', 'hero_name' => 'Fanny', 'laning' => 'jungle', 'lane_1' => 'Jungle', 'role_1' => 'Assassin', 'sustainability' => 4, 'attack_power' => 9, 'crowd_control' => 3, 'mobility' => 10, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'h_suyou', 'hero_name' => 'Suyou', 'laning' => 'jungle', 'lane_1' => 'Jungle', 'role_1' => 'Assassin', 'sustainability' => 6, 'attack_power' => 8, 'crowd_control' => 4, 'mobility' => 9, 'lane_control' => 6]);
        Hero::create(['hero_id' => 'h_masha', 'hero_name' => 'Masha', 'laning' => 'roaming', 'lane_1' => 'Roaming', 'role_1' => 'Fighter', 'sustainability' => 8, 'attack_power' => 8, 'crowd_control' => 4, 'mobility' => 7, 'lane_control' => 6]);

        (new \Database\Seeders\MapPoolSeeder())->run();

        $ds = MatchDataset::create([
            'match_id' => 'm_model3_1', 'team_1_name' => 'Bigetron By Vitality', 'team_2_name' => 'ONIC',
            'team_1_score' => 2, 'team_2_score' => 0, 'stage_name' => 'Regular Season',
        ]);

        // Game 1 & 2 di Healing Turtle: lawan BTR (team_2) mem-ban Fanny 2x (respect ban) & Masha di-ban di map ini
        MatchGame::create([
            'match_dataset_id' => $ds->id, 'match_id' => 'm_model3_1', 'game_number' => 1, 'map_type' => 'Healing Turtle',
            'team_1_picks' => ['Paquito', 'Suyou', 'Zhuxin', 'Claude', 'Kalea'],
            'team_2_picks' => ['Belerick', 'Ling', 'Pharsa', 'Moskov', 'Tigreal'],
            'team_1_bans'  => ['Masha', 'Freya'],
            'team_2_bans'  => ['Fanny', 'Masha'],
            'team_1_status' => 'W', 'team_2_status' => 'L',
        ]);

        // Game di Standard Map (nonaktif di MapPoolSeeder) tetap dipakai untuk statistik umum & evaluasi historis
        MatchGame::create([
            'match_dataset_id' => $ds->id, 'match_id' => 'm_model3_1', 'game_number' => 2, 'map_type' => 'Standard Map',
            'team_1_picks' => ['Paquito', 'Suyou', 'Zhuxin', 'Claude', 'Kalea'],
            'team_2_picks' => ['Belerick', 'Ling', 'Pharsa', 'Moskov', 'Tigreal'],
            'team_1_bans'  => [],
            'team_2_bans'  => ['Fanny'],
            'team_1_status' => 'W', 'team_2_status' => 'L',
        ]);

        $res = $this->service->recommend([], [], [], 'Bigetron By Vitality', 10, [], 'Healing Turtle');

        // S_dna menghitung 0.25 * respect ban lawan (Fanny 2x diban lawan -> respect_bans_vs_team = 2)
        $fanny = collect($res['recommendations'])->firstWhere('hero', 'Fanny');
        $this->assertNotNull($fanny);
        $this->assertSame(2, $fanny['s_dna']['respect_bans_vs_team']);
        $this->assertEqualsWithDelta(0.5, $fanny['s_dna']['effective_dna_count'], 1e-4);

        // S_map Varian B menghitung picks + 0.5 * bans (Masha diban 2x di Healing Turtle -> bans_in_map = 2, weighted = 1.0)
        $masha = collect($res['recommendations'])->firstWhere('hero', 'Masha');
        $this->assertNotNull($masha);
        $this->assertSame(0, $masha['s_map']['picks_in_map']);
        $this->assertSame(2, $masha['s_map']['bans_in_map']);
        $this->assertEqualsWithDelta(1.0, $masha['s_map']['weighted_presence_in_map'], 1e-4);

        // Best-Fit Map dan getAvailableMaps hanya mengembalikan 4 map aktif (Standard Map tidak masuk)
        $bestFitNames = array_column($res['best_fit_maps'], 'map_type');
        $this->assertCount(4, $bestFitNames);
        $this->assertNotContains('Standard Map', $bestFitNames);

        // Namun pemanggilan langsung map arsip Standard Map tetap berjalan untuk evaluasi historis 215 game
        $histEval = $this->service->recommend([], [], [], 'Bigetron By Vitality', 10, [], 'Standard Map');
        $this->assertTrue($histEval['active_components']['s_map']);
        $this->assertSame('Standard Map', $histEval['map_type']);
    }
}
