<?php

namespace App\Services;

use App\Models\Hero;
use Illuminate\Support\Facades\Schema;

/**
 * HeroArchetypeService
 *
 * Mengklasifikasikan hero MLBB secara otomatis (rule-based tanpa label manual)
 * berdasarkan 5 atribut kuantitatif Coach (Sustainability, Attack Power, Crowd Control,
 * Mobility, Lane Control), Role 1/Role 2, Laning, dan Specialty hero.
 *
 * Hasil klasifikasi dirancang agar transparan dan dapat direvisi/divalidasi oleh
 * Coach/Analis Tim Pro (Expert Judgment Calibration).
 */
class HeroArchetypeService
{
    public const COMBAT_ARCHETYPES = [
        'Burst / Nuker',
        'DPS',
        'DoT',
        'Glass Cannon',
        'Bruiser / Fighter',
        'Vanguard / Dive Tank',
        'Warden / Peel Tank',
        'Drain Tank',
        'Meat Shield / Sponge',
        'Evasion / Dodge Tank',
        'Support / Enchanter',
    ];

    public const TACTICAL_FUNCTIONS = [
        'Initiator',
        'Disabler / CC',
        'Support / Healer',
        'Pusher / Sieger',
        'Escape / Mobility',
        'Roamer / Ganker',
    ];

    protected CsvDataService $csvService;
    protected static ?array $catalogCache = null;

    public function __construct(CsvDataService $csvService)
    {
        $this->csvService = $csvService;
    }

    public static function clearCache(): void
    {
        self::$catalogCache = null;
    }

    /**
     * Mengklasifikasikan seluruh hero dari database (atau fallback CSV).
     *
     * @return array<string, array> Key: lowercase hero name
     */
    public function classifyAll(): array
    {
        if (self::$catalogCache !== null) {
            return self::$catalogCache;
        }

        $heroes = $this->loadHeroesWithStats();
        $results = [];

        foreach ($heroes as $hero) {
            $classified = $this->classifyHero($hero);
            $results[mb_strtolower(trim($classified['hero_name']))] = $classified;
        }

        self::$catalogCache = $results;
        return $results;
    }

    /**
     * Mencari klasifikasi archetype untuk satu nama hero.
     */
    public function classifyByName(string $heroName): ?array
    {
        $all = $this->classifyAll();
        $key = mb_strtolower(trim($heroName));
        if (isset($all[$key])) {
            return $all[$key];
        }

        $normTarget = preg_replace('/[^a-z0-9]/', '', str_replace('&', 'and', $key));
        foreach ($all as $item) {
            $normItem = preg_replace('/[^a-z0-9]/', '', str_replace('&', 'and', mb_strtolower($item['hero_name'])));
            if ($normItem === $normTarget) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Rule-Based Hero Archetype Classifier (murni berbasis aturan atribut + metadata, tanpa label manual).
     */
    public function classifyHero(object $hero): array
    {
        $name = trim((string) ($hero->hero_name ?? 'Unknown'));
        $role1 = trim((string) ($hero->role_1 ?? ($hero->primary_class ?? '')));
        $role2 = trim((string) ($hero->role_2 ?? ''));
        $classStr = strtolower(trim($role1 . ' ' . $role2 . ' ' . ($hero->class ?? '')));

        $lane1 = trim((string) ($hero->lane_1 ?? ''));
        $lane2 = trim((string) ($hero->lane_2 ?? ''));
        $laneStr = strtolower(trim($lane1 . ' ' . $lane2 . ' ' . ($hero->laning ?? '')));

        $sus = (int) ($hero->sustainability ?? 5);
        $atk = (int) ($hero->attack_power ?? 5);
        $cc = (int) ($hero->crowd_control ?? 5);
        $mob = (int) ($hero->mobility ?? 5);
        $laneCtrl = (int) ($hero->lane_control ?? 5);

        $specialties = $this->parseSpecialties($hero);
        $specLower = array_map('strtolower', $specialties);

        $hasSpec = function (array $needles) use ($specLower): bool {
            foreach ($specLower as $s) {
                foreach ($needles as $needle) {
                    if (str_contains($s, $needle)) {
                        return true;
                    }
                }
            }
            return false;
        };

        $isTankRole = str_contains($classStr, 'tank');
        $isFighterRole = str_contains($classStr, 'fighter');
        $isAssassinRole = str_contains($classStr, 'assassin');
        $isMageRole = str_contains($classStr, 'mage');
        $isMarksmanRole = str_contains($classStr, 'marksman');
        $isSupportRole = str_contains($classStr, 'support');

        $combatArchetypes = [];
        $tankSubtype = null;
        $tacticalFunctions = [];
        $reasons = [];

        // =========================================================================
        // 1. TANK / DURABLE SUB-ARCHETYPES (Tank Role atau Non-Fighter/Marksman Sus >= 7)
        // =========================================================================
        $isPureTankProfile = $isTankRole || ($sus >= 7 && !$isFighterRole && !$isMarksmanRole && $atk <= 5);
        if ($isPureTankProfile) {
            if ($sus >= 7 && $hasSpec(['regen'])) {
                $tankSubtype = 'Drain Tank';
                $combatArchetypes[] = 'Drain Tank';
                $reasons[] = "Drain Tank (Sus={$sus} >= 7 & Specialty Regen)";
            } elseif ($sus >= 6 && $mob >= 7 && ($hasSpec(['guard', 'chase']) || $isTankRole)) {
                $tankSubtype = 'Evasion / Dodge Tank';
                $combatArchetypes[] = 'Evasion / Dodge Tank';
                $reasons[] = "Evasion Tank (Sus={$sus}, Mob={$mob} >= 7)";
            } elseif ($cc >= 7 && ($hasSpec(['initiator', 'charge']) || $atk <= 3)) {
                $tankSubtype = 'Vanguard / Dive Tank';
                $combatArchetypes[] = 'Vanguard / Dive Tank';
                $reasons[] = "Vanguard / Dive Tank (Sus={$sus}, CC={$cc} >= 7, Initiator/Charge)";
            } elseif ($hasSpec(['guard', 'support']) || ($cc >= 5 && $mob <= 4 && !$hasSpec(['initiator']))) {
                $tankSubtype = 'Warden / Peel Tank';
                $combatArchetypes[] = 'Warden / Peel Tank';
                $reasons[] = "Warden / Peel Tank (Sus={$sus}, CC={$cc}, Mob={$mob} <= 4)";
            } elseif ($sus >= 7 && $atk <= 4) {
                $tankSubtype = 'Meat Shield / Sponge';
                $combatArchetypes[] = 'Meat Shield / Sponge';
                $reasons[] = "Meat Shield / Sponge (Sus={$sus} >= 7, Atk={$atk} <= 4)";
            }
        }

        // =========================================================================
        // 2. DAMAGE & COMBAT ARCHETYPES
        // =========================================================================
        // a. Bruiser / Fighter: keseimbangan damage & durability (Fighter atau Tank-Fighter)
        if (($isFighterRole && $sus >= 5 && $atk >= 5) || (!$isAssassinRole && !$isMarksmanRole && !$isMageRole && $sus >= 5 && $sus <= 8 && $atk >= 6)) {
            $combatArchetypes[] = 'Bruiser / Fighter';
            $reasons[] = "Bruiser (Sus={$sus}, Atk={$atk})";
        }

        // b. Glass Cannon: damage tinggi (Atk >= 7) dengan ketahanan rendah (Sus <= 4)
        if ($atk >= 7 && $sus <= 4) {
            $combatArchetypes[] = 'Glass Cannon';
            $reasons[] = "Glass Cannon (Atk={$atk} >= 7, Sus={$sus} <= 4)";
        }

        // c. Burst / Nuker: spesialisasi burst/finisher atau burst Mage/Assassin
        if ($hasSpec(['burst', 'finisher']) || (($isAssassinRole || ($isMageRole && !$isMarksmanRole)) && $atk >= 7 && !$hasSpec(['poke']))) {
            $combatArchetypes[] = 'Burst / Nuker';
            $reasons[] = "Burst / Nuker (Atk={$atk}, Burst/Finisher)";
        }

        // d. DPS: Marksman atau Attack Power tinggi berbasis serangan berkelanjutan
        if ($isMarksmanRole || ($atk >= 7 && !$hasSpec(['burst']) && !$isMageRole && !$isAssassinRole)) {
            $combatArchetypes[] = 'DPS';
            $reasons[] = "DPS (Marksman / Sustained Atk={$atk})";
        }

        // e. DoT (Damage Over Time / Poke & Magic Burn): Poke atau Magic Damage berkelanjutan
        if ($hasSpec(['poke', 'magic damage', 'mixed damage']) && ($atk >= 6 || $isMageRole || $isMarksmanRole)) {
            $combatArchetypes[] = 'DoT';
            $reasons[] = "DoT / Poke (Specialty Poke/Magic Damage, Atk={$atk})";
        }

        // f. Support / Enchanter (jika dominan Support & Attack rendah/sedang)
        if ($isSupportRole && $atk <= 6 && empty($combatArchetypes)) {
            $combatArchetypes[] = 'Support / Enchanter';
            $reasons[] = "Support / Enchanter (Role Support, Atk={$atk})";
        }

        // Fallback jika belum masuk kategori kombat apa pun
        if (empty($combatArchetypes)) {
            if ($sus >= 7) {
                $combatArchetypes[] = 'Meat Shield / Sponge';
                $reasons[] = "Fallback Tank Durable (Sus={$sus})";
            } elseif ($atk >= 6) {
                $combatArchetypes[] = 'Burst / Nuker';
                $reasons[] = "Fallback Damage Dealer (Atk={$atk})";
            } else {
                $combatArchetypes[] = 'Support / Enchanter';
                $reasons[] = "Fallback Utility (Sus={$sus}, Atk={$atk})";
            }
        }

        $combatArchetypes = array_values(array_unique($combatArchetypes));

        // =========================================================================
        // 3. TEAM & TACTICAL FUNCTIONS
        // =========================================================================
        if ($hasSpec(['initiator', 'charge']) || ($cc >= 8 && $sus >= 6)) {
            $tacticalFunctions[] = 'Initiator';
            $reasons[] = "Initiator (CC={$cc}, Sus={$sus}, Initiator/Charge)";
        }

        if ($cc >= 7 || ($cc >= 5 && $hasSpec(['crowd control', 'control']))) {
            $tacticalFunctions[] = 'Disabler / CC';
            $reasons[] = "Disabler / CC (CC={$cc})";
        }

        if ($isSupportRole || ($hasSpec(['support']) && $atk <= 6)) {
            $tacticalFunctions[] = 'Support / Healer';
            $reasons[] = "Support / Healer (Role/Spec Support, Atk={$atk} <= 6)";
        }

        if ($laneCtrl >= 7 || $hasSpec(['push'])) {
            $tacticalFunctions[] = 'Pusher / Sieger';
            $reasons[] = "Pusher / Sieger (LaneControl={$laneCtrl})";
        }

        if ($mob >= 7 || ($mob >= 6 && $hasSpec(['chase']))) {
            $tacticalFunctions[] = 'Escape / Mobility';
            $reasons[] = "Escape / Mobility (Mob={$mob})";
        }

        if (str_contains($laneStr, 'roam') && ($cc >= 5 || $mob >= 6 || $isSupportRole)) {
            $tacticalFunctions[] = 'Roamer / Ganker';
            $reasons[] = "Roamer / Ganker (Roam Lane, CC={$cc}/Mob={$mob})";
        }

        $tacticalFunctions = array_values(array_unique($tacticalFunctions));

        // =========================================================================
        // 4. FORMAT RINGKAS ALA COACH (e.g. "Bruiser (CC)", "Burst / Glass Cannon (Mobility)")
        // =========================================================================
        $primaryArchetype = $combatArchetypes[0];
        $coachCombatShort = array_slice(array_map([$this, 'shortenCombatLabel'], $combatArchetypes), 0, 2);
        $coachTacticalShort = array_slice(array_map([$this, 'shortenTacticalLabel'], $tacticalFunctions), 0, 2);

        $coachLabel = implode(' / ', $coachCombatShort);
        if (!empty($coachTacticalShort)) {
            $coachLabel .= ' (' . implode(', ', $coachTacticalShort) . ')';
        }

        return [
            'hero_name'          => $name,
            'role_1'             => $role1 !== '' ? $role1 : ($hero->primary_class ?? 'Hero'),
            'role_2'             => ($role2 !== '' && strtoupper($role2) !== 'N/A') ? $role2 : null,
            'lane_1'             => $lane1 !== '' ? $lane1 : null,
            'lane_2'             => ($lane2 !== '' && strtoupper($lane2) !== 'N/A') ? $lane2 : null,
            'stats'              => [
                'sustainability' => $sus,
                'attack_power'   => $atk,
                'crowd_control'  => $cc,
                'mobility'       => $mob,
                'lane_control'   => $laneCtrl,
            ],
            'specialties'        => $specialties,
            'primary_archetype'  => $primaryArchetype,
            'tank_archetype'     => $tankSubtype,
            'combat_archetypes'  => $combatArchetypes,
            'tactical_functions' => $tacticalFunctions,
            'coach_label'        => $coachLabel,
            'rule_reasons'       => $reasons,
            'classification_src' => 'rule_based_auto',
        ];
    }

    /**
     * Memuat daftar hero beserta 5 atribut Coach dari tabel heroes (prioritas) atau CSV.
     */
    protected function loadHeroesWithStats(): array
    {
        try {
            if (Schema::hasTable('heroes')) {
                $dbHeroes = Hero::orderBy('hero_name')->get();
                if ($dbHeroes->isNotEmpty()) {
                    return $dbHeroes->all();
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke CSV jika DB tidak tersedia
        }

        return $this->csvService->getHeroes()->sortBy('hero_name')->values()->all();
    }

    protected function parseSpecialties(object $hero): array
    {
        if (isset($hero->specialties) && is_array($hero->specialties)) {
            return array_values(array_filter(array_map('trim', $hero->specialties)));
        }

        $raw = $hero->specialty ?? [];
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }

        $clean = str_replace(['[', ']', "'", '"', '(', ')'], '', (string) $raw);
        $parts = preg_split('/[,•]/', $clean) ?: [];
        return array_values(array_filter(array_map('trim', $parts)));
    }

    protected function shortenCombatLabel(string $label): string
    {
        return match ($label) {
            'Burst / Nuker'        => 'Burst',
            'Bruiser / Fighter'    => 'Bruiser',
            'Vanguard / Dive Tank' => 'Dive Tank',
            'Warden / Peel Tank'   => 'Peel Tank',
            'Drain Tank'           => 'Drain',
            'Meat Shield / Sponge' => 'Meat Shield',
            'Evasion / Dodge Tank' => 'Evasion Tank',
            'Support / Enchanter'  => 'Support',
            default                => $label,
        };
    }

    protected function shortenTacticalLabel(string $label): string
    {
        return match ($label) {
            'Disabler / CC'     => 'CC',
            'Escape / Mobility' => 'Mobility',
            'Pusher / Sieger'   => 'Pusher',
            'Support / Healer'  => 'Healer',
            'Roamer / Ganker'   => 'Roamer',
            default             => $label,
        };
    }
}
