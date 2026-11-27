@extends('backend.layouts.backend-master')
@section('title', 'Maintenance Mode')
@section('content')
    <div class="section-header">
        <h1>Maintenance Mode</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Maintenance Mode</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Maintenance Mode</h2>
        <p class="section-lead">Control public site availability while you perform updates.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Site Status</h4>
                    </div>
                    <form method="POST" action="{{ route('maintenance.update') }}" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="alert {{ $setting->maintenance_mode ? 'alert-warning' : 'alert-success' }}">
                                <div class="alert-title">Current Status: {{ $setting->maintenance_mode ? 'Maintenance ON' : 'Live' }}</div>
                                {{ $setting->maintenance_mode
                                    ? 'Public pages show the maintenance page for every visitor. Admin routes remain accessible while logged in.'
                                    : 'Your website is publicly accessible.' }}
                            </div>

                            <div class="form-group">
                                <label class="d-block">Maintenance Mode</label>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" name="maintenance_mode" value="1" class="custom-switch-input"
                                        {{ old('maintenance_mode', $setting->maintenance_mode) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">
                                        {{ $setting->maintenance_mode ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </label>
                                @error('maintenance_mode')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-text text-muted">
                                When enabled, public pages return a 503 maintenance response. Use this during deployments or major updates.
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
