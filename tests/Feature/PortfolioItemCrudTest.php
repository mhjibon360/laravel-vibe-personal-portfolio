<?php

namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioItemCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_portfolio_items_index(): void
    {
        $response = $this->get(route('portfolio-items.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_displays_portfolio_items_with_category(): void
    {
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create(['title' => 'Corporate Site']);

        $response = $this->actingAs($user)->get(route('portfolio-items.index'));

        $response->assertOk()
            ->assertSee('Corporate Site')
            ->assertSee($portfolioItem->slug)
            ->assertSee($portfolioItem->portfolioCategory->category_name);
    }

    public function test_create_form_does_not_offer_slug_field(): void
    {
        $user = User::factory()->create();
        $portfolioCategory = PortfolioCategory::factory()->create(['category_name' => 'Web Design']);

        $response = $this->actingAs($user)->get(route('portfolio-items.create'));

        $response->assertOk()
            ->assertSee('Create Portfolio Item')
            ->assertSee('Web Design')
            ->assertDontSee('name="slug"', false);
    }

    public function test_edit_form_offers_editable_slug(): void
    {
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create();

        $response = $this->actingAs($user)->get(route('portfolio-items.edit', $portfolioItem));

        $response->assertOk()
            ->assertSee('name="slug"', false)
            ->assertSee($portfolioItem->slug);
    }

    public function test_show_displays_portfolio_item_details(): void
    {
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create([
            'title' => 'Editorial Work',
            'desc' => 'A detailed editorial project.',
        ]);

        $response = $this->actingAs($user)->get(route('portfolio-items.show', $portfolioItem));

        $response->assertOk()
            ->assertSee('Editorial Work')
            ->assertSee($portfolioItem->slug)
            ->assertSee('A detailed editorial project.');
    }

    public function test_empty_payload_reports_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('portfolio-items.store'), []);

        $response->assertSessionHasErrors([
            'portfolio_categories_id' => 'The portfolio categories id field is required.',
            'title' => 'The title field is required.',
            'image' => 'The image field is required.',
            'desc' => 'The desc field is required.',
        ]);

        $this->assertDatabaseCount('portfolio_items', 0);
    }

    public function test_valid_payload_creates_item_with_generated_slug_and_stored_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $portfolioCategory = PortfolioCategory::factory()->create();

        $response = $this->actingAs($user)->post(route('portfolio-items.store'), [
            'portfolio_categories_id' => $portfolioCategory->id,
            'title' => 'My New Project',
            'image' => UploadedFile::fake()->image('cover.jpg'),
            'desc' => 'A short description.',
            'status' => 1,
        ]);

        $response->assertRedirect(route('portfolio-items.index'))
            ->assertSessionHas('toastr');

        $portfolioItem = PortfolioItem::query()->firstOrFail();

        $this->assertSame($portfolioCategory->id, $portfolioItem->portfolio_categories_id);
        $this->assertSame('My New Project', $portfolioItem->title);
        $this->assertSame('my-new-project', $portfolioItem->slug);
        $this->assertSame('A short description.', $portfolioItem->desc);
        $this->assertTrue($portfolioItem->status);
        Storage::disk('public')->assertExists($portfolioItem->image);
    }

    public function test_same_title_creates_unique_slugs(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $portfolioCategory = PortfolioCategory::factory()->create();

        $this->actingAs($user)->post(route('portfolio-items.store'), [
            'portfolio_categories_id' => $portfolioCategory->id,
            'title' => 'Same Project',
            'image' => UploadedFile::fake()->image('first.jpg'),
            'desc' => 'First item.',
            'status' => 1,
        ])->assertRedirect(route('portfolio-items.index'));

        $this->actingAs($user)->post(route('portfolio-items.store'), [
            'portfolio_categories_id' => $portfolioCategory->id,
            'title' => 'Same Project',
            'image' => UploadedFile::fake()->image('second.jpg'),
            'desc' => 'Second item.',
            'status' => 1,
        ])->assertRedirect(route('portfolio-items.index'));

        $this->assertSame(
            ['same-project', 'same-project-1'],
            PortfolioItem::query()->orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_store_rejects_a_category_that_does_not_exist(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('portfolio-items.store'), [
            'portfolio_categories_id' => 999999,
            'title' => 'Orphan Item',
            'image' => UploadedFile::fake()->image('cover.jpg'),
            'desc' => 'A description.',
            'status' => 1,
        ]);

        $response->assertSessionHasErrors('portfolio_categories_id');

        $this->assertDatabaseCount('portfolio_items', 0);
    }

    public function test_update_saves_custom_slug_and_replaces_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create([
            'slug' => 'old-slug',
            'image' => 'portfolio-items/old.jpg',
        ]);
        Storage::disk('public')->put('portfolio-items/old.jpg', 'old image');

        $response = $this->actingAs($user)->put(route('portfolio-items.update', $portfolioItem), [
            'portfolio_categories_id' => $portfolioItem->portfolio_categories_id,
            'title' => $portfolioItem->title,
            'slug' => 'custom-slug',
            'image' => UploadedFile::fake()->image('new.jpg'),
            'desc' => 'Updated description.',
            'status' => 1,
        ]);

        $response->assertRedirect(route('portfolio-items.index'))
            ->assertSessionHasNoErrors();

        $portfolioItem->refresh();

        $this->assertSame('custom-slug', $portfolioItem->slug);
        $this->assertSame('Updated description.', $portfolioItem->desc);
        $this->assertNotSame('portfolio-items/old.jpg', $portfolioItem->image);
        Storage::disk('public')->assertExists($portfolioItem->image);
        Storage::disk('public')->assertMissing('portfolio-items/old.jpg');
    }

    public function test_update_without_new_image_keeps_existing_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create(['image' => 'portfolio-items/keep.jpg']);
        Storage::disk('public')->put('portfolio-items/keep.jpg', 'existing image');

        $response = $this->actingAs($user)->put(route('portfolio-items.update', $portfolioItem), [
            'portfolio_categories_id' => $portfolioItem->portfolio_categories_id,
            'title' => $portfolioItem->title,
            'slug' => $portfolioItem->slug,
            'desc' => $portfolioItem->desc,
            'status' => 1,
        ]);

        $response->assertRedirect(route('portfolio-items.index'))
            ->assertSessionHasNoErrors();

        $portfolioItem->refresh();

        $this->assertSame('portfolio-items/keep.jpg', $portfolioItem->image);
        Storage::disk('public')->assertExists('portfolio-items/keep.jpg');
    }

    public function test_update_rejects_a_slug_used_by_another_item(): void
    {
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create();
        $otherPortfolioItem = PortfolioItem::factory()->create();

        $response = $this->actingAs($user)->put(route('portfolio-items.update', $portfolioItem), [
            'portfolio_categories_id' => $portfolioItem->portfolio_categories_id,
            'title' => $portfolioItem->title,
            'slug' => $otherPortfolioItem->slug,
            'desc' => $portfolioItem->desc,
            'status' => 1,
        ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_destroy_deletes_item_and_its_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $portfolioItem = PortfolioItem::factory()->create(['image' => 'portfolio-items/delete.jpg']);
        Storage::disk('public')->put('portfolio-items/delete.jpg', 'image to delete');

        $response = $this->actingAs($user)->delete(route('portfolio-items.destroy', $portfolioItem));

        $response->assertRedirect(route('portfolio-items.index'))
            ->assertSessionHas('toastr');

        $this->assertModelMissing($portfolioItem);
        Storage::disk('public')->assertMissing('portfolio-items/delete.jpg');
    }
}
