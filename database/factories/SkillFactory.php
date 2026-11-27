<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'skill_name' => fake()->unique()->words(2, true),
            'percentage' => fake()->numberBetween(1, 100),
            'color' => fake()->randomElement(['#6777ef', '#63edca', '#ff9f43', '#fc544b']),
            'status' => true,
        ];
    }
}
