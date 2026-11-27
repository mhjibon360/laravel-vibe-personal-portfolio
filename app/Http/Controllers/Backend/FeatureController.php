<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeatureRequest;
use App\Http\Requests\UpdateFeatureRequest;
use App\Models\Feature;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $features = Feature::query()->orderBy('order')->paginate(10);

        return view('backend.pages.features.index', compact('features'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.pages.features.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeatureRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');
        $validated['order'] ??= 0;

        Feature::create($validated);

        return redirect()->route('features.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Feature created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Feature $feature): View
    {
        return view('backend.pages.features.show', compact('feature'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Feature $feature): View
    {
        return view('backend.pages.features.edit', compact('feature'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFeatureRequest $request, Feature $feature): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');
        $validated['order'] ??= 0;

        $feature->update($validated);

        return redirect()->route('features.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Feature updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Feature $feature): RedirectResponse
    {
        $feature->delete();

        return redirect()->route('features.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Feature deleted successfully.',
        ]);
    }
}
