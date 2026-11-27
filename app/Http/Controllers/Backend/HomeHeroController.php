<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHomeHeroRequest;
use App\Models\HomeHero;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeHeroController extends Controller
{
    /**
     * Show the form for editing the home hero.
     */
    public function edit(): View
    {
        $homeHero = HomeHero::query()->firstOrFail();

        return view('backend.pages.home-hero.edit', compact('homeHero'));
    }

    /**
     * Update the home hero in storage.
     */
    public function update(UpdateHomeHeroRequest $request): RedirectResponse
    {
        $homeHero = HomeHero::query()->firstOrFail();
        $previousImage = $homeHero->bg_image;
        $validated = $request->validated();

        if ($request->hasFile('bg_image')) {
            $validated['bg_image'] = $request->file('bg_image')->store('home-hero', 'public');
        } else {
            unset($validated['bg_image']);
        }

        $homeHero->update($validated);

        if ($previousImage && $previousImage !== $homeHero->bg_image) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('home-hero.edit')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Home hero updated successfully.',
        ]);
    }
}
