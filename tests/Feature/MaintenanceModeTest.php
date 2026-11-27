<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.debug', false);
    }

    public function test_guest_sees_themed_maintenance_page_when_enabled(): void
    {
        Setting::factory()->create(['maintenance_mode' => true]);

        $response = $this->get(route('home'));

        $response->assertServiceUnavailable()
            ->assertSee('503', false)
            ->assertSee('Service Unavailable')
            ->assertSee('error-area', false)
            ->assertSee('frontend/css/theme.css', false);
    }

    public function test_authenticated_user_sees_maintenance_page_on_public_routes(): void
    {
        Setting::factory()->create(['maintenance_mode' => true]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertServiceUnavailable()
            ->assertSee('503', false)
            ->assertSee('Service Unavailable');
    }

    public function test_authenticated_user_can_access_admin_routes_during_maintenance(): void
    {
        Setting::factory()->create(['maintenance_mode' => true]);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('maintenance.edit'))->assertOk();
    }

    public function test_login_route_remains_accessible_during_maintenance(): void
    {
        Setting::factory()->create(['maintenance_mode' => true]);

        $this->get(route('login'))->assertOk();
    }

    public function test_public_routes_are_available_when_maintenance_mode_is_disabled(): void
    {
        Setting::factory()->create(['maintenance_mode' => false]);

        $this->get(route('home'))->assertOk();
    }
}
