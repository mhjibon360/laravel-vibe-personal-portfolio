<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Show the form for editing the settings.
     */
    public function edit(): View
    {
        $setting = Setting::query()->firstOrFail();

        return view('backend.pages.setting.edit', compact('setting'));
    }

    /**
     * Update the settings in storage.
     */
    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $setting = Setting::query()->firstOrFail();
        $validated = $request->validated();

        $imageFields = ['header_logo', 'footer_logo', 'logo_light', 'logo_dark', 'favicon', 'og_image', 'twitter_image'];
        $previousImages = [];

        foreach ($imageFields as $field) {
            $previousImages[$field] = $setting->{$field};
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('settings', 'public');
            } else {
                unset($validated[$field]);
            }
        }

        $setting->update($validated);

        foreach ($imageFields as $field) {
            $previous = $previousImages[$field];
            if ($previous && $previous !== $setting->{$field}) {
                Storage::disk('public')->delete($previous);
            }
        }

        return redirect()->route('setting.edit')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Settings updated successfully.',
        ]);
    }
}
