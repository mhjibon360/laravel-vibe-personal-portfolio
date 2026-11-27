@extends('backend.layouts.backend-master')
@section('title', 'Edit Skill')
@section('content')
    <div class="section-header">
        <h1>Skills</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('skills.index') }}">Skills</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Skill</h2>
        <p class="section-lead">Update the details of this portfolio skill.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <form method="POST" action="{{ route('skills.update', $skill) }}" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Skill Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="skill_name">Skill Name</label>
                                <input id="skill_name" name="skill_name" type="text"
                                    class="form-control @error('skill_name') is-invalid @enderror"
                                    value="{{ old('skill_name', $skill->skill_name) }}" required>
                                @error('skill_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input id="slug" name="slug" type="text"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    value="{{ old('slug', $skill->slug) }}" required>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text text-muted">You can edit the slug. Leave it unchanged to keep the current slug.</div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="percentage">Percentage</label>
                                    <div class="input-group">
                                        <input id="percentage" name="percentage" type="number" min="0" max="100"
                                            class="form-control @error('percentage') is-invalid @enderror"
                                            value="{{ old('percentage', $skill->percentage) }}" required>
                                        <div class="input-group-append">
                                            <div class="input-group-text">%</div>
                                        </div>
                                    </div>
                                    @error('percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="color">Color</label>
                                    <input id="color" name="color" type="color"
                                        class="form-control @error('color') is-invalid @enderror"
                                        value="{{ old('color', $skill->color) }}" required>
                                    @error('color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Show this skill on the portfolio</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', $skill->status) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('skills.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
