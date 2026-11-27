<?php

namespace Database\Seeders;

use App\Models\HomeHero;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeHeroSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomeHero::query()->updateOrCreate(
            ['id' => 1],
            [
                'bg_image' => null,
                'title' => 'Hello, I am',
                'name' => 'John Doe',
                'details' => '<p>A passionate web developer creating modern and responsive web applications.</p>',
                'btn_text' => 'Hire Me',
                'btn_color' => '#6777ef',
                'btn_link' => '#contact',
            ],
        );
    }
}
