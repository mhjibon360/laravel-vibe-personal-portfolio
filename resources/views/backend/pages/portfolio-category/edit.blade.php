@extends('backend.layouts.backend-master')
@section('title', 'Edit Category')
@section('content')
    <div class="section-header">
        <h1>Portfolio Categories</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('portfolio-categories.index') }}">Portfolio Categories</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Category</h2>
        <p class="section-lead">Update the details of this portfolio category.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <form method="POST" action="{{ route('portfolio-categories.update', $portfolioCategory) }}" class="needs-validation" novalidate>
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
                                    value="{{ old('category_name', $portfolioCategory->category_name) }}" required>
                                @error('category_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="category_slug">Category Slug</label>
                                <input id="category_slug" name="category_slug" type="text"
                                    class="form-control @error('category_slug') is-invalid @enderror"
                                    value="{{ old('category_slug', $portfolioCategory->category_slug) }}" required>
                                @error('category_slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">You can customize the URL slug here.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this category on the portfolio</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', $portfolioCategory->status) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('portfolio-categories.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
