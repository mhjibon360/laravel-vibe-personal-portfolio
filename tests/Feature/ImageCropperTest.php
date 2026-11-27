<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\Experience;
use App\Models\SiteCaption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImageCropperTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_editor_renders_cropper_for_image(): void
    {
        $user = User::factory()->create();
        About::factory()->create();

        $response = $this->actingAs($user)->get(route('about.edit'));

        $response->assertOk()
            ->assertSee('name="image"', false)
            ->assertSee('data-input-name="image"', false)
            ->assertSee('Crop width')
            ->assertSee('Crop height');
    }

    public function test_site_caption_editor_renders_skill_image_cropper_at_470_by_440(): void
    {
        $user = User::factory()->create();
        SiteCaption::factory()->create();

        $response = $this->actingAs($user)->get(route('site-caption.edit'));

        $response->assertOk()
            ->assertSee('name="skill_img"', false)
            ->assertSee('data-input-name="skill_img"', false)
            ->assertSee('data-default-width="470"', false)
            ->assertSee('data-default-height="440"', false)
            ->assertSee('value="470"', false)
            ->assertSee('value="440"', false);
    }

    public function test_experience_editor_renders_cropper_for_profile(): void
    {
        $user = User::factory()->create();
        Experience::factory()->create();

        $response = $this->actingAs($user)->get(route('experience.edit'));

        $response->assertOk()
            ->assertSee('name="profile"', false)
            ->assertSee('data-input-name="profile"', false)
            ->assertSee('Crop width')
            ->assertSee('Crop height');
    }
}
