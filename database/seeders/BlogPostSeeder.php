<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogPostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = BlogCategory::query()->first();

        if (! $category) {
            $category = BlogCategory::query()->create([
                'category_name' => 'General',
                'status' => true,
            ]);
        }

        DB::table('blog_posts')->insert([
            [
                'category_id' => $category->id,
                'title' => 'Getting Started with Laravel',
                'slug' => 'getting-started-with-laravel',
                'tags_name' => 'laravel,php,backend',
                'description' => '<p>Laravel is a powerful PHP framework for building modern web applications. This post covers the basics to get you started quickly.</p>',
                'views_count' => 120,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $category->id,
                'title' => 'Building a Portfolio with Laravel',
                'slug' => 'building-a-portfolio-with-laravel',
                'tags_name' => 'portfolio,laravel,web',
                'description' => '<p>Learn how to build a clean and maintainable portfolio application using Laravel and best practices.</p>',
                'views_count' => 85,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
