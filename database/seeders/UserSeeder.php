<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@codersiacommunity.com',
            'password' => Hash::make('password'),
            'first_name' => 'Admin',
            'last_name' => 'User',
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'username' => 'testuser',
            'email' => 'test@codersiacommunity.com',
            'password' => Hash::make('password'),
            'first_name' => 'Test',
            'last_name' => 'User',
            'role' => 'member',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
