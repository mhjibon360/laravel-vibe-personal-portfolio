<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogPostRequest;
use App\Http\Requests\UpdateBlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $blogPosts = BlogPost::query()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('backend.pages.blog-post.index', compact('blogPosts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $blogCategories = BlogCategory::query()
            ->where('status', true)
            ->orderBy('category_name')
            ->get(['id', 'category_name']);

        return view('backend.pages.blog-post.create', compact('blogCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogPostRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blog-posts', 'public');
        }

        BlogPost::create($validated);

        return redirect()->route('blog-posts.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Blog post created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogPost $blogPost): View
    {
        $blogPost->load('category');

        return view('backend.pages.blog-post.show', compact('blogPost'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogPost $blogPost): View
    {
        $blogCategories = BlogCategory::query()
            ->where('status', true)
            ->orderBy('category_name')
            ->get(['id', 'category_name']);

        return view('backend.pages.blog-post.edit', compact('blogPost', 'blogCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogPostRequest $request, BlogPost $blogPost): RedirectResponse
    {
        $previousImage = $blogPost->image;
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blog-posts', 'public');
        } else {
            unset($validated['image']);
        }

        $blogPost->update($validated);

        if ($previousImage && $previousImage !== $blogPost->image) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('blog-posts.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Blog post updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        if ($blogPost->image) {
            Storage::disk('public')->delete($blogPost->image);
        }

        $blogPost->delete();

        return redirect()->route('blog-posts.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Blog post deleted successfully.',
        ]);
    }
}
