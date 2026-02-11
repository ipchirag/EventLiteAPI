<?php

namespace Database\Seeders;

use App\Models\Event;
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
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Regular Users
        User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'jane@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Upcoming Events
        Event::updateOrCreate(
            ['title' => 'Laravel 12 Launch Party'],
            [
                'starts_at' => now()->addDays(10),
                'capacity' => 50,
                'seats_taken' => 0,
            ]
        );

        Event::updateOrCreate(
            ['title' => 'AI & Future Workshop'],
            [
                'starts_at' => now()->addDays(20),
                'capacity' => 20,
                'seats_taken' => 0,
            ]
        );
    }
}
