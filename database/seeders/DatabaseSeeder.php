<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('ADMIN_NAME', 'Demo Administrator'),
                'phone' => env('ADMIN_PHONE', '01000000000'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin1234!')),
                'pin' => Hash::make(env('ADMIN_PIN', '1234')),
                'role' => 'admin',
                'is_verified' => true,
                'email_verified_at' => now(),
                'balance' => 0,
            ]
        );
    }
}
