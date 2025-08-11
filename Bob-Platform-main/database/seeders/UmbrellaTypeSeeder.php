<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UmbrellaType;

class UmbrellaTypeSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $umbrellaTypes = [
            [
                'name' => 'Modeli 1',
                'image' => null
            ],
            [
                'name' => 'Modeli 2',
                'image' => null
            ],
        ];

        foreach ($umbrellaTypes as $type) {
            UmbrellaType::create($type);
        }
    }
}
