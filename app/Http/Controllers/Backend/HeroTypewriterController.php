<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHeroTypewriterRequest;
use App\Http\Requests\UpdateHeroTypewriterRequest;
use App\Models\HeroTypewriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HeroTypewriterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $heroTypewriters = HeroTypewriter::query()
            ->latest()
            ->paginate(10);

        return view('backend.pages.hero-typewriter.index', compact('heroTypewriters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.pages.hero-typewriter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHeroTypewriterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        HeroTypewriter::create($validated);

        return redirect()->route('hero-typewriters.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Typewriter text created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(HeroTypewriter $heroTypewriter): View
    {
        return view('backend.pages.hero-typewriter.show', compact('heroTypewriter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HeroTypewriter $heroTypewriter): View
    {
        return view('backend.pages.hero-typewriter.edit', compact('heroTypewriter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHeroTypewriterRequest $request, HeroTypewriter $heroTypewriter): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        $heroTypewriter->update($validated);

        return redirect()->route('hero-typewriters.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Typewriter text updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroTypewriter $heroTypewriter): RedirectResponse
    {
        $heroTypewriter->delete();

        return redirect()->route('hero-typewriters.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Typewriter text deleted successfully.',
        ]);
    }
}
