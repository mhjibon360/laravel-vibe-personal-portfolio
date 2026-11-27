@extends('backend.layouts.backend-master')
@section('title', 'Create Hero Typewriter')
@section('content')
    <div class="section-header">
        <h1>Hero Typewriters</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('hero-typewriters.index') }}">Hero Typewriters</a></div>
            <div class="breadcrumb-item">Create</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Create Hero Typewriter</h2>
        <p class="section-lead">Add a new typewriter text for the hero section.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8">
                <form method="POST" action="{{ route('hero-typewriters.store') }}" class="needs-validation" novalidate>
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h4>Typewriter Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="text">Text</label>
                                <input id="text" name="text" type="text"
                                    class="form-control @error('text') is-invalid @enderror"
                                    value="{{ old('text') }}" placeholder="Enter typewriter text" required>
                                @error('text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">Slug will be generated from the text.</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this typewriter text</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', true) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('hero-typewriters.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Typewriter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
