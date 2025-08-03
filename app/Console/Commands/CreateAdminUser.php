<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {email?} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->argument('email') ?: $this->ask('Enter admin email');
        $password = $this->argument('password') ?: $this->secret('Enter admin password');

        // Check if user already exists
        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            $this->error('User with this email already exists!');
            return 1;
        }

        // Create admin user
        $user = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'username' => str_replace('@', '_', str_replace('.', '_', $email)),
            'email' => $email,
            'password' => Hash::make($password),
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

        $this->info('Admin user created successfully!');
        $this->info("Email: {$email}");
        $this->info("User ID: {$user->id}");

        return 0;
    }
}
