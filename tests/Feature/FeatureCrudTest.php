<?php

namespace Tests\Feature;

use App\Models\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeatureCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_features_index(): void
    {
        $response = $this->get(route('features.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_displays_features(): void
    {
        $user = User::factory()->create();
        $feature = Feature::factory()->create(['title' => 'Custom Feature']);

        $response = $this->actingAs($user)->get(route('features.index'));

        $response->assertOk()
            ->assertSee('Custom Feature')
            ->assertSee($feature->icon);
    }

    public function test_valid_payload_creates_feature_and_redirects_to_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('features.store'), [
            'title' => 'New Feature',
            'description' => 'A brand new portfolio feature.',
            'icon' => 'fas fa-star',
            'status' => 1,
            'order' => 5,
        ]);

        $response->assertRedirect(route('features.index'))
            ->assertSessionHas('toastr', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Feature created successfully.',
            ]);

        $this->assertDatabaseHas('features', [
            'title' => 'New Feature',
            'description' => 'A brand new portfolio feature.',
            'icon' => 'fas fa-star',
            'status' => 1,
            'order' => 5,
        ]);
    }

    public function test_empty_payload_is_rejected_and_creates_no_feature(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('features.store'), []);

        $response->assertSessionHasErrors([
            'title' => 'The title field is required.',
            'description' => 'The description field is required.',
            'icon' => 'The icon field is required.',
        ]);

        $this->assertDatabaseCount('features', 0);
    }

    public function test_create_form_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('features.create'));

        $response->assertOk()
            ->assertSee('Create Feature')
            ->assertSee('Icon Class');
    }

    public function test_show_displays_feature_details(): void
    {
        $user = User::factory()->create();
        $feature = Feature::factory()->create([
            'title' => 'Featured Work',
            'description' => 'Details about the featured work.',
        ]);

        $response = $this->actingAs($user)->get(route('features.show', $feature));

        $response->assertOk()
            ->assertSee('Featured Work')
            ->assertSee('Details about the featured work.')
            ->assertSee($feature->icon);
    }

    public function test_edit_form_is_displayed(): void
    {
        $user = User::factory()->create();
        $feature = Feature::factory()->create(['title' => 'Editable Feature']);

        $response = $this->actingAs($user)->get(route('features.edit', $feature));

        $response->assertOk()
            ->assertSee('Edit Feature')
            ->assertSee('Editable Feature');
    }

    public function test_valid_payload_updates_feature_and_redirects_to_index(): void
    {
        $user = User::factory()->create();
        $feature = Feature::factory()->create(['title' => 'Old Title', 'status' => true]);

        $response = $this->actingAs($user)->put(route('features.update', $feature), [
            'title' => 'Updated Title',
            'description' => 'Updated description.',
            'icon' => 'fas fa-laptop-code',
            'order' => 9,
        ]);

        $response->assertRedirect(route('features.index'))
            ->assertSessionHas('toastr', [
                'type' => 'info',
                'title' => 'Info',
                'message' => 'Feature updated successfully.',
            ]);

        $this->assertDatabaseHas('features', [
            'id' => $feature->id,
            'title' => 'Updated Title',
            'description' => 'Updated description.',
            'icon' => 'fas fa-laptop-code',
            'status' => 0,
            'order' => 9,
        ]);
    }

    public function test_destroy_deletes_feature_and_redirects_to_index(): void
    {
        $user = User::factory()->create();
        $feature = Feature::factory()->create();

        $response = $this->actingAs($user)->delete(route('features.destroy', $feature));

        $response->assertRedirect(route('features.index'))
            ->assertSessionHas('toastr', [
                'type' => 'warning',
                'title' => 'Warning',
                'message' => 'Feature deleted successfully.',
            ]);

        $this->assertModelMissing($feature);
    }
}
