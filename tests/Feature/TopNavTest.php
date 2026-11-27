<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopNavTest extends TestCase
{
    use RefreshDatabase;

    public function test_top_nav_shows_only_unread_messages_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $unreadMessage = UserMessage::factory()->create([
            'status' => false,
            'subject' => 'Unread portfolio question',
        ]);
        UserMessage::factory()->create([
            'status' => true,
            'subject' => 'Already handled request',
        ]);

        $response = $this->actingAs($user)->get(route('profile'));

        $response
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee($unreadMessage->subject)
            ->assertDontSee('Already handled request')
            ->assertSee('badge-counter">1</span>', false);
    }

    public function test_top_nav_shows_empty_state_without_demo_content(): void
    {
        $user = User::factory()->create();
        UserMessage::factory()->create(['status' => true]);

        $response = $this->actingAs($user)->get(route('profile'));

        $response
            ->assertOk()
            ->assertSee('No unread messages.')
            ->assertDontSee('badge-counter', false)
            ->assertDontSee('Dedik Sugiharto')
            ->assertDontSee('How to hack NASA using CSS')
            ->assertDontSee('features-activities.html');
    }

    public function test_top_nav_caps_unread_count_badge_at_nine_plus(): void
    {
        $user = User::factory()->create();
        UserMessage::factory()->count(10)->create(['status' => false]);

        $response = $this->actingAs($user)->get(route('profile'));

        $response
            ->assertOk()
            ->assertSee('badge-counter">9+</span>', false);
    }

    public function test_top_nav_escapes_message_subject(): void
    {
        $user = User::factory()->create();
        $subject = '<script>alert("xss")</script>';
        UserMessage::factory()->create([
            'status' => false,
            'subject' => $subject,
        ]);

        $response = $this->actingAs($user)->get(route('profile'));

        $response
            ->assertOk()
            ->assertSee(e($subject), false)
            ->assertDontSee($subject, false);
    }
}
