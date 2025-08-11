<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['slug' => 'admin', 'name' => 'Admin', 'permissions' => '{".token":true,"admin.dashboard.dashboard":true,"admin.users.all":true,"admin.users.edit":true,"admin.users.update":true,"admin.users.remove":true,"admin.roles.all":true,"admin.roles.create":true,"admin.roles.store":true,"admin.roles.edit":true,"admin.roles.update":true,"admin.roles.remove":true,"admin.umbrellas.all":true,"admin.umbrellas.create":true,"admin.umbrellas.store":true,"admin.umbrellas.show":true,"admin.umbrellas.edit":true,"admin.umbrellas.update":true,"admin.umbrellas.destroy":true,"admin.services.all":true,"admin.services.create":true,"admin.services.store":true,"admin.services.show":true,"admin.services.edit":true,"admin.services.update":true,"admin.services.destroy":true,"admin.applications.all":true,"admin.applications.create":true,"admin.applications.store":true,"admin.applications.show":true,"admin.applications.edit":true,"admin.applications.update":true,"admin.applications.destroy":false,"admin.businesses.all":true,"admin.businesses.create":true,"admin.businesses.store":true,"admin.businesses.show":true,"admin.businesses.edit":true,"admin.businesses.update":true,"admin.businesses.destroy":true,"admin.users.create":true,"admin.users.store":true,"admin.applications.remove":true,"admin.languages.all":true}'],

            ['slug' => 'user', 'name' => 'User', 'permissions' => '{".token":true,"user.profile":true,"user.update":true,"user.favorites":true,"user.faq":true,"user.myreservation":true,"user.myevaluation":true}'],
            
            ['slug' => 'business', 'name' => 'Business', 'permissions' => '{".token":true,"business.home":true,"business.reservations":true,"business.cashbox":true,"business.statistics":true,"business.staff":true,"business.business":true,"business.beachBar":true,"business.saveBeachBar":true,"business.beaches.create":true,"business.beaches.handleStep":true,"business.beaches.edit":true,"business.beaches.update":true,"business.staff.add":true,"business.staff.create":true,"business.staff.edit":true,"business.staff.update":true,"business.staff.remove":true,"business.profile.index":true,"business.profile.update":true,"business.profile.password":true,"business.profile.password.update":true,"business.business.update":true}'],

        ]);
    }
}
