<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('abouts')->insert([
            [
                'title' => 'About Me',
                'subtitle' => 'A passionate web developer building meaningful digital experiences.',
                'description_1' => 'I am a web developer who enjoys turning ideas into clean, reliable, and maintainable applications. I focus on strong foundations, thoughtful design, and a smooth experience for every user.',
                'description_2' => 'My work spans backend development, API integrations, and responsive interfaces. I am always learning new tools and improving the way I build software.',
                'image' => null,
                'resume_file' => null,
                'button_text' => 'Download Resume',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
