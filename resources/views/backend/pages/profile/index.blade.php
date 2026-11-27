@extends('backend.layouts.backend-master')
@section('title', 'Profile')
@php
    $user = Auth::user();
    $profileImage = $user->profile
        ? \Illuminate\Support\Facades\Storage::url($user->profile)
        : Avatar::create($user->name)->setDimension(150)->toBase64();
@endphp
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap-social/bootstrap-social.css') }}">
@endpush
@section('content')
    <div class="section-header">
        <h1>Profile</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Profile</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Hi, {{ $user->name }}!</h2>
        <p class="section-lead">
            Change information about yourself on this page.
        </p>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success">
                Profile updated successfully.
            </div>
        @endif

        <div class="row mt-sm-4">
            <div class="col-12 col-md-12 col-lg-5">
                <div class="card profile-widget">
                    <div class="profile-widget-header">
                        <img alt="{{ $user->name }}" src="{{ $profileImage }}" class="rounded-circle profile-widget-picture">
                        <div class="profile-widget-items">
                            <div class="profile-widget-item">
                                <div class="profile-widget-item-label">Posts</div>
                                <div class="profile-widget-item-value">187</div>
                            </div>
                            <div class="profile-widget-item">
                                <div class="profile-widget-item-label">Followers</div>
                                <div class="profile-widget-item-value">6,8K</div>
                            </div>
                            <div class="profile-widget-item">
                                <div class="profile-widget-item-label">Following</div>
                                <div class="profile-widget-item-value">2,1K</div>
                            </div>
                        </div>
                    </div>
                    <div class="profile-widget-description">
                        <div class="profile-widget-name">{{ $user->name }}
                            <div class="text-muted d-inline font-weight-normal">
                                <div class="slash"></div> Web Developer
                            </div>
                        </div>
                        @if ($user->username)
                            <div class="text-muted">{{ '@'.$user->username }}</div>
                        @endif
                        {{ $user->email }}
                    </div>
                    <div class="card-footer text-center">
                        <div class="font-weight-bold mb-2">Follow On</div>
                        <a href="#" class="btn btn-social-icon btn-facebook mr-1">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-social-icon btn-twitter mr-1">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-social-icon btn-github mr-1">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="btn btn-social-icon btn-instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-7">
                <div class="card">
                    <form method="POST" action="{{ route('profile.update') }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PATCH')
                        <div class="card-header">
                            <h4>Edit Profile</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="name">Name</label>
                                    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">
                                            Please fill in the name
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="username">Username</label>
                                    <input id="username" name="username" type="text" class="form-control @error('username') is-invalid @enderror"
                                        value="{{ old('username', $user->username) }}">
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="email">Email</label>
                                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="invalid-feedback">
                                            Please fill in the email
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="profile">Profile Image</label>
                                    <div class="mb-3">
                                        <img alt="{{ $user->name }}" src="{{ $profileImage }}" class="rounded-circle" width="80" height="80">
                                    </div>
                                    <div class="custom-file">
                                        <input id="profile" name="profile" type="file" class="custom-file-input @error('profile') is-invalid @enderror">
                                        <label class="custom-file-label" for="profile">Choose File</label>
                                    </div>
                                    @error('profile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">
                                            JPG, PNG, JPEG or WEBP. Maximum size 2MB.
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <a href="{{ route('password') }}" class="btn btn-secondary">Change Password</a>
                            <button class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script>
        document.getElementById('profile').addEventListener('change', function () {
            this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
        });
    </script>
@endpush
