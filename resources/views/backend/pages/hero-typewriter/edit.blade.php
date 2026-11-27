@extends('backend.layouts.backend-master')
@section('title', 'Edit Hero Typewriter')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
@endpush
@section('content')
    <div class="section-header">
        <h1>Hero Typewriters</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('hero-typewriters.index') }}">Hero Typewriters</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Hero Typewriter</h2>
        <p class="section-lead">Update the typewriter text details below.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8">
                <form method="POST" action="{{ route('hero-typewriters.update', $heroTypewriter) }}" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Typewriter Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="text">Text</label>
                                <input id="text" name="text" type="text"
                                    class="form-control inputtags @error('text') is-invalid @enderror"
                                    value="{{ old('text', $heroTypewriter->text) }}" placeholder="Add typewriter texts" required>
                                @error('text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">Press enter or comma to add multiple typewriter texts.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input id="slug" name="slug" type="text"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    value="{{ old('slug', $heroTypewriter->slug) }}">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">Leave empty to keep the current slug.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this typewriter text</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', $heroTypewriter->status) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('hero-typewriters.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Typewriter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}"></script>
    <script>
        $(".inputtags").tagsinput('items');
    </script>
@endpush
