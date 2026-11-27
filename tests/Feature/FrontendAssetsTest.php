<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_modernizr_before_main_script(): void
    {
        Setting::factory()->create();

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('frontend/js/vendor/modernizr.js', false)
            ->assertSee('frontend/js/jquery-plugin-collection.js', false)
            ->assertSee('frontend/js/main.js', false);

        $content = $response->getContent();

        $this->assertLessThan(
            strpos($content, 'frontend/js/main.js'),
            strpos($content, 'frontend/js/vendor/modernizr.js')
        );
    }

    public function test_error_page_loads_modernizr(): void
    {
        Setting::factory()->create();

        $this->get('/page-that-does-not-exist')
            ->assertNotFound()
            ->assertSee('frontend/js/vendor/modernizr.js', false);
    }

    public function test_modernizr_asset_exists(): void
    {
        $this->assertFileExists(public_path('frontend/js/vendor/modernizr.js'));
    }
}
