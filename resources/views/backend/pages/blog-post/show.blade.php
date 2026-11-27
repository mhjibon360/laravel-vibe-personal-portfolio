@extends('backend.layouts.backend-master')
@section('title', 'Show Blog Post')
@section('content')
    <div class="section-header">
        <h1>Blog Posts</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('blog-posts.index') }}">Blog Posts</a></div>
            <div class="breadcrumb-item">Show</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Blog Post Details</h2>
        <p class="section-lead">Review the blog post information below.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $blogPost->title }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6 col-12">
                                <label>Title</label>
                                <p class="form-control-plaintext">{{ $blogPost->title }}</p>
                            </div>
                            <div class="form-group col-md-6 col-12">
                                <label>Slug</label>
                                <p class="form-control-plaintext">{{ $blogPost->slug }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6 col-12">
                                <label>Category</label>
                                <p class="form-control-plaintext">{{ $blogPost->category?->category_name ?? '—' }}</p>
                            </div>
                            <div class="form-group col-md-6 col-12">
                                <label>Status</label>
                                <p class="form-control-plaintext">
                                    <span class="badge {{ $blogPost->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $blogPost->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label>Tags</label>
                                <p class="form-control-plaintext">
                                    @forelse (array_filter(array_map('trim', explode(',', (string) $blogPost->tags_name))) as $tag)
                                        <span class="badge badge-primary">{{ $tag }}</span>
                                    @empty
                                        —
                                    @endforelse
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label>Image</label>
                                @if ($blogPost->image)
                                    <div>
                                        <img alt="{{ $blogPost->title }}" src="{{ \Illuminate\Support\Facades\Storage::url($blogPost->image) }}"
                                            class="img-thumbnail" width="200">
                                    </div>
                                @else
                                    <p class="form-control-plaintext text-muted">No image uploaded.</p>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label>Description</label>
                                <div class="border rounded p-3">{!! $blogPost->description !!}</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('blog-posts.index') }}" class="btn btn-secondary">Back</a>
                        <a href="{{ route('blog-posts.edit', $blogPost) }}" class="btn btn-primary">Edit Post</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
