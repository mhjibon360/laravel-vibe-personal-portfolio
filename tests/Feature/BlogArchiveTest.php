<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_details_renders_tag_links_and_category_link(): void
    {
        $category = BlogCategory::factory()->create();
        $blogPost = BlogPost::factory()->create([
            'category_id' => $category->id,
            'tags_name' => 'UI/UX Design, Laravel',
        ]);

        $response = $this->get(route('blog.details', $blogPost));

        $response->assertOk()
            ->assertSee('blog-tags', false)
            ->assertSee('blog-tag', false)
            ->assertSee(route('blog.tag', ['tag' => 'UI/UX Design']), false)
            ->assertSee(route('blog.category', $category), false);
    }

    public function test_tag_archive_lists_only_published_posts_with_exact_tag(): void
    {
        $matchingPost = BlogPost::factory()->create([
            'tags_name' => 'UI/UX Design, Laravel',
            'status' => true,
        ]);
        $caseInsensitivePost = BlogPost::factory()->create([
            'tags_name' => 'laravel',
            'status' => true,
        ]);
        $similarTagPost = BlogPost::factory()->create([
            'tags_name' => 'Laravel Jetstream',
            'status' => true,
        ]);
        $draftPost = BlogPost::factory()->create([
            'tags_name' => 'Laravel',
            'status' => false,
        ]);

        $response = $this->get(route('blog.tag', ['tag' => 'Laravel']));

        $response->assertOk()
            ->assertSee('Tag: Laravel')
            ->assertSee($matchingPost->title)
            ->assertSee($caseInsensitivePost->title)
            ->assertDontSee($similarTagPost->title)
            ->assertDontSee($draftPost->title);
    }

    public function test_category_archive_lists_only_published_posts_in_category(): void
    {
        $category = BlogCategory::factory()->create(['status' => true]);
        $post = BlogPost::factory()->create([
            'category_id' => $category->id,
            'status' => true,
        ]);
        $otherPost = BlogPost::factory()->create(['status' => true]);

        $response = $this->get(route('blog.category', $category));

        $response->assertOk()
            ->assertSee('Category: '.$category->category_name)
            ->assertSee($post->title)
            ->assertDontSee($otherPost->title);
    }

    public function test_inactive_category_archive_returns_404(): void
    {
        $category = BlogCategory::factory()->create(['status' => false]);

        $this->get(route('blog.category', $category))->assertNotFound();
    }
}
