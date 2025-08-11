<?php

namespace Database\Seeders;

use Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ServiceTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        
        $sourceDirectory = base_path('database/seeders/images/services');

        // Destination directory in the storage path
        $destinationDirectory = 'services/images';

        // Get all files from the source directory
        $files = File::files($sourceDirectory);

        // Prepare an associative array for easier file lookup
        $fileArray = [];
        foreach ($files as $file) {
            $fileArray[$file->getFilename()] = $file->getRealPath();
        }

        DB::table('service_groups')->insert([
            ['name' => 'Facilities'],
            ['name' => 'Fun Things To Do'],
            ['name' => 'Reservation Policy'],
            ['name' => 'Landmarks'],
        ]);

        DB::table('services')->insert([
            ['name' => 'Parking', 'image' => $this->copyImage('parking.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
            ['name' => 'Restaurant', 'image' => $this->copyImage('restaurant.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
            ['name' => 'Room service', 'image' => $this->copyImage('room-service.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
            ['name' => 'Spa', 'image' => $this->copyImage('spa.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
            ['name' => 'Free Wifi', 'image' => $this->copyImage('free-wifi.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
            ['name' => 'Electric vehicle charging station', 'image' => $this->copyImage('electric-vehicle.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
            ['name' => 'Wheelchair accessible', 'image' => $this->copyImage('wheelchair-accesible.png', $fileArray, $destinationDirectory), 'group_id' => '1'],
        
            ['name' => 'Hiking', 'image' => $this->copyImage('hiking.png', $fileArray, $destinationDirectory), 'group_id' => '2'],
            ['name' => 'Walking tours', 'image' => $this->copyImage('walking-tours.png', $fileArray, $destinationDirectory), 'group_id' => '2'],
            ['name' => 'Bike tours', 'image' => $this->copyImage('bike-tours.png', $fileArray, $destinationDirectory), 'group_id' => '2'],
            ['name' => 'Tour or class about local culture', 'image' => $this->copyImage('tour-local-culture.png', $fileArray, $destinationDirectory), 'group_id' => '2'],
        
            ['name' => 'Free cancellation', 'image' => $this->copyImage('true-icon.png', $fileArray, $destinationDirectory), 'group_id' => '3'],
            ['name' => 'Book without credit card', 'image' => $this->copyImage('true-icon.png', $fileArray, $destinationDirectory), 'group_id' => '3'],
            ['name' => 'No prepayment', 'image' => $this->copyImage('true-icon.png', $fileArray, $destinationDirectory), 'group_id' => '3'],
        
            ['name' => 'Sandy beach', 'image' => $this->copyImage('sandy-beach.png', $fileArray, $destinationDirectory), 'group_id' => '4'],
            ['name' => 'Pebble beach', 'image' => $this->copyImage('pebble-beach.png', $fileArray, $destinationDirectory), 'group_id' => '4'],
        ]);
        
    }

    protected function copyImage($filename, $fileArray, $destinationDirectory)
    {
        if (isset($fileArray[$filename])) {
            $sourcePath = $fileArray[$filename];

            // Check if the source file exists
            if (File::exists($sourcePath)) {
                // Determine the storage disk based on the environment
                $disk = App::environment('local') ? 'local' : 'do'; // Use 'local' disk for local development

                // Set the destination path based on the disk
                $destinationPath = ($disk === 'local')
                    ? "public/{$destinationDirectory}/{$filename}" // Local path for storage
                    : "{$destinationDirectory}/{$filename}"; // Path for DigitalOcean Spaces

                // Save the file
                Storage::disk($disk)->put($destinationPath, File::get($sourcePath));

                // Return the path relative to storage
                return $disk === 'local'
                    ? basename($filename) // Return local storage path
                    : basename($filename); // For DigitalOcean, return just the file name
            } else {
                // Debugging: Output a message if the source file doesn't exist
                Log::warning("Source file does not exist: $sourcePath");
            }
        } else {
            // Debugging: Output a message if the file is not found in the array
            Log::warning("File not found in array: $filename");
        }

        return null;
    }
        
}
