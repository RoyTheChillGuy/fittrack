<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Use firstOrCreate to avoid unique constraint errors when seeding multiple times
        // User::firstOrCreate(
        //     ['email' => 'admin@example.com'],
        //     ['name' => 'Admin', 'password' => Hash::make('password123')]
        // );

        // User::firstOrCreate(
        //     ['email' => 'roy@example.com'],
        //     ['name' => 'Roy Satya', 'password' => Hash::make('password123')]
        // );
        User::create([
            'name' => 'Trainer',
            'email' => 'trainer@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'trainer'
        ]);

        User::create([
            'name' => 'User 2',
            'email' => 'user2@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'user'
        ]);

    }
}
