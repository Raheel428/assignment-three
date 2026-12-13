<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Reuse the demo records when seeding again to avoid duplicates.
        $alex = User::firstOrCreate(
            ['email' => 'alex@example.test'],
            [
                'username' => 'alexdemo',
                'password' => 'DemoPass!2026',
            ]
        );

        $sam = User::firstOrCreate(
            ['email' => 'sam@example.test'],
            [
                'username' => 'samdemo',
                'password' => 'DemoPass!2026',
            ]
        );

        $alex->projects()->firstOrCreate(
            ['title' => 'Community Website'],
            [
                'start_date' => '2026-11-01',
                'end_date' => '2026-12-15',
                'short_description' => 'A website for sharing local news and events.',
                'phase' => 'development',
            ]
        );

        $sam->projects()->firstOrCreate(
            ['title' => 'Stock Tracker'],
            [
                'start_date' => '2026-11-05',
                'end_date' => '2026-12-20',
                'short_description' => 'A tool for recording products and monitoring stock levels.',
                'phase' => 'design',
            ]
        );
    }
}
