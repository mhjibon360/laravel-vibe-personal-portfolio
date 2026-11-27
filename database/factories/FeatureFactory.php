<?php

namespace Database\Factories;

use App\Models\Feature;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feature>
 */
class FeatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'icon' => fake()->randomElement(['fas fa-code', 'fas fa-laptop-code', 'fas fa-mobile-alt', 'fas fa-database']),
            'status' => true,
            'order' => fake()->numberBetween(1, 100),
        ];
    }
}
