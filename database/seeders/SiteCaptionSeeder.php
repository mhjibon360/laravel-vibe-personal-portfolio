<?php

namespace Database\Seeders;

use App\Models\SiteCaption;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteCaptionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteCaption::query()->updateOrCreate(
            ['id' => 1],
            [
                'portfolio_title' => 'My Portfolio',
                'portfolio_desc' => '<p>Explore some of my recent work and projects.</p>',
                'skill_title' => 'My Skills',
                'skill_desc' => '<p>Technologies and tools I work with.</p>',
                'skill_img' => null,
                'client_title' => 'My Clients',
                'client_desc' => '<p>What my clients say about working with me.</p>',
                'blog_title' => 'My Blog',
                'blog_desc' => '<p>Latest articles and insights.</p>',
                'contact_title' => 'Contact Me',
                'contact_desc' => '<p>Get in touch for collaborations or inquiries.</p>',
                'status' => true,
            ],
        );
    }
}
