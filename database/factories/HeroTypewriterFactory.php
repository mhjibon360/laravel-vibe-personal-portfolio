<?php

namespace Database\Factories;

use App\Models\HeroTypewriter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroTypewriter>
 */
class HeroTypewriterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'text' => fake()->words(3, true),
            'status' => true,
        ];
    }
}
