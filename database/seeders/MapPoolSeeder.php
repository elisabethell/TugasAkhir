<?php

namespace Database\Seeders;

use App\Models\MapPool;
use Illuminate\Database\Seeder;

class MapPoolSeeder extends Seeder
{
    public function run(): void
    {
        $maps = [
            // 4 Map Aktif Patch Terkini
            [
                'name'        => 'Flying Cloud',
                'is_active'   => true,
                'description' => 'Zone speed boost di koridor Lord pit dan river crossing untuk rotasi cepat.',
            ],
            [
                'name'        => 'Healing Turtle',
                'is_active'   => true,
                'description' => 'Regenerasi HP & shield protektif di area pit Turtle.',
            ],
            [
                'name'        => 'Revealing Wisps',
                'is_active'   => true,
                'description' => 'Vision wisps mengungkap area river dan semak rotasi dari gank.',
            ],
            [
                'name'        => 'Golden Turret',
                'is_active'   => true,
                'description' => 'Bonus gold ekstra dan ketahanan pada outer lane turret.',
            ],

            // 4 Map Nonaktif / Arsip Historis
            [
                'name'        => 'Broken Walls',
                'is_active'   => false,
                'description' => 'Celah dinding terbuka di koridor buff jungle (rotasi arsip).',
            ],
            [
                'name'        => 'Dangerous Grass',
                'is_active'   => false,
                'description' => 'Ekspansi semak lebat untuk manuver ambush dan pick-off (rotasi arsip).',
            ],
            [
                'name'        => 'Expanding Rivers',
                'is_active'   => false,
                'description' => 'Akselerasi movement speed pada perlintasan sungai (rotasi arsip).',
            ],
            [
                'name'        => 'Standard Map',
                'is_active'   => false,
                'description' => 'Peta klasik Land of Dawn tanpa efek Annual Map Change (arsip Week 6).',
            ],
        ];

        foreach ($maps as $item) {
            MapPool::updateOrCreate(
                ['name' => $item['name']],
                [
                    'is_active'   => $item['is_active'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
