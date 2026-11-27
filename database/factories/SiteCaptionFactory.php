<?php

namespace Database\Factories;

use App\Models\SiteCaption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteCaption>
 */
class SiteCaptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'portfolio_title' => 'My Portfolio',
            'portfolio_desc' => '<p>'.fake()->paragraph().'</p>',
            'skill_title' => 'My Skills',
            'skill_desc' => '<p>'.fake()->paragraph().'</p>',
            'client_title' => 'My Clients',
            'client_desc' => '<p>'.fake()->paragraph().'</p>',
            'blog_title' => 'My Blog',
            'blog_desc' => '<p>'.fake()->paragraph().'</p>',
            'contact_title' => 'Contact Me',
            'contact_desc' => '<p>'.fake()->paragraph().'</p>',
            'status' => true,
        ];
    }
}
