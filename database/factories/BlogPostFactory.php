<?php

namespace Database\Factories;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => BlogCategory::factory(),
            'title' => fake()->sentence(),
            'tags_name' => implode(',', fake()->words(3)),
            'description' => '<p>'.fake()->paragraphs(3, true).'</p>',
            'views_count' => fake()->numberBetween(0, 1000),
            'status' => true,
        ];
    }
}
