<?php

namespace Tests\Feature;

use App\Models\About;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_downloads_the_uploaded_resume_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('about/resumes/cv.pdf', 'CV content');

        About::factory()->create(['resume_file' => 'about/resumes/cv.pdf']);

        $response = $this->get(route('resume.download'));

        $response->assertOk()
            ->assertDownload('cv.pdf');
    }

    public function test_returns_404_when_no_resume_file_is_uploaded(): void
    {
        Storage::fake('public');

        About::factory()->create();

        $this->get(route('resume.download'))
            ->assertNotFound();
    }
}
