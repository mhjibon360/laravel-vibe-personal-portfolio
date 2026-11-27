<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'icon' => 'fas fa-quote-left',
            'client_image' => null,
            'name' => fake()->name(),
            'designation' => fake()->jobTitle(),
            'comment' => fake()->paragraph(),
            'status' => true,
        ];
    }
}
