<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(GeneralSettingsSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(BusinessRoleSeeder::class);
        $this->call(BusinessSeeder::class);
        $this->call(ServiceTableSeeder::class);
        $this->call(LocationTableSeeder::class);
        $this->call(BeachTemplatesSeeder::class);
        $this->call(UmbrellaTypeSeeder::class);
        $this->call(BeachesTableSeeder::class);
        $this->call(BeachServiceSeeder::class);
        $this->call(ManualBeachSeeder::class);
        // $this->call(BeachDistributionZoneSeeder::class);
        $this->call(UsersSeeder::class);
        $this->call(NotificationsTemplateSeeder::class);
       
        
    }
}
