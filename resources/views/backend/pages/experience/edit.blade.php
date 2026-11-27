@extends('backend.layouts.backend-master')
@section('title', 'Experience')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
@endpush
@section('content')
    @php
        $profileUrl = $experience->profile ? \Illuminate\Support\Facades\Storage::url($experience->profile) : null;
    @endphp
    <div class="section-header">
        <h1>Experience</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Experience</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Experience Content</h2>
        <p class="section-lead">Update the content shown in the experience section of your portfolio.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('experience.update') }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit Experience</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <x-image-cropper name="profile" label="Profile" :image-url="$profileUrl" />
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="title">Title</label>
                                    <input id="title" name="title" type="text"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title', $experience->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description"
                                        class="summernote-simple form-control @error('description') is-invalid @enderror"
                                        required>{{ old('description', $experience->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="phone_icon">Phone Icon</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i id="phone-icon-preview"
                                                    class="{{ old('phone_icon', $experience->phone_icon) }}"></i></div>
                                        </div>
                                        <input id="phone_icon" name="phone_icon" type="text"
                                            class="form-control @error('phone_icon') is-invalid @enderror"
                                            value="{{ old('phone_icon', $experience->phone_icon) }}" placeholder="fas fa-phone" required>
                                    </div>
                                    @error('phone_icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Enter a Font Awesome class, e.g. fas fa-phone.</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="phone_number">Phone Number</label>
                                    <input id="phone_number" name="phone_number" type="text"
                                        class="form-control @error('phone_number') is-invalid @enderror"
                                        value="{{ old('phone_number', $experience->phone_number) }}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="email_icon">Email Icon</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i id="email-icon-preview"
                                                    class="{{ old('email_icon', $experience->email_icon) }}"></i></div>
                                        </div>
                                        <input id="email_icon" name="email_icon" type="text"
                                            class="form-control @error('email_icon') is-invalid @enderror"
                                            value="{{ old('email_icon', $experience->email_icon) }}" placeholder="fas fa-envelope" required>
                                    </div>
                                    @error('email_icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Enter a Font Awesome class, e.g. fas fa-envelope.</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="email_address">Email Address</label>
                                    <input id="email_address" name="email_address" type="email"
                                        class="form-control @error('email_address') is-invalid @enderror"
                                        value="{{ old('email_address', $experience->email_address) }}" required>
                                    @error('email_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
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
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
            });
        });

        document.getElementById('phone_icon').addEventListener('input', function () {
            document.getElementById('phone-icon-preview').className = this.value.trim();
        });

        document.getElementById('email_icon').addEventListener('input', function () {
            document.getElementById('email-icon-preview').className = this.value.trim();
        });
    </script>
@endpush
