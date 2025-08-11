<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManualBeach;
use Carbon\Carbon;

use Illuminate\Support\Facades\Log;

class ManualBeachSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        for ($beach_id = 1; $beach_id <= 10; $beach_id++) {
            $manualBeaches = [
                [
                    'beach_id' => $beach_id,
                    'zone' => 'Zone 1',
                    'columns' => 8,
                    'umbrellas_per_row' => 10,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'beach_id' => $beach_id,
                    'zone' => 'Zone 2',
                    'columns' => 4,
                    'umbrellas_per_row' => 7,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'beach_id' => $beach_id,
                    'zone' => 'Zone 3',
                    'columns' => 10,
                    'umbrellas_per_row' => 10,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            ];

            // Insert each manual beach entry and log the action
            foreach ($manualBeaches as $manualBeach) {
                ManualBeach::create($manualBeach);
                Log::info("Inserted Manual Beach: ", $manualBeach); // Log inserted data
            }
        }
    }
}