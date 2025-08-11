<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('businesses')->insert([
            [
                'user_id' => 3, // Replace with actual user_id
                'name' => 'Ohana Beach Bar',
                'email' => 'contact1@example.com',
                'phone' => '123-456-7890',
                'logo' => 'logo1.png',
                'location' => 'Dhermi',
            ],
            [
                'user_id' => 4, // Replace with actual user_id
                'name' => 'Sun Marine Palase',
                'email' => 'contact2@example.com',
                'phone' => '234-567-8901',
                'logo' => 'logo2.png',
                'location' => 'Palase',
            ],
            [
                'user_id' => 5, // Replace with actual user_id
                'name' => 'Whisky',
                'email' => 'contact3@example.com',
                'phone' => '345-678-9012',
                'logo' => 'logo3.png',
                'location' => 'Palase',
            ],
            [
                'user_id' => 6, // Replace with actual user_id
                'name' => 'Ohana Beach Bar',
                'email' => 'contact4@example.com',
                'phone' => '456-789-0123',
                'logo' => 'logo4.png',
                'location' => 'Dhermi',
            ],
            [
                'user_id' => 7, // Replace with actual user_id
                'name' => 'Sun Marine Palase',
                'email' => 'contact2@example.com',
                'phone' => '234-567-8901',
                'logo' => 'logo2.png',
                'location' => 'Palase',
            ],
            [
                'user_id' => 8, // Replace with actual user_id
                'name' => 'Whisky',
                'email' => 'contact3@example.com',
                'phone' => '345-678-9012',
                'logo' => 'logo3.png',
                'location' => 'Palase',
            ],
            [
                'user_id' => 10, // Replace with actual user_id
                'name' => 'Whisky',
                'email' => 'contact9@example.com',
                'phone' => '345-678-9012',
                'logo' => 'logo3.png',
                'location' => 'Ksamil',
            ],
            [
                'user_id' => 11, // Replace with actual user_id
                'name' => 'Whisky',
                'email' => 'contact9@example.com',
                'phone' => '345-678-9012',
                'logo' => 'logo3.png',
                'location' => 'Ksamil',
            ],
            [
                'user_id' => 12, // Replace with actual user_id
                'name' => 'Whisky',
                'email' => 'contact9@example.com',
                'phone' => '345-678-9012',
                'logo' => 'logo3.png',
                'location' => 'Ksamil',
            ],
            [
                'user_id' => 9, // Replace with actual user_id
                'name' => 'Whisky',
                'email' => 'test@example.com',
                'phone' => '345-678-9012',
                'logo' => 'logo3.png',
                'location' => 'Ksamil',
            ],
        ]);
    }
}
