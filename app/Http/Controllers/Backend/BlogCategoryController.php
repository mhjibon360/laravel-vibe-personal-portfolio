<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogCategoryRequest;
use App\Http\Requests\UpdateBlogCategoryRequest;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $blogCategories = BlogCategory::query()->latest()->paginate(10);

        return view('backend.pages.blog-category.index', compact('blogCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.pages.blog-category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        BlogCategory::create($validated);

        return redirect()->route('blog-categories.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Blog category created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogCategory $blogCategory): View
    {
        return view('backend.pages.blog-category.show', compact('blogCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogCategory $blogCategory): View
    {
        return view('backend.pages.blog-category.edit', compact('blogCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blogCategory): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        $blogCategory->update($validated);

        return redirect()->route('blog-categories.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Blog category updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        $blogCategory->delete();

        return redirect()->route('blog-categories.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Blog category deleted successfully.',
        ]);
    }
}
