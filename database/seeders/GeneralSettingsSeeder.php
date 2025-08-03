<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSettingsSeeder extends Seeder
{
    public function run()
    {
        echo "Checking general settings...\n";

        // Check if general_settings table exists and has data
        $generalSetting = DB::table('general_settings')->first();

        if (!$generalSetting) {
            echo "Creating default general settings...\n";
            DB::table('general_settings')->insert([
                'id' => 1,
                'company_name' => 'BengaliC E-commerce',
                'logo' => 'uploads/settings/logo.png',
                'favicon' => 'uploads/settings/favicon.png',
                'email' => 'admin@bengalic.com',
                'phone' => '+880 1234567890',
                'address' => 'Dhaka, Bangladesh',
                'currency' => 'BDT',
                'currency_symbol' => '৳',
                'timezone' => 'Asia/Dhaka',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "✅ General settings created successfully!\n";
        } else {
            echo "Updating existing general settings...\n";
            DB::table('general_settings')->where('id', $generalSetting->id)->update([
                'logo' => 'uploads/settings/logo.png',
                'favicon' => 'uploads/settings/favicon.png',
                'updated_at' => now()
            ]);
            echo "✅ General settings updated successfully!\n";
        }

        echo "🎉 General settings seeding completed!\n";
    }
}
