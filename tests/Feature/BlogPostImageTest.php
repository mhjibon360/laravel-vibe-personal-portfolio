<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogPostImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_renders_image_upload_field(): void
    {
        $user = User::factory()->create();
        BlogCategory::factory()->create();

        $response = $this->actingAs($user)->get(route('blog-posts.create'));

        $response->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false)
            ->assertSee('Maximum size 2MB.');
    }

    public function test_stores_uploaded_image_with_new_blog_post(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = BlogCategory::factory()->create();

        $response = $this->actingAs($user)->post(route('blog-posts.store'), [
            'category_id' => $category->id,
            'title' => 'A New Post',
            'tags_name' => 'laravel,php',
            'description' => '<p>Blog body.</p>',
            'status' => 1,
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $blogPost = BlogPost::query()->where('title', 'A New Post')->firstOrFail();

        $response->assertRedirect(route('blog-posts.index'));
        $this->assertNotNull($blogPost->image);
        Storage::disk('public')->assertExists($blogPost->image);
        $this->assertDatabaseHas('blog_posts', [
            'id' => $blogPost->id,
            'image' => $blogPost->image,
        ]);
    }

    public function test_replaces_previous_image_on_update(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('blog-posts/old.jpg', 'old image');

        $user = User::factory()->create();
        $blogPost = BlogPost::factory()->create(['image' => 'blog-posts/old.jpg']);

        $response = $this->actingAs($user)->put(route('blog-posts.update', $blogPost), [
            'category_id' => $blogPost->category_id,
            'title' => 'Updated Post',
            'description' => '<p>Updated body.</p>',
            'status' => 1,
            'image' => UploadedFile::fake()->image('new.jpg'),
        ]);

        $blogPost->refresh();

        $response->assertRedirect(route('blog-posts.index'));
        $this->assertNotSame('blog-posts/old.jpg', $blogPost->image);
        Storage::disk('public')->assertExists($blogPost->image);
        Storage::disk('public')->assertMissing('blog-posts/old.jpg');
    }

    public function test_rejects_non_image_upload(): void
    {
        $user = User::factory()->create();
        $category = BlogCategory::factory()->create();

        $response = $this->actingAs($user)->post(route('blog-posts.store'), [
            'category_id' => $category->id,
            'title' => 'Rejected Post',
            'description' => '<p>Blog body.</p>',
            'status' => 1,
            'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('blog_posts', ['title' => 'Rejected Post']);
    }
}
