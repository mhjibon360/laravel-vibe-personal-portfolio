<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response
            ->assertRedirect(route('dashboard', absolute: false))
            ->assertSessionHas('toastr', [
                'type' => 'success',
                'title' => 'Login Successful',
                'message' => 'Welcome back! You are now logged in.',
            ]);
    }

    public function test_login_toastr_is_rendered_on_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $response = $this->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee('iziToast.show')
            ->assertSee('Welcome back! You are now logged in.');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_dashboard_renders_generated_avatar_for_the_authenticated_user(): void
    {
        $user = User::factory()->create(['name' => 'Mehedi Hassan']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee('alt="Mehedi Hassan"', false)
            ->assertSee('data:image/png;base64,');
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response
            ->assertRedirect('/')
            ->assertSessionHas('toastr', [
                'type' => 'info',
                'title' => 'Logged Out',
                'message' => 'You have been logged out successfully.',
            ]);
    }

    public function test_flashed_toastr_message_is_rendered_on_the_welcome_page(): void
    {
        $response = $this->withSession([
            'toastr' => [
                'type' => 'info',
                'title' => 'Logged Out',
                'message' => 'You have been logged out successfully.',
            ],
        ])->get('/');

        $response
            ->assertOk()
            ->assertSee('iziToast.show')
            ->assertSee('You have been logged out successfully.');
    }
}
