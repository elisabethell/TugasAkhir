<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DraftInferenceService;
use App\Services\CsvDataService;

class DraftInferenceServiceTest extends TestCase
{
    protected DraftInferenceService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DraftInferenceService::class);
    }

    /**
     * Test 1: Draft kosong (0 hero)
     * - Tidak boleh mengklaim synergy atau counter.
     * - Breakdown synergy = [] dan counter = [].
     * - Menggunakan mesin rekomendasi murni SAW + Bayesian Shrinkage (tanpa rule_evaluations RBR).
     */
    public function test_draft_kosong_hanya_menggunakan_sinyal_meta_awal_tanpa_klaim_synergy_counter(): void
    {
        $sawService = app(\App\Services\DraftRecommendationService::class);
        $result = $sawService->evaluateDraft(
            allyTeam: [],
            enemyTeam: [],
            bannedHeroes: []
        );

        $this->assertNotEmpty($result['recommendations']);
        $firstRec = $result['recommendations'][0];

        // Sinergi dan counter harus kosong pada draft kosong
        $this->assertEmpty($firstRec['breakdown']['data']['synergy']);
        $this->assertEmpty($firstRec['breakdown']['data']['counter']);

        // Alasan ringkas berbasis skor SAW murni dan tidak ada rule_evaluations RBR
        $this->assertStringContainsString('Skor SAW', $firstRec['alasan_ringkas']);
        $this->assertArrayNotHasKey('rule_evaluations', $result);

        // Hanya komponen s_dna (Bayesian Shrinkage) yang aktif pada draft kosong
        $this->assertTrue($result['saw_meta']['active_components']['s_dna']);
        $this->assertFalse($result['saw_meta']['active_components']['s_comp']);
        $this->assertFalse($result['saw_meta']['active_components']['s_counter']);
    }

    /**
     * Test 2: Draft dengan 1 sekutu
     * - Hero sekutu terpilih harus dikecualikan dari daftar rekomendasi.
     * - Rule synergy sekutu dapat dievaluasi.
     */
    public function test_draft_dengan_satu_sekutu_mengecualikan_hero_dan_mengevaluasi_sinergi(): void
    {
        $allyHero = 'Tigreal';
        $result = $this->service->evaluateDraft(
            allyTeam: [$allyHero],
            enemyTeam: [],
            bannedHeroes: []
        );

        // Tigreal tidak boleh ada di daftar rekomendasi
        $candidateNames = array_column($result['recommendations'], 'nama');
        $this->assertNotContains($allyHero, $candidateNames);

        // Rule sinergi wombo-combo area (RBR-SYN-02) harus fired karena Tigreal adalah inisiator AoE CC
        $this->assertTrue($result['rule_evaluations']['RBR-SYN-02']['fired']);
    }

    /**
     * Test 3: Draft dengan damage 100% physical
     * - Tidak lagi memicu aturan usang RBR-COMP-01 (Mage Wajib).
     * - Menghasilkan composition alert RBR-DMG-01 (Damage 100% Physical) dan tetap merekomendasikan hero relevan.
     */
    public function test_draft_monotype_physical_menyalakan_rule_keseimbangan_damage(): void
    {
        // 3 hero sekutu semuanya physical
        $allyTeam = ['Tigreal', 'Bruno', 'Ling'];
        $result = $this->service->evaluateDraft(
            allyTeam: $allyTeam,
            enemyTeam: [],
            bannedHeroes: []
        );

        // Rule usang RBR-COMP-01 tidak boleh lagi ada di evaluasi rule
        $this->assertArrayNotHasKey(
            'RBR-COMP-01',
            $result['rule_evaluations'],
            'RBR-COMP-01 harus sudah dihapus dari daftar rule evaluasi'
        );

        // Composition alert RBR-DMG-01 tetap mendeteksi komposisi 100% Physical
        $dmg01 = null;
        foreach ($result['composition_alerts']['ally'] as $alert) {
            if ($alert['rule_id'] === 'RBR-DMG-01') {
                $dmg01 = $alert;
                break;
            }
        }
        $this->assertNotNull($dmg01, 'Alert RBR-DMG-01 harus aktif saat tim sekutu 100% Physical');
        $this->assertEquals('warning', $dmg01['severity']);
        $this->assertNotEmpty($result['recommendations']);
    }

    /**
     * Test 4: Hero ter-ban tidak boleh muncul dalam rekomendasi
     */
    public function test_hero_ter_ban_tidak_muncul_dalam_rekomendasi(): void
    {
        $bannedHeroes = ['Yve', 'Harith', 'Gloo'];
        $result = $this->service->evaluateDraft(
            allyTeam: ['Tigreal'],
            enemyTeam: ['Ling'],
            bannedHeroes: $bannedHeroes
        );

        $candidateNames = array_column($result['recommendations'], 'nama');
        foreach ($bannedHeroes as $banned) {
            $this->assertNotContains(
                $banned,
                $candidateNames,
                "Hero yang di-ban ({$banned}) tidak boleh muncul dalam kandidat rekomendasi."
            );
        }
    }

    /**
     * Test 5: Dua hero berbeda tidak boleh menghasilkan confidence identik pada input berbeda
     */
    public function test_dua_hero_berbeda_tidak_menghasilkan_confidence_identik_pada_input_berbeda(): void
    {
        $result = $this->service->evaluateDraft(
            allyTeam: ['Tigreal', 'Angela'],
            enemyTeam: ['Ling', 'Fredrinn'],
            bannedHeroes: []
        );

        $recs = $result['recommendations'];
        $this->assertGreaterThanOrEqual(10, count($recs));

        // Kumpulkan nilai confidence dari 10 hero teratas
        $confidences = array_column(array_slice($recs, 0, 10), 'confidence');
        $uniqueConfidences = array_unique($confidences);

        // Harus ada variasi matematis pada confidence, tidak boleh seluruh hero memiliki confidence yang sama
        $this->assertGreaterThan(
            1,
            count($uniqueConfidences),
            'Confidence harus dinamis dan bervariasi berdasarkan sample size turnamen (n) dan kekuatan rule yang menyala.'
        );
    }

    /**
     * Test 6: Evaluasi alert komposisi menghasilkan rule_id dan severity (critical/warning/info)
     */
    public function test_evaluasi_alert_komposisi_menghasilkan_rule_id_dan_severity(): void
    {
        // 3 hero marksman/assassin physical tanpa Mage dan tanpa Frontline
        $allyTeam = ['Bruno', 'Ling', 'Beatrix'];
        $result = $this->service->evaluateDraft(
            allyTeam: $allyTeam,
            enemyTeam: ['Tigreal', 'Harith'],
            bannedHeroes: []
        );

        $this->assertArrayHasKey('composition_alerts', $result);
        $this->assertArrayHasKey('ally', $result['composition_alerts']);
        $this->assertArrayHasKey('enemy', $result['composition_alerts']);

        $allyAlerts = $result['composition_alerts']['ally'];
        $this->assertNotEmpty($allyAlerts);

        // Pastikan rule usang RBR-COMP-01 tidak muncul sebagai alert
        $comp01 = null;
        $dmg01 = null;
        foreach ($allyAlerts as $a) {
            if ($a['rule_id'] === 'RBR-COMP-01') {
                $comp01 = $a;
            }
            if ($a['rule_id'] === 'RBR-DMG-01') {
                $dmg01 = $a;
            }
        }
        $this->assertNull($comp01, 'Alert RBR-COMP-01 harus sudah dihapus.');
        $this->assertNotNull($dmg01, 'Alert RBR-DMG-01 harus dihasilkan saat seluruh hero tim sekutu bertipe Physical.');
        $this->assertEquals('warning', $dmg01['severity']);
        $this->assertStringContainsString('Physical', $dmg01['message']);

        // Cari alert defisit Frontline (RBR-COMP-02)
        $comp02 = null;
        foreach ($allyAlerts as $a) {
            if ($a['rule_id'] === 'RBR-COMP-02') {
                $comp02 = $a;
                break;
            }
        }
        $this->assertNotNull($comp02, 'Alert RBR-COMP-02 harus dihasilkan saat tim tidak memiliki frontliner.');
        $this->assertEquals('critical', $comp02['severity']);
        $this->assertStringContainsString('Tidak ada frontliner', $comp02['message']);
    }

    /**
     * Test 7: Interpretasi kurva power spike dan komparasi antar tim
     */
    public function test_power_spike_interpretasi_dan_komparasi_antar_tim(): void
    {
        // Draft kosong harus menghasilkan "Belum ada data"
        $emptyResult = $this->service->evaluateDraft([], []);
        $this->assertEquals('Belum ada data', $emptyResult['power_spikes']['ally']['text']);
        $this->assertEquals('Belum ada data', $emptyResult['power_spikes']['enemy']['text']);
        $this->assertStringContainsString('Menunggu pemilihan hero', $emptyResult['power_spikes']['comparison']);

        // Draft dengan hero: Tigreal (Early), Harith (Mid), Beatrix (Late)
        $result = $this->service->evaluateDraft(
            allyTeam: ['Tigreal', 'Harith'],
            enemyTeam: ['Ling', 'Beatrix']
        );

        $this->assertArrayHasKey('power_spikes', $result);
        $this->assertNotEquals('Belum ada data', $result['power_spikes']['ally']['text']);
        $this->assertNotEquals('Belum ada data', $result['power_spikes']['enemy']['text']);
        $this->assertStringContainsString('Kesimpulan:', $result['power_spikes']['comparison']);
    }

    /**
     * Test 8: TeamDraftDnaService mengembalikan null bila tidak ada data match di database,
     * dan menormalkan alias kosong / 'Overall Meta' ke 'Alter Ego'
     */
    public function test_default_team_is_alter_ego_when_team_name_is_omitted_or_overall_meta(): void
    {
        $dnaService = app(\App\Services\TeamDraftDnaService::class);
        $this->assertEquals('Alter Ego', $dnaService->normalizeTeamName(null));
        $this->assertEquals('Alter Ego', $dnaService->normalizeTeamName('Overall Meta'));

        $resNull = $this->service->evaluateDraft();
        // Di environment unit test tanpa database match_games, team_dna jujur null (tanpa baseline palsu)
        $hasAlterEgoData = \Illuminate\Support\Facades\Schema::hasTable('match_datasets')
            && \App\Models\MatchDataset::where('team_1_name', 'like', '%Alter Ego%')
                ->orWhere('team_2_name', 'like', '%Alter Ego%')
                ->exists();

        if ($hasAlterEgoData) {
            $this->assertNotNull($resNull['team_dna']);
            $this->assertEquals('Alter Ego', $resNull['team_dna']['team_name']);
        } else {
            $this->assertNull($resNull['team_dna']);
        }
    }

    /**
     * Test 9: RBR Ringan (Draft Strategy Engine) menghasilkan 4 output terstruktur:
     * - draft_identity
     * - power_spike
     * - playstyle
     * - winning_condition
     */
    public function test_rbr_ringan_draft_strategy_engine_returns_4_structured_outputs(): void
    {
        // 1. Double Fighter
        $resFighter = $this->service->evaluateDraft(allyTeam: ['Paquito', 'Yu Zhong'], teamName: 'Alter Ego');
        $stratFighter = $resFighter['draft_strategy'];

        $this->assertArrayHasKey('draft_identity', $stratFighter);
        $this->assertArrayHasKey('power_spike', $stratFighter);
        $this->assertArrayHasKey('playstyle', $stratFighter);
        $this->assertArrayHasKey('winning_condition', $stratFighter);

        $this->assertEquals('Double Fighter / Bruiser', $stratFighter['draft_identity']);
        $this->assertEquals('Early-to-Mid (0–12m)', $stratFighter['power_spike']);
        $this->assertEquals('Pick-off / Ganking', $stratFighter['playstyle']);
        $this->assertStringContainsString('Wajib snowball', $stratFighter['winning_condition']);

        // 2. Marksman Late Scaling
        $resMm = $this->service->evaluateDraft(allyTeam: ['Claude', 'Tigreal'], teamName: 'Alter Ego');
        $stratMm = $resMm['draft_strategy'];
        $this->assertEquals('Marksman Late Scaling', $stratMm['draft_identity']);
        $this->assertEquals('Mid-to-Late (12+m)', $stratMm['power_spike']);
        $this->assertEquals('Teamfight / War', $stratMm['playstyle']);
        $this->assertStringContainsString('Goldlaner', $stratMm['winning_condition']);

        // 3. Pick-off / High Mobility
        $resAssa = $this->service->evaluateDraft(allyTeam: ['Ling', 'Tigreal'], teamName: 'Alter Ego');
        $stratAssa = $resAssa['draft_strategy'];
        $this->assertEquals('Pick-off / High Mobility', $stratAssa['draft_identity']);
        $this->assertEquals('Pick-off / Ganking', $stratAssa['playstyle']);
        $this->assertStringContainsString('vision semak river', $stratAssa['winning_condition']);
    }

    /**
     * Test 10: getSimilarMatches mengembalikan pertandingan historis turnamen dengan struktur lengkap
     */
    public function test_get_similar_matches_returns_matching_tournament_games(): void
    {
        $matches = $this->service->getSimilarMatches(['Paquito', 'Zhuxin'], 'Alter Ego', 2);
        $this->assertIsArray($matches);

        if (!empty($matches)) {
            $m = $matches[0];
            $this->assertArrayHasKey('team_1_name', $m);
            $this->assertArrayHasKey('team_2_name', $m);
            $this->assertArrayHasKey('stage', $m);
            $this->assertArrayHasKey('score', $m);
            $this->assertArrayHasKey('duration', $m);
            $this->assertArrayHasKey('team_picks', $m);
            $this->assertArrayHasKey('enemy_picks', $m);
            $this->assertArrayHasKey('matched_count', $m);
            $this->assertArrayHasKey('matched_label', $m);
            $this->assertArrayHasKey('status_label', $m);
        }
    }
}
