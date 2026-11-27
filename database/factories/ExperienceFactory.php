<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profile' => null,
            'title' => fake()->sentence(3),
            'description' => '<p>'.fake()->paragraph().'</p>',
            'phone_icon' => 'fas fa-phone',
            'phone_number' => fake()->phoneNumber(),
            'email_icon' => 'fas fa-envelope',
            'email_address' => fake()->safeEmail(),
        ];
    }
}
