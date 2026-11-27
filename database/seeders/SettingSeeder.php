<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::query()->updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Vibe Portfolio',
                'site_tagline' => 'Personal Portfolio',
                'copyright_year' => (string) date('Y'),
                'robots' => 'index,follow',
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'maintenance_mode' => false,
            ],
        );
    }
}
