<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BeachDistributionZone;
use App\Models\ManualBeach;
use App\Models\Umbrella;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Enums\UmbrellaStatus;

class BeachDistributionZoneSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // Iterate over beach IDs 1 to 10
        for ($beach_id = 1; $beach_id <= 10; $beach_id++) {
            // Fetch all manual beach zones for the current beach_id
            $manualBeaches = ManualBeach::where('beach_id', $beach_id)->get();

            // Check if manual beaches exist for the current beach_id
            if ($manualBeaches->isEmpty()) {
                Log::error("No manual beaches found for beach_id {$beach_id}");
                continue;
            }

            // Loop through each manual beach for this beach_id
            foreach ($manualBeaches as $manualBeach) {
                // Log manual beach info
                Log::info("ManualBeach found for beach_id {$beach_id}: Zone {$manualBeach->zone}, ID {$manualBeach->id}");

                // Distribution data
                $distribution = [
                    'beach_id' => $beach_id,
                    'manual_beach_id' => $manualBeach->id, // Link to the manual beach
                    'beach_template_id' => null, // Assuming no template in this case
                    'distributed_umbrellas' => json_encode([
                        'zone' => $manualBeach->zone,
                        'umbrellas' => rand(50, 150) // Random umbrella count
                    ]),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                // Create the BeachDistributionZone record
                $distributionZone = BeachDistributionZone::create($distribution);

                // Umbrella count for this zone
                $umbrellaCount = rand(50, 150);

                // Generate umbrellas for the current zone
                for ($j = 0; $j < $umbrellaCount; $j++) {
                    Umbrella::create([
                        'beach_id' => $beach_id,
                        'unique_number' => $this->generateUniqueNumber($beach_id),
                        'price' => 50, // Set a default price or pull from configuration if needed
                        'service_id' => null, 
                        'status' => UmbrellaStatus::AVAILABLE, // Or use a constant if defined
                        'distribution_zone_id' => $distributionZone->id,
                    ]);
                }
            }
        }
    }

    // Function to generate unique umbrella numbers within a beach
    public function generateUniqueNumber($beach_id)
    {
        $lastEntry = Umbrella::where('beach_id', $beach_id)->orderBy('unique_number', 'desc')->first();

        $newNumber = $lastEntry ? $lastEntry->unique_number + 1 : 1;

        return str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
