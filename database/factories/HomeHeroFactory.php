<?php

namespace Database\Factories;

use App\Models\HomeHero;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomeHero>
 */
class HomeHeroFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'name' => fake()->name(),
            'details' => '<p>'.fake()->paragraphs(2, true).'</p>',
            'btn_text' => 'Hire Me',
            'btn_color' => '#6777ef',
            'btn_link' => '#contact',
        ];
    }
}
