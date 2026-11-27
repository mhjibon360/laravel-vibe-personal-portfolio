@extends('backend.layouts.backend-master')
@section('title', 'Create Client')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
@endpush
@section('content')
    <div class="section-header">
        <h1>Clients</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('clients.index') }}">Clients</a></div>
            <div class="breadcrumb-item">Create</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Create Client</h2>
        <p class="section-lead">Add a new client testimonial to your portfolio.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('clients.store') }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h4>Client Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="name">Name</label>
                                    <input id="name" name="name" type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="designation">Designation</label>
                                    <input id="designation" name="designation" type="text"
                                        class="form-control @error('designation') is-invalid @enderror"
                                        value="{{ old('designation') }}" required>
                                    @error('designation')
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
                                                    class="{{ old('icon', 'fas fa-quote-left') }}"></i></div>
                                        </div>
                                        <input id="icon" name="icon" type="text"
                                            class="form-control @error('icon') is-invalid @enderror"
                                            value="{{ old('icon', 'fas fa-quote-left') }}" placeholder="fas fa-quote-left">
                                    </div>
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Enter a Font Awesome class, e.g. fas fa-quote-left.</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="client_image">Client Image</label>
                                    <div class="custom-file">
                                        <input id="client_image" name="client_image" type="file"
                                            class="custom-file-input @error('client_image') is-invalid @enderror">
                                        <label class="custom-file-label" for="client_image">Choose File</label>
                                    </div>
                                    @error('client_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">JPG, PNG, JPEG or WEBP. Maximum size 2MB.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="comment">Comment</label>
                                    <textarea id="comment" name="comment"
                                        class="summernote-simple form-control @error('comment') is-invalid @enderror" required>{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this client on the portfolio</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', true) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Client</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/summernote/summernote-bs4.js') }}"></script>
    <script>
        document.getElementById('icon').addEventListener('input', function () {
            document.getElementById('icon-preview').className = this.value.trim();
        });
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
            });
        });
    </script>
@endpush
