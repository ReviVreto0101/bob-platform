<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeachTemplatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('beach_templates')->insert([
            [
                'name' => '2 Zona',
                'zones' => 2,
                'image' => '/assets/images/two_zone.png', 
                'template_structure' => json_encode([
                    ['zone' => 1, 'row' => 1, 'column' => 1],
                    ['zone' => 2, 'row' => 1, 'column' => 1]
                ]),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => '3 Zona',
                'zones' => 3,
                'image' => '/assets/images/three_zone.png', 
                'template_structure' => json_encode([
                    ['zone' => 1, 'row' => 1, 'column' => 1],
                    ['zone' => 2, 'row' => 1, 'column' => 1],
                    ['zone' => 3, 'row' => 1, 'column' => 1]
                ]),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => '4 Zona',
                'zones' => 4,
                'image' => '/assets/images/four_zone.png', 
                'template_structure' => json_encode([
                    ['zone' => 1, 'row' => 1, 'column' => 1],
                    ['zone' => 2, 'row' => 1, 'column' => 1],
                    ['zone' => 3, 'row' => 1, 'column' => 1],
                    ['zone' => 4, 'row' => 1, 'column' => 1, 'colspan' => 3] // Zone 4 spans all 3 columns in the second row
                ]),
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
