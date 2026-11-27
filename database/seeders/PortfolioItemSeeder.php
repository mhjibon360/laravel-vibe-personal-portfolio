<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioItemSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('portfolio_categories')->count() === 0) {
            $this->call(PortfolioCategorySeeder::class);
        }

        $categoryIds = DB::table('portfolio_categories')->orderBy('id')->pluck('id')->all();
        $firstCategoryId = $categoryIds[0] ?? null;

        $webDesignId = DB::table('portfolio_categories')->where('category_slug', 'web-design')->value('id') ?? $firstCategoryId;
        $developmentId = DB::table('portfolio_categories')->where('category_slug', 'development')->value('id') ?? ($categoryIds[1] ?? $firstCategoryId);
        $brandingId = DB::table('portfolio_categories')->where('category_slug', 'branding')->value('id') ?? ($categoryIds[2] ?? $firstCategoryId);
        $photographyId = DB::table('portfolio_categories')->where('category_slug', 'photography')->value('id') ?? ($categoryIds[3] ?? $firstCategoryId);

        DB::table('portfolio_items')->insert([
            [
                'portfolio_categories_id' => $webDesignId,
                'title' => 'Corporate Website Redesign',
                'slug' => 'corporate-website-redesign',
                'image' => 'portfolio-items/corporate-website.jpg',
                'desc' => 'A responsive corporate website focused on clear messaging and lead generation.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'portfolio_categories_id' => $developmentId,
                'title' => 'Ecommerce Platform',
                'slug' => 'ecommerce-platform',
                'image' => 'portfolio-items/ecommerce-platform.jpg',
                'desc' => 'A full-featured ecommerce platform with product filters and secure checkout.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'portfolio_categories_id' => $brandingId,
                'title' => 'Brand Identity Kit',
                'slug' => 'brand-identity-kit',
                'image' => 'portfolio-items/brand-identity-kit.jpg',
                'desc' => 'A complete brand identity system with logo, typography, and usage guidelines.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'portfolio_categories_id' => $photographyId,
                'title' => 'Editorial Photo Series',
                'slug' => 'editorial-photo-series',
                'image' => 'portfolio-items/editorial-photo-series.jpg',
                'desc' => 'An editorial photography series for a lifestyle magazine campaign.',
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
