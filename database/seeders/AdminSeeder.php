<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if admin user already exists
        $existingAdmin = User::where('email', 'admin@gmail.com')->first();

        if (!$existingAdmin) {
            User::create([
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'username' => 'superadmin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456'),
                'role_id' => 1, // Super admin role
                'is_verified' => 1,
                'is_active' => 1,
                'phone' => '+1234567890',
                'currency_id' => 1,
                'lang_code' => 'en',
                'currency_code' => 'ALL',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@gmail.com');
            $this->command->info('Password: 123456');
        } else {
            $this->command->info('Admin user already exists!');
        }
    }
}
