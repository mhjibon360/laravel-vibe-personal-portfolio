<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('features')->insert([
            [
                'title' => 'Web Development',
                'description' => 'Building fast, secure, and scalable web applications with modern Laravel practices.',
                'icon' => 'fas fa-code',
                'status' => true,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'UI/UX Design',
                'description' => 'Crafting clean, responsive, and user-friendly interfaces for memorable digital experiences.',
                'icon' => 'fas fa-palette',
                'status' => true,
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'API Integration',
                'description' => 'Connecting applications with third-party services through reliable and well-documented APIs.',
                'icon' => 'fas fa-plug',
                'status' => true,
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Performance Optimization',
                'description' => 'Profiling queries, caching intelligently, and tuning applications for better performance.',
                'icon' => 'fas fa-gauge-high',
                'status' => false,
                'order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
