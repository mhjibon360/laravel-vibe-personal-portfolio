<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteCaptionRequest;
use App\Models\SiteCaption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteCaptionController extends Controller
{
    /**
     * Show the form for editing the site caption.
     */
    public function edit(): View
    {
        $siteCaption = SiteCaption::query()->firstOrFail();

        return view('backend.pages.site-caption.edit', compact('siteCaption'));
    }

    /**
     * Update the site caption in storage.
     */
    public function update(UpdateSiteCaptionRequest $request): RedirectResponse
    {
        $siteCaption = SiteCaption::query()->firstOrFail();
        $previousImage = $siteCaption->skill_img;
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('skill_img')) {
            $validated['skill_img'] = $request->file('skill_img')->store('site-caption', 'public');
        } else {
            unset($validated['skill_img']);
        }

        $siteCaption->update($validated);

        if ($previousImage && $previousImage !== $siteCaption->skill_img) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('site-caption.edit')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Site caption updated successfully.',
        ]);
    }
}
