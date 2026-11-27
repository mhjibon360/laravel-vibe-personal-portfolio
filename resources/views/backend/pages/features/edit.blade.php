@extends('backend.layouts.backend-master')
@section('title', 'Edit Feature')
@section('content')
    <div class="section-header">
        <h1>Features</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('features.index') }}">Features</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Feature</h2>
        <p class="section-lead">Update the details of this portfolio feature.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('features.update', $feature) }}" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Feature Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="title">Title</label>
                                    <input id="title" name="title" type="text" class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title', $feature->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="order">Order</label>
                                    <input id="order" name="order" type="number" min="0" class="form-control @error('order') is-invalid @enderror"
                                        value="{{ old('order', $feature->order) }}">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="icon">Icon Class</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i id="icon-preview"
                                                    class="{{ old('icon', $feature->icon) }}"></i></div>
                                        </div>
                                        <input id="icon" name="icon" type="text" class="form-control @error('icon') is-invalid @enderror"
                                            value="{{ old('icon', $feature->icon) }}" placeholder="fas fa-star" required>
                                    </div>
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Enter a Font Awesome class, e.g. fas fa-star.</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label>Status</label>
                                    <div class="control-label">Show this feature on the portfolio</div>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                            {{ old('status', $feature->status) ? 'checked' : '' }}>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Active</span>
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description" rows="4"
                                        class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $feature->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('features.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script>
        document.getElementById('icon').addEventListener('input', function () {
            document.getElementById('icon-preview').className = this.value.trim();
        });
    </script>
@endpush
