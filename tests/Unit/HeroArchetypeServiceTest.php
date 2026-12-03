<?php

namespace Tests\Unit;

use App\Models\Hero;
use App\Models\MatchDataset;
use App\Models\MatchGame;
use App\Services\HeroArchetypeService;
use App\Services\TeamDraftDnaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroArchetypeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected HeroArchetypeService $archetypeService;
    protected TeamDraftDnaService $dnaService;

    protected function setUp(): void
    {
        parent::setUp();
        HeroArchetypeService::clearCache();
        TeamDraftDnaService::clearCache();
        $this->archetypeService = app(HeroArchetypeService::class);
        $this->dnaService = app(TeamDraftDnaService::class);
    }

    public function test_rule_based_classifier_categorizes_heroes_from_coach_attributes_without_manual_labels(): void
    {
        $nolan = (object) [
            'hero_name' => 'TestGlass',
            'role_1' => 'Assassin',
            'role_2' => null,
            'lane_1' => 'Jungle',
            'lane_2' => null,
            'sustainability' => 4,
            'attack_power' => 8,
            'crowd_control' => 2,
            'mobility' => 8,
            'lane_control' => 2,
            'specialty' => ['Chase', 'Burst'],
        ];

        $resGlass = $this->archetypeService->classifyHero($nolan);
        $this->assertContains('Glass Cannon', $resGlass['combat_archetypes']);
        $this->assertContains('Burst / Nuker', $resGlass['combat_archetypes']);
        $this->assertContains('Escape / Mobility', $resGlass['tactical_functions']);
        $this->assertNotContains('Bruiser / Fighter', $resGlass['combat_archetypes']);

        $atlas = (object) [
            'hero_name' => 'TestDiveTank',
            'role_1' => 'Tank',
            'role_2' => null,
            'lane_1' => 'Roaming',
            'lane_2' => null,
            'sustainability' => 7,
            'attack_power' => 1,
            'crowd_control' => 9,
            'mobility' => 3,
            'lane_control' => 1,
            'specialty' => ['Crowd Control', 'Initiator'],
        ];

        $resDive = $this->archetypeService->classifyHero($atlas);
        $this->assertEquals('Vanguard / Dive Tank', $resDive['tank_archetype']);
        $this->assertContains('Vanguard / Dive Tank', $resDive['combat_archetypes']);
        $this->assertContains('Initiator', $resDive['tactical_functions']);
        $this->assertContains('Disabler / CC', $resDive['tactical_functions']);

        $gloo = (object) [
            'hero_name' => 'TestDrainTank',
            'role_1' => 'Tank',
            'role_2' => null,
            'lane_1' => 'EXP Lane',
            'lane_2' => 'Roaming',
            'sustainability' => 10,
            'attack_power' => 2,
            'crowd_control' => 9,
            'mobility' => 2,
            'lane_control' => 3,
            'specialty' => ['Regen', 'Control'],
        ];

        $resDrain = $this->archetypeService->classifyHero($gloo);
        $this->assertEquals('Drain Tank', $resDrain['tank_archetype']);
        $this->assertContains('Drain Tank', $resDrain['combat_archetypes']);
        $this->assertContains('Disabler / CC', $resDrain['tactical_functions']);
    }

    public function test_team_draft_dna_aggregates_archetype_profile_from_matches(): void
    {
        Hero::create([
            'hero_id' => 'h1', 'hero_name' => 'Phoveus', 'class' => 'Fighter', 'role_1' => 'Fighter',
            'lane_1' => 'EXP Lane', 'specialty' => ['Regen', 'Damage'],
            'sustainability' => 8, 'attack_power' => 5, 'crowd_control' => 5, 'mobility' => 3, 'lane_control' => 2,
        ]);
        Hero::create([
            'hero_id' => 'h2', 'hero_name' => 'Atlas', 'class' => 'Tank', 'role_1' => 'Tank',
            'lane_1' => 'Roaming', 'specialty' => ['Crowd Control', 'Initiator'],
            'sustainability' => 7, 'attack_power' => 1, 'crowd_control' => 9, 'mobility' => 3, 'lane_control' => 1,
        ]);
        Hero::create([
            'hero_id' => 'h3', 'hero_name' => 'Lancelot', 'class' => 'Assassin', 'role_1' => 'Assassin',
            'lane_1' => 'Jungle', 'specialty' => ['Chase', 'Burst'],
            'sustainability' => 5, 'attack_power' => 7, 'crowd_control' => 1, 'mobility' => 8, 'lane_control' => 6,
        ]);
        Hero::create([
            'hero_id' => 'h4', 'hero_name' => 'Kimmy', 'class' => 'Marksman / Mage', 'role_1' => 'Marksman', 'role_2' => 'Mage',
            'lane_1' => 'Mid Lane', 'specialty' => ['Damage', 'Magic Damage'],
            'sustainability' => 2, 'attack_power' => 8, 'crowd_control' => 6, 'mobility' => 2, 'lane_control' => 3,
        ]);
        Hero::create([
            'hero_id' => 'h5', 'hero_name' => 'Paquito', 'class' => 'Fighter / Assassin', 'role_1' => 'Fighter', 'role_2' => 'Assassin',
            'lane_1' => 'EXP Lane', 'specialty' => ['Chase', 'Damage'],
            'sustainability' => 5, 'attack_power' => 7, 'crowd_control' => 4, 'mobility' => 6, 'lane_control' => 6,
        ]);

        $dataset = MatchDataset::create([
            'match_id' => 'm_arch_1',
            'team_1_name' => 'EVOS',
            'team_2_name' => 'ONIC',
            'team_1_score' => 1,
            'team_2_score' => 0,
            'stage_name' => 'Regular Season',
        ]);

        MatchGame::create([
            'match_dataset_id' => $dataset->id,
            'match_id' => 'm_arch_1',
            'game_number' => 1,
            'team_1_picks' => ['Phoveus', 'Lancelot', 'Kimmy', 'Paquito', 'Atlas'],
            'team_2_picks' => ['Phoveus', 'Lancelot', 'Kimmy', 'Paquito', 'Atlas'],
            'team_1_status' => 'W',
            'team_2_status' => 'L',
        ]);

        $dna = $this->dnaService->getTeamDraftDna('EVOS');

        $this->assertNotNull($dna);
        $this->assertArrayHasKey('archetype_profile', $dna);
        $this->assertNotEmpty($dna['archetype_profile']['dominant_pattern']);
        $this->assertNotEmpty($dna['archetype_profile']['combat_archetypes']);
        $this->assertNotEmpty($dna['archetype_profile']['tactical_functions']);
        $this->assertArrayHasKey('archetype_label', $dna['top_heroes'][0]);
    }

    public function test_rbr_enemy_identity_alerts_and_power_spikes_use_coach_archetype_rules(): void
    {
        \App\Services\CsvDataService::clearCache();
        HeroArchetypeService::clearCache();

        Hero::create(['hero_id' => 'u1', 'hero_name' => 'Uranus', 'class' => 'Tank', 'role_1' => 'Tank', 'laning' => 'EXP Lane', 'lane_1' => 'EXP Lane', 'specialty' => ['Regen'], 'sustainability' => 10, 'attack_power' => 3, 'crowd_control' => 1, 'mobility' => 5, 'lane_control' => 5]);
        Hero::create(['hero_id' => 'n1', 'hero_name' => 'Nolan', 'class' => 'Assassin', 'role_1' => 'Assassin', 'laning' => 'Jungle', 'lane_1' => 'Jungle', 'specialty' => ['Chase', 'Burst'], 'sustainability' => 4, 'attack_power' => 8, 'crowd_control' => 2, 'mobility' => 8, 'lane_control' => 2]);
        Hero::create(['hero_id' => 'v1', 'hero_name' => 'Valir', 'class' => 'Mage', 'role_1' => 'Mage', 'laning' => 'Mid Lane', 'lane_1' => 'Mid Lane', 'specialty' => ['Damage', 'Guard'], 'sustainability' => 3, 'attack_power' => 6, 'crowd_control' => 6, 'mobility' => 1, 'lane_control' => 4]);
        Hero::create(['hero_id' => 'p1', 'hero_name' => 'Paquito', 'class' => 'Fighter / Assassin', 'role_1' => 'Fighter', 'role_2' => 'Assassin', 'laning' => 'EXP Lane', 'lane_1' => 'EXP Lane', 'specialty' => ['Chase', 'Damage'], 'sustainability' => 5, 'attack_power' => 7, 'crowd_control' => 4, 'mobility' => 6, 'lane_control' => 6]);
        Hero::create(['hero_id' => 'm1', 'hero_name' => 'Marcel', 'class' => 'Support', 'role_1' => 'Support', 'laning' => 'Roam', 'lane_1' => 'Roam', 'specialty' => ['Crowd Control', 'Support'], 'sustainability' => 6, 'attack_power' => 2, 'crowd_control' => 9, 'mobility' => 3, 'lane_control' => 1]);

        $csv = app(\App\Services\CsvDataService::class);
        $spikes = $csv->getEmpiricalPowerSpikes();
        $this->assertEquals('Early Game', $spikes['Nolan']['empirical_spike']);
        $this->assertEquals('Early Game', $spikes['Valir']['empirical_spike']);
        $this->assertEquals('Early Game', $spikes['Paquito']['empirical_spike']);
        $this->assertEquals('Mid Game', $spikes['Uranus']['empirical_spike']);

        $inference = app(\App\Services\DraftInferenceService::class);
        $res = $inference->evaluateDraft(
            allyTeam: [],
            enemyTeam: ['Uranus', 'Nolan', 'Valir', 'Paquito', 'Marcel'],
            bannedHeroes: [],
            allyLanes: [],
            enemyLanes: ['EXP', 'JGL', 'MID', 'EXP', 'ROAM'],
            teamName: ''
        );

        // Gaya main harus terbaca Burst / Nuker & Pick-Off Ambush, bukan Flex & Balanced
        $this->assertEquals('Burst / Nuker & Pick-Off Ambush', $res['draft_identity']['enemy']['archetype']);

        // Alert komposisi lawan harus mendeteksi Tanpa DPS, Duplikasi Lane EXP, & Lane Control rendah
        $alertIds = array_column($res['composition_alerts']['enemy'], 'rule_id');
        $this->assertContains('RBR-COMP-03', $alertIds);
        $this->assertContains('RBR-LANE-01', $alertIds);
        $this->assertContains('RBR-ATTR-LOW', $alertIds);

        // Power spike dominan Early
        $this->assertEquals('Early', $res['power_spikes']['enemy']['dominant']);

        // Rule RBR-CTR-01 (Nolan mob=8) & RBR-CTR-02 (Uranus sus=10) menyala otomatis
        $this->assertTrue($res['rule_evaluations']['RBR-CTR-01']['fired']);
        $this->assertTrue($res['rule_evaluations']['RBR-CTR-02']['fired']);
    }
}
