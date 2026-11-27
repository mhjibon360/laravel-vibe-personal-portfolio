<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Show the form for editing the experience content.
     */
    public function edit(): View
    {
        $experience = Experience::query()->firstOrFail();

        return view('backend.pages.experience.edit', compact('experience'));
    }

    /**
     * Update the experience content in storage.
     */
    public function update(UpdateExperienceRequest $request): RedirectResponse
    {
        $experience = Experience::query()->firstOrFail();
        $previousProfile = $experience->profile;
        $validated = $request->validated();

        if ($request->hasFile('profile')) {
            $validated['profile'] = $request->file('profile')->store('experience', 'public');
        } else {
            unset($validated['profile']);
        }

        $experience->update($validated);

        if ($previousProfile && $previousProfile !== $experience->profile) {
            Storage::disk('public')->delete($previousProfile);
        }

        return redirect()->route('experience.edit')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Experience content updated successfully.',
        ]);
    }
}
