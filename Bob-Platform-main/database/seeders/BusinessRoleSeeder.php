<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('business_roles')->insert([
            ['name' => 'General Manager'],
            ['name' => 'Beach Manager'],
            ['name' => 'Main Manager'],
            
        ]);
    }
}
