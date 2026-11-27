<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortfolioCategoryRequest;
use App\Http\Requests\UpdatePortfolioCategoryRequest;
use App\Models\PortfolioCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PortfolioCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $portfolioCategories = PortfolioCategory::query()->latest()->paginate(10);

        return view('backend.pages.portfolio-category.index', compact('portfolioCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.pages.portfolio-category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePortfolioCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        PortfolioCategory::create($validated);

        return redirect()->route('portfolio-categories.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Portfolio category created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(PortfolioCategory $portfolioCategory): View
    {
        return view('backend.pages.portfolio-category.show', compact('portfolioCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PortfolioCategory $portfolioCategory): View
    {
        return view('backend.pages.portfolio-category.edit', compact('portfolioCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePortfolioCategoryRequest $request, PortfolioCategory $portfolioCategory): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        $portfolioCategory->update($validated);

        return redirect()->route('portfolio-categories.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Portfolio category updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PortfolioCategory $portfolioCategory): RedirectResponse
    {
        $portfolioCategory->delete();

        return redirect()->route('portfolio-categories.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Portfolio category deleted successfully.',
        ]);
    }
}
