<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            FeatureSeeder::class,
            AboutSeeder::class,
            PortfolioCategorySeeder::class,
            PortfolioItemSeeder::class,
            SkillSeeder::class,
            ExperienceSeeder::class,
            ClientSeeder::class,
            BlogCategorySeeder::class,
            BlogPostSeeder::class,
            UserMessageSeeder::class,
            HomeHeroSeeder::class,
            HeroTypewriterSeeder::class,
            SiteCaptionSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
