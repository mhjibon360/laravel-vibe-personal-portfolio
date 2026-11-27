<?php

namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_categories_index(): void
    {
        $response = $this->get(route('portfolio-categories.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_displays_portfolio_categories(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create(['category_name' => 'Web Design']);

        $response = $this->actingAs($user)->get(route('portfolio-categories.index'));

        $response->assertOk()
            ->assertSee('Web Design')
            ->assertSee($category->category_slug);
    }

    public function test_create_form_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('portfolio-categories.create'));

        $response->assertOk()
            ->assertSee('Create Category')
            ->assertSee('generated automatically')
            ->assertDontSee('category_slug');
    }

    public function test_edit_form_is_displayed(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create(['category_name' => 'Editable Category']);

        $response = $this->actingAs($user)->get(route('portfolio-categories.edit', $category));

        $response->assertOk()
            ->assertSee('Edit Category')
            ->assertSee('Editable Category');
    }

    public function test_show_displays_category_details(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create([
            'category_name' => 'Branding',
            'category_slug' => 'branding',
        ]);

        $response = $this->actingAs($user)->get(route('portfolio-categories.show', $category));

        $response->assertOk()
            ->assertSee('Branding')
            ->assertSee('branding');
    }

    public function test_valid_payload_creates_category_with_generated_slug(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('portfolio-categories.store'), [
            'category_name' => 'Web Design',
            'status' => 1,
        ]);

        $response->assertRedirect(route('portfolio-categories.index'))
            ->assertSessionHas('toastr');

        $this->assertDatabaseHas('portfolio_categories', [
            'category_name' => 'Web Design',
            'category_slug' => 'web-design',
            'status' => 1,
        ]);
    }

    public function test_same_name_creates_unique_slug(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('portfolio-categories.store'), [
            'category_name' => 'Web Design',
            'status' => 1,
        ])->assertRedirect(route('portfolio-categories.index'));

        $this->actingAs($user)->post(route('portfolio-categories.store'), [
            'category_name' => 'Web Design',
            'status' => 1,
        ])->assertRedirect(route('portfolio-categories.index'));

        $this->assertDatabaseHas('portfolio_categories', [
            'category_name' => 'Web Design',
            'category_slug' => 'web-design',
        ]);
        $this->assertDatabaseHas('portfolio_categories', [
            'category_name' => 'Web Design',
            'category_slug' => 'web-design-1',
        ]);
    }

    public function test_update_keeps_the_same_slug_for_the_same_category(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create(['category_slug' => 'keep-me']);

        $response = $this->actingAs($user)->put(route('portfolio-categories.update', $category), [
            'category_name' => 'Renamed Category',
            'category_slug' => 'keep-me',
        ]);

        $response->assertRedirect(route('portfolio-categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('portfolio_categories', [
            'id' => $category->id,
            'category_name' => 'Renamed Category',
            'category_slug' => 'keep-me',
            'status' => 0,
        ]);
    }

    public function test_update_saves_custom_slug_from_edit_form(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create(['category_slug' => 'old-slug']);

        $response = $this->actingAs($user)->put(route('portfolio-categories.update', $category), [
            'category_name' => $category->category_name,
            'category_slug' => 'custom-slug',
            'status' => 1,
        ]);

        $response->assertRedirect(route('portfolio-categories.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('portfolio_categories', [
            'id' => $category->id,
            'category_slug' => 'custom-slug',
        ]);
    }

    public function test_update_rejects_a_slug_used_by_another_category(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create();
        $otherCategory = PortfolioCategory::factory()->create();

        $response = $this->actingAs($user)->put(route('portfolio-categories.update', $category), [
            'category_name' => 'Renamed Category',
            'category_slug' => $otherCategory->category_slug,
            'status' => 1,
        ]);

        $response->assertSessionHasErrors('category_slug');
    }

    public function test_destroy_deletes_category_and_redirects_to_index(): void
    {
        $user = User::factory()->create();
        $category = PortfolioCategory::factory()->create();

        $response = $this->actingAs($user)->delete(route('portfolio-categories.destroy', $category));

        $response->assertRedirect(route('portfolio-categories.index'))
            ->assertSessionHas('toastr');

        $this->assertModelMissing($category);
    }
}
