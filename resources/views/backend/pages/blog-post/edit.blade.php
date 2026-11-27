@extends('backend.layouts.backend-master')
@section('title', 'Edit Blog Post')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/select2/dist/css/select2.min.css') }}">
@endpush
@section('content')
    @php
        $imageUrl = $blogPost->image ? \Illuminate\Support\Facades\Storage::url($blogPost->image) : null;
    @endphp
    <div class="section-header">
        <h1>Blog Posts</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('blog-posts.index') }}">Blog Posts</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Blog Post</h2>
        <p class="section-lead">Update the blog post details below.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('blog-posts.update', $blogPost) }}" class="needs-validation"
                    enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Post Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-8 col-12">
                                    <label for="title">Title</label>
                                    <input id="title" name="title" type="text"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title', $blogPost->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-4 col-12">
                                    <label for="slug">Slug</label>
                                    <input id="slug" name="slug" type="text"
                                        class="form-control @error('slug') is-invalid @enderror"
                                        value="{{ old('slug', $blogPost->slug) }}">
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Leave empty to keep the current slug.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="category_id">Category</label>
                                    <select id="category_id" name="category_id"
                                        class="form-control select2 @error('category_id') is-invalid @enderror" required>
                                        <option value="">Select Category</option>
                                        @foreach ($blogCategories as $category)
                                            <option value="{{ $category->id }}" @selected(old('category_id', $blogPost->category_id) == $category->id)>
                                                {{ $category->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="tags_name">Tags</label>
                                    <input id="tags_name" name="tags_name" type="text"
                                        class="form-control inputtags @error('tags_name') is-invalid @enderror"
                                        value="{{ old('tags_name', $blogPost->tags_name) }}" placeholder="Add tags">
                                    @error('tags_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Press enter or comma to add multiple tags.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="image">Image</label>
                                    @if ($imageUrl)
                                        <div class="mb-3">
                                            <img alt="{{ $blogPost->title }}" src="{{ $imageUrl }}" class="img-thumbnail" width="120">
                                        </div>
                                    @else
                                        <div class="text-muted mb-3">No image uploaded.</div>
                                    @endif
                                    <div class="custom-file">
                                        <input id="image" name="image" type="file"
                                            class="custom-file-input @error('image') is-invalid @enderror"
                                            accept="image/jpeg,image/png,image/webp">
                                        <label class="custom-file-label" for="image">Choose File</label>
                                    </div>
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">JPG, PNG, JPEG or WEBP. Maximum size 2MB. Leave empty to keep the current image.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description"
                                        class="summernote form-control @error('description') is-invalid @enderror"
                                        required>{{ old('description', $blogPost->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Publish this blog post</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', $blogPost->status) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('blog-posts.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Post</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/summernote/summernote-bs4.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(".inputtags").tagsinput('items');
        $("#category_id").select2({
            placeholder: "Select Category",
            allowClear: true,
            width: "100%"
        });
    </script>
@endpush
