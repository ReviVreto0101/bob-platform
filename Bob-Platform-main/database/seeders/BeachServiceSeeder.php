<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeachServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beachServices = [
            ['beach_id' => 1, 'service_id' => 1],
            ['beach_id' => 1, 'service_id' => 2],
            ['beach_id' => 1, 'service_id' => 4],
            ['beach_id' => 1, 'service_id' => 5],
            ['beach_id' => 2, 'service_id' => 1],
            ['beach_id' => 2, 'service_id' => 3],
            ['beach_id' => 3, 'service_id' => 2],
            ['beach_id' => 3, 'service_id' => 3],
            ['beach_id' => 4, 'service_id' => 3],
            ['beach_id' => 4, 'service_id' => 4],
            ['beach_id' => 5, 'service_id' => 2],
            ['beach_id' => 5, 'service_id' => 3],
            ['beach_id' => 6, 'service_id' => 4],
            ['beach_id' => 6, 'service_id' => 5],
            // Add more records as needed
        ];

        // Insert data into the pivot table
        DB::table('beach_services')->insert($beachServices);
    }
}
