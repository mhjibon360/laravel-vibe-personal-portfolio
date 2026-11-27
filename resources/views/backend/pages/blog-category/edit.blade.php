@extends('backend.layouts.backend-master')
@section('title', 'Edit Blog Category')
@section('content')
    <div class="section-header">
        <h1>Blog Categories</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('blog-categories.index') }}">Blog Categories</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Blog Category</h2>
        <p class="section-lead">Update the details of this blog category.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <form method="POST" action="{{ route('blog-categories.update', $blogCategory) }}" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Category Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="category_name">Category Name</label>
                                <input id="category_name" name="category_name" type="text"
                                    class="form-control @error('category_name') is-invalid @enderror"
                                    value="{{ old('category_name', $blogCategory->category_name) }}" required>
                                @error('category_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input id="slug" name="slug" type="text"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    value="{{ old('slug', $blogCategory->slug) }}" required>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">You can edit the slug. Leave it unchanged to keep the current slug.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this category on the blog</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', $blogCategory->status) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('blog-categories.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
