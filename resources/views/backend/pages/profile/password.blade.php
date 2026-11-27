@extends('backend.layouts.backend-master')
@section('title', 'Change Password')
@section('content')
    <div class="section-header">
        <h1>Profile</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active">Profile</div>
            <div class="breadcrumb-item">Change Password</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Hi, {{ Auth::user()->name }}!</h2>
        <p class="section-lead">
            Update your password to keep your account secure.
        </p>

        @if (session('status') === 'password-updated')
            <div class="alert alert-success">
                Your password has been updated.
            </div>
        @endif

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Change Password</h4>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Use a strong password you do not use anywhere else.</p>
                            <div class="form-group row align-items-center">
                                <label for="current_password" class="form-control-label col-sm-3 text-md-right">Current Password</label>
                                <div class="col-sm-6 col-md-9">
                                    <input id="current_password" name="current_password" type="password"
                                        class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                        autocomplete="current-password" required>
                                    @error('current_password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <label for="password" class="form-control-label col-sm-3 text-md-right">New Password</label>
                                <div class="col-sm-6 col-md-9">
                                    <input id="password" name="password" type="password"
                                        class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                        autocomplete="new-password" required>
                                    @error('password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <label for="password_confirmation" class="form-control-label col-sm-3 text-md-right">Confirm Password</label>
                                <div class="col-sm-6 col-md-9">
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="form-control" autocomplete="new-password" required>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <button class="btn btn-primary">Update Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
