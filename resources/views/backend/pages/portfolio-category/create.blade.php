@extends('backend.layouts.backend-master')
@section('title', 'Create Category')
@section('content')
    <div class="section-header">
        <h1>Portfolio Categories</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('portfolio-categories.index') }}">Portfolio Categories</a></div>
            <div class="breadcrumb-item">Create</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Create Category</h2>
        <p class="section-lead">Add a new category for your portfolio items.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <form method="POST" action="{{ route('portfolio-categories.store') }}" class="needs-validation" novalidate>
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h4>Category Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="category_name">Category Name</label>
                                <input id="category_name" name="category_name" type="text"
                                    class="form-control @error('category_name') is-invalid @enderror"
                                    value="{{ old('category_name') }}" required>
                                @error('category_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">The URL slug will be generated automatically.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this category on the portfolio</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', true) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('portfolio-categories.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Category</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
