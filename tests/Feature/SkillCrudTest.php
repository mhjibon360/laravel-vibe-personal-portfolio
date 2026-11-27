<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_skills_index(): void
    {
        $response = $this->get(route('skills.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_displays_skills(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['skill_name' => 'Laravel']);

        $response = $this->actingAs($user)->get(route('skills.index'));

        $response->assertOk()
            ->assertSee('Laravel')
            ->assertSee($skill->slug);
    }

    public function test_create_form_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('skills.create'));

        $response->assertOk()
            ->assertSee('Create Skill')
            ->assertSee('Skill Name');
    }

    public function test_valid_payload_creates_skill_and_redirects_to_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('skills.store'), [
            'skill_name' => 'Laravel',
            'percentage' => 95,
            'color' => '#6777ef',
            'status' => 1,
        ]);

        $response->assertRedirect(route('skills.index'))
            ->assertSessionHas('toastr');

        $this->assertDatabaseHas('skills', [
            'skill_name' => 'Laravel',
            'slug' => 'laravel',
            'percentage' => 95,
            'color' => '#6777ef',
            'status' => 1,
        ]);
    }

    public function test_invalid_payload_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('skills.store'), []);

        $response->assertSessionHasErrors(['skill_name', 'percentage', 'color']);
        $this->assertDatabaseCount('skills', 0);
    }

    public function test_show_displays_skill_details(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create([
            'skill_name' => 'PHP',
            'slug' => 'php',
        ]);

        $response = $this->actingAs($user)->get(route('skills.show', $skill));

        $response->assertOk()
            ->assertSee('PHP')
            ->assertSee('php');
    }

    public function test_edit_form_is_displayed(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['skill_name' => 'Editable Skill']);

        $response = $this->actingAs($user)->get(route('skills.edit', $skill));

        $response->assertOk()
            ->assertSee('Edit Skill')
            ->assertSee('Editable Skill');
    }

    public function test_valid_payload_updates_skill_and_redirects_to_index(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['slug' => 'old-slug', 'status' => true]);

        $response = $this->actingAs($user)->put(route('skills.update', $skill), [
            'skill_name' => 'Updated Skill',
            'slug' => 'updated-skill',
            'percentage' => 88,
            'color' => '#63edca',
        ]);

        $response->assertRedirect(route('skills.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('toastr');

        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'skill_name' => 'Updated Skill',
            'slug' => 'updated-skill',
            'percentage' => 88,
            'color' => '#63edca',
            'status' => 0,
        ]);
    }

    public function test_empty_slug_on_update_keeps_existing_slug(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['skill_name' => 'Old Name', 'slug' => 'old-name']);

        $response = $this->actingAs($user)->put(route('skills.update', $skill), [
            'skill_name' => 'React JS',
            'slug' => '',
            'percentage' => 85,
            'color' => '#61dafb',
            'status' => 1,
        ]);

        $response->assertRedirect(route('skills.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'skill_name' => 'React JS',
            'slug' => 'old-name',
        ]);
    }

    public function test_destroy_deletes_skill_and_redirects_to_index(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create();

        $response = $this->actingAs($user)->delete(route('skills.destroy', $skill));

        $response->assertRedirect(route('skills.index'))
            ->assertSessionHas('toastr');

        $this->assertModelMissing($skill);
    }
}
