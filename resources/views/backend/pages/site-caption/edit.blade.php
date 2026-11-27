@extends('backend.layouts.backend-master')
@section('title', 'Edit Site Caption')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
@endpush
@section('content')
    @php
        $skillImageUrl = $siteCaption->skill_img ? \Illuminate\Support\Facades\Storage::url($siteCaption->skill_img) : null;
    @endphp
    <div class="section-header">
        <h1>Site Caption</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Site Caption</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Site Caption</h2>
        <p class="section-lead">Update the section captions displayed across the site.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('site-caption.update') }}" class="needs-validation"
                    enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="card">
                        <div class="card-header"><h4>Portfolio Section</h4></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="portfolio_title">Portfolio Title</label>
                                <input id="portfolio_title" name="portfolio_title" type="text"
                                    class="form-control @error('portfolio_title') is-invalid @enderror"
                                    value="{{ old('portfolio_title', $siteCaption->portfolio_title) }}">
                                @error('portfolio_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="portfolio_desc">Portfolio Description</label>
                                <textarea id="portfolio_desc" name="portfolio_desc"
                                    class="summernote form-control @error('portfolio_desc') is-invalid @enderror">{{ old('portfolio_desc', $siteCaption->portfolio_desc) }}</textarea>
                                @error('portfolio_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Skill Section</h4></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="skill_title">Skill Title</label>
                                <input id="skill_title" name="skill_title" type="text"
                                    class="form-control @error('skill_title') is-invalid @enderror"
                                    value="{{ old('skill_title', $siteCaption->skill_title) }}">
                                @error('skill_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="skill_desc">Skill Description</label>
                                <textarea id="skill_desc" name="skill_desc"
                                    class="summernote form-control @error('skill_desc') is-invalid @enderror">{{ old('skill_desc', $siteCaption->skill_desc) }}</textarea>
                                @error('skill_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <x-image-cropper name="skill_img" label="Skill Image" :image-url="$skillImageUrl"
                                    :width="470" :height="440" />
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Client Section</h4></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="client_title">Client Title</label>
                                <input id="client_title" name="client_title" type="text"
                                    class="form-control @error('client_title') is-invalid @enderror"
                                    value="{{ old('client_title', $siteCaption->client_title) }}">
                                @error('client_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="client_desc">Client Description</label>
                                <textarea id="client_desc" name="client_desc"
                                    class="summernote form-control @error('client_desc') is-invalid @enderror">{{ old('client_desc', $siteCaption->client_desc) }}</textarea>
                                @error('client_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Blog Section</h4></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="blog_title">Blog Title</label>
                                <input id="blog_title" name="blog_title" type="text"
                                    class="form-control @error('blog_title') is-invalid @enderror"
                                    value="{{ old('blog_title', $siteCaption->blog_title) }}">
                                @error('blog_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="blog_desc">Blog Description</label>
                                <textarea id="blog_desc" name="blog_desc"
                                    class="summernote form-control @error('blog_desc') is-invalid @enderror">{{ old('blog_desc', $siteCaption->blog_desc) }}</textarea>
                                @error('blog_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><h4>Contact Section</h4></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="contact_title">Contact Title</label>
                                <input id="contact_title" name="contact_title" type="text"
                                    class="form-control @error('contact_title') is-invalid @enderror"
                                    value="{{ old('contact_title', $siteCaption->contact_title) }}">
                                @error('contact_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="contact_desc">Contact Description</label>
                                <textarea id="contact_desc" name="contact_desc"
                                    class="summernote form-control @error('contact_desc') is-invalid @enderror">{{ old('contact_desc', $siteCaption->contact_desc) }}</textarea>
                                @error('contact_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <div class="control-label">Enable site captions</div>
                                <label class="custom-switch mt-2">
                                    <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                        {{ old('status', $siteCaption->status) ? 'checked' : '' }}>
                                    <span class="custom-switch-indicator"></span>
                                    <span class="custom-switch-description">Active</span>
                                </label>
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
    </script>
@endpush
