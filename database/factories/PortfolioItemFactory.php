<?php

namespace Database\Factories;

use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PortfolioItem>
 */
class PortfolioItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'portfolio_categories_id' => PortfolioCategory::factory(),
            'title' => fake()->unique()->words(3, true),
            'image' => 'portfolio-items/sample.jpg',
            'desc' => fake()->paragraph(),
            'status' => true,
        ];
    }
}
