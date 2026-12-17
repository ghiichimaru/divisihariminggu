<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(
            ['key' => 'midtrans.server_key'],
            ['value' => (string) config('services.midtrans.server_key')],
        );
        Setting::firstOrCreate(
            ['key' => 'midtrans.client_key'],
            ['value' => (string) config('services.midtrans.client_key')],
        );
        Setting::firstOrCreate(
            ['key' => 'midtrans.is_production'],
            ['value' => config('services.midtrans.is_production', false) ? '1' : '0'],
        );
        Setting::firstOrCreate(
            ['key' => 'admin.username'],
            ['value' => env('ADMIN_USERNAME', 'admin')],
        );
        Setting::firstOrCreate(
            ['key' => 'admin.password'],
            ['value' => bcrypt(env('ADMIN_PASSWORD', 'admin123'))],
        );
    }
}
