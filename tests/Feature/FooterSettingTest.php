<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_logos_and_favicon_use_public_storage_urls(): void
    {
        Setting::factory()->create([
            'header_logo' => 'settings/header-logo.png',
            'footer_logo' => 'settings/footer-logo.png',
            'favicon' => 'settings/favicon.png',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('src="/storage/settings/header-logo.png"', false)
            ->assertSee('src="/storage/settings/footer-logo.png"', false)
            ->assertSee('href="/storage/settings/favicon.png"', false);
    }

    public function test_footer_rich_text_is_rendered_as_plain_text(): void
    {
        Setting::factory()->create([
            'footer_desc' => '<span>Building great things</span>',
            'footer_contact_address' => '<div>123 Main Street</div>',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Building great things')
            ->assertSee('123 Main Street')
            ->assertDontSee('<span>Building great things</span>', false)
            ->assertDontSee('<div>123 Main Street</div>', false);
    }

    public function test_copyright_text_is_not_duplicated_with_default_footer_text(): void
    {
        Setting::factory()->create([
            'site_name' => 'Test Portfolio',
            'copyright_text_left' => 'Copyright 2026 Test Portfolio. All Rights Reserved.',
            'copyright_text_right' => 'Powered by Test',
            'footer_text' => '<p>All Rights Reserved.</p>',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Copyright 2026 Test Portfolio. All Rights Reserved.')
            ->assertSee('Powered by Test');
        $this->assertSame(1, substr_count((string) $response->getContent(), 'All Rights Reserved.'));
    }

    public function test_footer_social_links_without_scheme_get_https_prefix(): void
    {
        Setting::factory()->create([
            'twitter_url' => 'www.twitter.com/test',
            'github_url' => 'https://github.com/test',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('href="https://www.twitter.com/test"', false)
            ->assertSee('href="https://github.com/test"', false)
            ->assertDontSee('href="www.twitter.com/test"', false);
    }
}
