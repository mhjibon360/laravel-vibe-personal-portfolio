<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortfolioItemRequest;
use App\Http\Requests\UpdatePortfolioItemRequest;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $portfolioItems = PortfolioItem::query()
            ->with('portfolioCategory')
            ->latest()
            ->paginate(10);

        return view('backend.pages.portfolio-item.index', compact('portfolioItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $portfolioCategories = PortfolioCategory::query()
            ->where('status', true)
            ->orderBy('category_name')
            ->get(['id', 'category_name']);

        return view('backend.pages.portfolio-item.create', compact('portfolioCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePortfolioItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');
        $validated['image'] = $request->file('image')->store('portfolio-items', 'public');

        PortfolioItem::create($validated);

        return redirect()->route('portfolio-items.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Portfolio item created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(PortfolioItem $portfolioItem): View
    {
        return view('backend.pages.portfolio-item.show', compact('portfolioItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PortfolioItem $portfolioItem): View
    {
        $portfolioCategories = PortfolioCategory::query()
            ->where('status', true)
            ->orderBy('category_name')
            ->get(['id', 'category_name']);

        return view('backend.pages.portfolio-item.edit', compact('portfolioItem', 'portfolioCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePortfolioItemRequest $request, PortfolioItem $portfolioItem): RedirectResponse
    {
        $previousImage = $portfolioItem->image;
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('portfolio-items', 'public');
        } else {
            unset($validated['image']);
        }

        $portfolioItem->update($validated);

        if ($previousImage && $previousImage !== $portfolioItem->image) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('portfolio-items.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Portfolio item updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PortfolioItem $portfolioItem): RedirectResponse
    {
        $image = $portfolioItem->image;

        $portfolioItem->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('portfolio-items.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Portfolio item deleted successfully.',
        ]);
    }
}
