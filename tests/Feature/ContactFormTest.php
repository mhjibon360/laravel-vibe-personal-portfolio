<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_message_and_flashes_success_toastr(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Mehdi Hassan',
            'email' => 'mehdi@example.com',
            'subject' => 'Portfolio inquiry',
            'message' => 'I would like to discuss a project with you.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Your message has been sent successfully.',
        ]);
        $this->assertDatabaseHas('user_messages', [
            'email' => 'mehdi@example.com',
            'subject' => 'Portfolio inquiry',
            'status' => false,
        ]);
    }

    public function test_contact_form_rejects_empty_payload_without_flashing_toastr(): void
    {
        $response = $this->from(route('home'))->post(route('contact.store'), []);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $response->assertSessionMissing('toastr');
        $this->assertDatabaseCount('user_messages', 0);
    }

    public function test_success_toastr_is_rendered_on_the_frontend_home_page(): void
    {
        $response = $this->withSession([
            'toastr' => [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Your message has been sent successfully.',
            ],
        ])->get(route('home'));

        $response->assertOk()
            ->assertSee('iziToast.show', false)
            ->assertSee('green', false)
            ->assertSee('Your message has been sent successfully.', false);
    }
}
