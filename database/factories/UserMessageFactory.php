<?php

namespace Database\Factories;

use App\Models\UserMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserMessage>
 */
class UserMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'subject' => fake()->sentence(),
            'message' => fake()->paragraphs(2, true),
            'status' => fake()->boolean(),
        ];
    }
}
