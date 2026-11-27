<?php

namespace Database\Factories;

use App\Models\About;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<About>
 */
class AboutFactory extends Factory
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
            'subtitle' => fake()->sentence(4),
            'description_1' => fake()->paragraph(),
            'description_2' => fake()->paragraph(),
            'image' => null,
            'resume_file' => null,
            'button_text' => fake()->word(),
            'is_active' => true,
        ];
    }
}
