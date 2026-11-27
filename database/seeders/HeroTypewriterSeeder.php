<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HeroTypewriterSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('hero_typewriters')->insert(
            collect(['Web Developer', 'UI Designer', 'Freelancer'])
                ->map(fn (string $text): array => [
                    'text' => $text,
                    'slug' => Str::slug($text),
                    'status' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->all()
        );
    }
}
