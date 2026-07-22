<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@company.co.tz'],
            [
                'name' => 'Site Administrator',
                'password' => bcrypt('admin1234'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Sensible default settings so the site isn't empty on first load.
        Setting::firstOrCreate(['key' => 'seo_title'], ['value' => [
            'en' => 'Leading Civil Engineering Company in Tanzania',
            'sw' => 'Kampuni Kiongozi ya Uhandisi wa Ujenzi Tanzania',
        ]]);

        Setting::firstOrCreate(['key' => 'whatsapp_number'], ['value' => '+255700000000']);
        Setting::firstOrCreate(['key' => 'contact_email'], ['value' => 'info@company.co.tz']);
    }
}
