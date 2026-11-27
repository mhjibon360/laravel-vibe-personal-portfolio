<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_name' => 'Vibe Portfolio',
            'site_tagline' => fake()->sentence(3),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'maintenance_mode' => false,
        ];
    }
}
