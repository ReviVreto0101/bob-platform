<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Beach;
use App\Models\Zone;
use App\Models\BeachImage;
use App\Models\Umbrella;

class BeachesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sourceDirectory = base_path('database/seeders/images');

        // Destination directory in the DigitalOcean Spaces storage
        $destinationDirectory = 'beaches/images';

        // Get all files from the source directory
        $files = File::files($sourceDirectory);

        // Prepare an associative array for easier file lookup
        $fileArray = [];
        foreach ($files as $file) {
            $fileArray[$file->getFilename()] = $file->getRealPath();
        }

        DB::table('beaches')->insert([
            [
                'business_id' => 1,
                'name' => 'Ohana Beach Bar',
                'location' => 'Dhermi',
                'address' => 'Rruga e plazhit Dhermi, 9401',
                'description' => 'A beautiful sandy beach perfect for relaxation.',
                'type' => 'sandy',
                'build_type' => 'template',
                'status' => 'open',
                'open_time' => '08:00:00',
                'close_time' => '18:00:00',
                'umbrella_number' => 20,
                'umbrella_price' => 3500,
                'map_link' => 'https://maps.app.goo.gl/1frvbMgzqA2VCse89',
                'latitude' => '39.75879945326762',
                'longitude' => '19.97767346232824',
                'umbrella_type_id' => 1,
                'cover_image' => $this->copyImage('image1.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 2,
                'name' => 'Sun Ohana',
                'location' => 'Palase',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'Sun Marine Palase: A luxurious beachfront lounge bar in Vlora, Albania. Relax in style, savor handcrafted cocktails',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 4500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/2WeA8qSRUTfRy5vG8',
                'latitude' => '40.16037907620326',
                'longitude' => '19.59880581615973',
                'cover_image' => $this->copyImage('image2.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 3,
                'name' => 'Sun Palase',
                'location' => 'Palase',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'Sun Marine Palase: A luxurious beachfront lounge bar in Vlora, Albania. Relax in style, savor handcrafted cocktails',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 1500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/3yhfPsptMjSjiJk3A',
                'latitude' => '39.78042311511535',
                'longitude' => '20.00708566690966',
                'cover_image' => $this->copyImage('image3.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 4,
                'name' => 'Vlora Palase',
                'location' => 'Palase',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'Sun Marine Palase: A luxurious beachfront lounge bar in Vlora, Albania. Relax in style, savor handcrafted cocktails',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 2500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/BHGFdaDHsh4YJX3Z9',
                'latitude' => '40.15450503727389',
                'longitude' => '19.61243305746797',
                'cover_image' => $this->copyImage('image1.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 5,
                'name' => 'Vlora Palase',
                'location' => 'Palase',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'A unique shingle beach with stunning views.',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 3500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/h3C1iDvVT93xc5Hv5',
                'latitude' => '40.15869961755288',
                'longitude' => '19.60552499881618',
                'cover_image' => $this->copyImage('image2.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 6,
                'name' => 'Sun Vlora Palase',
                'location' => 'Ksamil',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'A unique shingle beach with stunning views.',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 7500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/MLd5wbqSjUiga8e1A',
                'latitude' => '39.76675616933903',
                'longitude' => '19.99438225965866',
                'cover_image' => $this->copyImage('image3.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 7,
                'name' => 'Ksamil Marine',
                'location' => 'Ksamil',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'A unique shingle beach with stunning views.',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 7500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/NM1c5u4PrDUs5Gca6',
                'latitude' => '40.15972312722356',
                'longitude' => '19.60053814841887',
                'cover_image' => $this->copyImage('image3.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 8,
                'name' => 'Palase Beach',
                'location' => 'Ksamil',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'A unique shingle beach with stunning views.',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 7500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/YEys1TmomvdW1o2fA',
                'latitude' => '39.75688012839355',
                'longitude' => '19.98091802401561',
                'cover_image' => $this->copyImage('image3.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 9,
                'name' => 'Pasqyrat',
                'location' => 'Ksamil',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'A unique shingle beach with stunning views.',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 30,
                'umbrella_price' => 7500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/YEys1TmomvdW1o2fA',
                'latitude' => '40.14370790052212',
                'longitude' => '19.63601328242318',
                'cover_image' => $this->copyImage('image3.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => 10,
                'name' => 'Bora Bora',
                'location' => 'Himare',
                'address' => 'Rruga e plazhit të Palasës, Vlorë 9401',
                'description' => 'A unique shingle beach with stunning views.',
                'type' => 'shingle',
                'build_type' => 'template',
                'status' => 'closed',
                'open_time' => '09:00:00',
                'close_time' => '17:00:00',
                'umbrella_number' => 300,
                'umbrella_price' => 7500,
                'umbrella_type_id' => 2,
                'map_link' => 'https://maps.app.goo.gl/zJwSYCLbk5KBdYTbA',
                'latitude' => '39.75420161276141',
                'longitude' => '19.97539709397765',
                'cover_image' => $this->copyImage('image3.png', $fileArray, $destinationDirectory),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $numZones = rand(2, 5);
        $beaches = Beach::all();
        foreach ($beaches as $beach) {
            for ($i = 1; $i <= 6; $i++) {
                $newImageName = 'carousel-img-' . $i . '.png';
                Log::info($newImageName);
                BeachImage::create([
                    'beach_id' => $beach->id,
                    'image' => $this->copyImage($newImageName, $fileArray, $destinationDirectory),
                ]);
            }
        }        
        foreach ($beaches as $beach){
            foreach (range(1, $numZones) as $zoneIndex) {
                $zone = Zone::create([
                    'beach_id' => $beach->id,
                    'name' => "Zone $zoneIndex",
                    'row_count' => rand(3, 10),
                    'column_count' => rand(3, 10),
                ]);

                foreach (range(1, $zone->row_count) as $row) {
                    foreach (range(1, $zone->column_count) as $column) {
                        Umbrella::create([
                            'beach_id' => $beach->id,
                            'zone_id' => $zone->id,
                            'unique_number' => $this->generateUniqueNumber($beach->id),
                            'price' => $beach->umbrella_price,
                            'row' => $row,
                            'column' => $column,
                            'status' => 'available',
                        ]);
                    }
                }
            }
        }
    }


    // protected function copyImage($filename, $fileArray, $destinationDirectory)
    // {
    //     if (isset($fileArray[$filename])) {
    //         $sourcePath = $fileArray[$filename];
    //         $destinationPath = $destinationDirectory . '/' . $filename;

    //         // Check if the source file exists
    //         if (File::exists($sourcePath)) {
    //             // Save the file in the public disk to make it accessible via URL
    //             Storage::disk('public')->put($destinationPath, File::get($sourcePath));

    //             // Return the relative path for storage
    //             return $destinationPath;
    //         } else {
    //             // Debugging: Output a message if the source file doesn't exist
    //             Log::warning("Source file does not exist: $sourcePath");
    //         }
    //     } else {
    //         // Debugging: Output a message if the file is not found in the array
    //         Log::warning("File not found in array: $filename");
    //     }

    //     return null;
    // }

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

    public function generateUniqueNumber($beach_id)
    {
        $lastEntry = Umbrella::where('beach_id', $beach_id)->orderBy('unique_number', 'desc')->first();

        $newNumber = $lastEntry ? $lastEntry->unique_number + 1 : 1;

        return str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
