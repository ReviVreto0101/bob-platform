<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('general_settings')->insert([
            'site_name' => 'BOB',
            'cur_text' => 'ALL',
            'cur_sym' => 'L',
            'email_from' => 'bob.test@landmark.al',
            'email_template' => null,
            'sms_body' => null,
            'sms_from' => 'BOB',
            'base_color' => null,
            'secondary_color' => null,
            'mail_config' => json_encode([
                'name' => 'smtp',
                'host' => 'smtp.office365.com',
                'port' => '587',
                'enc' => 'STARTTLS',
                'username' => 'bob.test@landmark.al',
                'password' => env('MAIL_PASSWORD'),
            ]),
            'sms_config' => null,
            'en' => 1,
            'global_shortcodes' => null,
            'force_ssl' => 0,
            'maintenance_mode' => 0,
            'secure_password' => 0,
            'agree' => 1,
            'registration' => 1,
            'active_template' => 'basic',
            'system_info' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
