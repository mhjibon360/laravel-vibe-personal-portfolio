<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAboutRequest;
use App\Models\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Show the form for editing the about content.
     */
    public function edit(): View
    {
        $about = About::query()->firstOrFail();

        return view('backend.pages.about.edit', compact('about'));
    }

    /**
     * Update the about content in storage.
     */
    public function update(UpdateAboutRequest $request): RedirectResponse
    {
        $about = About::query()->firstOrFail();
        $previousImage = $about->image;
        $previousResume = $about->resume_file;
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('about', 'public');
        } else {
            unset($validated['image']);
        }

        if ($request->hasFile('resume_file')) {
            $validated['resume_file'] = $request->file('resume_file')->store('about/resumes', 'public');
        } else {
            unset($validated['resume_file']);
        }

        $about->update($validated);

        if ($previousImage && $previousImage !== $about->image) {
            Storage::disk('public')->delete($previousImage);
        }

        if ($previousResume && $previousResume !== $about->resume_file) {
            Storage::disk('public')->delete($previousResume);
        }

        return redirect()->route('about.edit')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'About content updated successfully.',
        ]);
    }
}
