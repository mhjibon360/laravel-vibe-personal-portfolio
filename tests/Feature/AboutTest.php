<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_about_editor(): void
    {
        $response = $this->get(route('about.edit'));

        $response->assertRedirect(route('login'));
    }

    public function test_edit_page_displays_about_content(): void
    {
        $user = User::factory()->create();
        $about = About::factory()->create([
            'title' => 'About Me',
            'subtitle' => 'A developer who loves building things.',
        ]);

        $response = $this->actingAs($user)->get(route('about.edit'));

        $response->assertOk()
            ->assertSee('About Me')
            ->assertSee('A developer who loves building things.')
            ->assertSee($about->description_1);
    }

    public function test_valid_payload_updates_about_and_keeps_existing_uploads(): void
    {
        $user = User::factory()->create();
        $about = About::factory()->create([
            'image' => 'about/keep.jpg',
            'resume_file' => 'about/resumes/keep.pdf',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->put(route('about.update'), [
            'title' => 'New Title',
            'subtitle' => 'New Subtitle',
            'description_1' => 'First description.',
            'description_2' => 'Second description.',
            'button_text' => 'Get In Touch',
        ]);

        $response->assertRedirect(route('about.edit'))
            ->assertSessionHas('toastr');

        $this->assertDatabaseHas('abouts', [
            'id' => $about->id,
            'title' => 'New Title',
            'subtitle' => 'New Subtitle',
            'description_1' => 'First description.',
            'description_2' => 'Second description.',
            'button_text' => 'Get In Touch',
            'image' => 'about/keep.jpg',
            'resume_file' => 'about/resumes/keep.pdf',
            'is_active' => 0,
        ]);
    }

    public function test_new_uploads_replace_and_delete_previous_files(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $about = About::factory()->create([
            'image' => Storage::put('about/old.jpg', 'old image'),
            'resume_file' => Storage::put('about/resumes/old.pdf', 'old resume'),
        ]);

        $response = $this->actingAs($user)->put(route('about.update'), [
            'title' => 'Updated About',
            'subtitle' => 'Updated Subtitle',
            'description_1' => 'Updated first description.',
            'description_2' => 'Updated second description.',
            'button_text' => 'Download CV',
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('new.jpg'),
            'resume_file' => UploadedFile::fake()->create('new.pdf', 10, 'application/pdf'),
        ]);

        $response->assertRedirect(route('about.edit'));

        $about->refresh();

        Storage::disk('public')->assertExists($about->image);
        Storage::disk('public')->assertExists($about->resume_file);
        Storage::disk('public')->assertMissing('about/old.jpg');
        Storage::disk('public')->assertMissing('about/resumes/old.pdf');
        $this->assertSame('Updated About', $about->title);
    }

    public function test_invalid_upload_is_rejected_without_changing_about(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $about = About::factory()->create(['title' => 'Unchanged Title']);

        $response = $this->actingAs($user)->put(route('about.update'), [
            'title' => 'Changed Title',
            'subtitle' => 'Changed Subtitle',
            'description_1' => 'Changed first description.',
            'description_2' => 'Changed second description.',
            'button_text' => 'Changed button',
            'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('image');

        $this->assertSame('Unchanged Title', $about->fresh()->title);
    }
}
