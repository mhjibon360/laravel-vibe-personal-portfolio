@extends('backend.layouts.backend-master')
@section('title', 'Edit Home Hero')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css') }}">
@endpush
@section('content')
    @php
        $bgImageUrl = $homeHero->bg_image ? \Illuminate\Support\Facades\Storage::url($homeHero->bg_image) : null;
    @endphp
    <div class="section-header">
        <h1>Home Hero</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Home Hero</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Home Hero</h2>
        <p class="section-lead">Update the hero section content displayed on the home page.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('home-hero.update') }}" class="needs-validation"
                    enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Hero Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="title">Title</label>
                                    <input id="title" name="title" type="text"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title', $homeHero->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="name">Name</label>
                                    <input id="name" name="name" type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $homeHero->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="details">Details</label>
                                    <textarea id="details" name="details"
                                        class="summernote form-control @error('details') is-invalid @enderror"
                                        required>{{ old('details', $homeHero->details) }}</textarea>
                                    @error('details')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4 col-12">
                                    <label for="btn_text">Button Text</label>
                                    <input id="btn_text" name="btn_text" type="text"
                                        class="form-control @error('btn_text') is-invalid @enderror"
                                        value="{{ old('btn_text', $homeHero->btn_text) }}">
                                    @error('btn_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-4 col-12">
                                    <label for="btn_color">Button Color</label>
                                    <div class="input-group colorpickerinput">
                                        <input id="btn_color" name="btn_color" type="text"
                                            class="form-control @error('btn_color') is-invalid @enderror"
                                            value="{{ old('btn_color', $homeHero->btn_color) }}">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                                <i class="fas fa-fill-drip"></i>
                                            </div>
                                        </div>
                                        @error('btn_color')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group col-md-4 col-12">
                                    <label for="btn_link">Button Link</label>
                                    <input id="btn_link" name="btn_link" type="text"
                                        class="form-control @error('btn_link') is-invalid @enderror"
                                        value="{{ old('btn_link', $homeHero->btn_link) }}">
                                    @error('btn_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="bg_image">Background Image</label>
                                    @if ($bgImageUrl)
                                        <div class="mb-3">
                                            <img alt="Background image" src="{{ $bgImageUrl }}" class="img-thumbnail"
                                                width="200">
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input id="bg_image" name="bg_image" type="file"
                                            class="custom-file-input @error('bg_image') is-invalid @enderror">
                                        <label class="custom-file-label" for="bg_image">Choose File</label>
                                    </div>
                                    @error('bg_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">JPG, PNG, JPEG or WEBP. Maximum size 2MB. Leave empty to keep the current image.</div>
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
    <script src="{{ asset('backend/assets/modules/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js') }}"></script>
    <script>
        $(".colorpickerinput").colorpicker({
            format: 'hex',
            component: '.input-group-append',
        });
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
            });
        });
    </script>
@endpush
