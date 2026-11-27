<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skills')->insert([
            [
                'skill_name' => 'Laravel',
                'slug' => 'laravel',
                'percentage' => 95,
                'color' => '#6777ef',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'skill_name' => 'PHP',
                'slug' => 'php',
                'percentage' => 90,
                'color' => '#63edca',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'skill_name' => 'JavaScript',
                'slug' => 'javascript',
                'percentage' => 85,
                'color' => '#ff9f43',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'skill_name' => 'Tailwind CSS',
                'slug' => 'tailwind-css',
                'percentage' => 80,
                'color' => '#38bdf8',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'skill_name' => 'MySQL',
                'slug' => 'mysql',
                'percentage' => 75,
                'color' => '#fc544b',
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
