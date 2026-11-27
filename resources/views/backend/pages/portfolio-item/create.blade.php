@extends('backend.layouts.backend-master')
@section('title', 'Create Portfolio Item')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/select2/dist/css/select2.min.css') }}">
@endpush
@section('content')
    <div class="section-header">
        <h1>Portfolio Items</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('portfolio-items.index') }}">Portfolio Items</a></div>
            <div class="breadcrumb-item">Create</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Create Portfolio Item</h2>
        <p class="section-lead">Add a new item to your portfolio.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <form method="POST" action="{{ route('portfolio-items.store') }}" class="needs-validation"
                    enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h4>Portfolio Item Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="portfolio_categories_id">Category</label>
                                <select id="portfolio_categories_id" name="portfolio_categories_id"
                                    class="form-control select2 @error('portfolio_categories_id') is-invalid @enderror" required>
                                    <option value="">Select category</option>
                                    @foreach ($portfolioCategories as $portfolioCategory)
                                        <option value="{{ $portfolioCategory->id }}"
                                            {{ old('portfolio_categories_id') == $portfolioCategory->id ? 'selected' : '' }}>
                                            {{ $portfolioCategory->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('portfolio_categories_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input id="title" name="title" type="text"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">The URL slug will be generated automatically.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="image">Image</label>
                                <div class="custom-file">
                                    <input id="image" name="image" type="file"
                                        class="custom-file-input @error('image') is-invalid @enderror">
                                    <label class="custom-file-label" for="image">Choose File</label>
                                </div>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">JPG, PNG, JPEG or WEBP. Maximum size 2MB.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="desc">Description</label>
                                <textarea id="desc" name="desc" rows="5"
                                    class="form-control @error('desc') is-invalid @enderror" required>{{ old('desc') }}</textarea>
                                @error('desc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this item on the portfolio</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', true) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('portfolio-items.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Portfolio Item</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('#portfolio_categories_id').select2({
                placeholder: 'Select category',
                allowClear: true,
                width: '100%',
            });
        });

        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
            });
        });
    </script>
@endpush
