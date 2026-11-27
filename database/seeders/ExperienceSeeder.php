<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperienceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('experiences')->insert([
            [
                'profile' => null,
                'title' => 'Experience',
                'description' => '<p>I have hands-on experience building modern web applications with Laravel, PHP, and frontend technologies. I enjoy solving real-world problems and delivering clean, maintainable solutions.</p>',
                'phone_icon' => 'fas fa-phone',
                'phone_number' => '+880 1234 567890',
                'email_icon' => 'fas fa-envelope',
                'email_address' => 'hello@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
