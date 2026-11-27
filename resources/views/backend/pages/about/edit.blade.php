@extends('backend.layouts.backend-master')
@section('title', 'About')
@section('content')
    @php
        $imageUrl = $about->image ? \Illuminate\Support\Facades\Storage::url($about->image) : null;
        $resumeUrl = $about->resume_file ? \Illuminate\Support\Facades\Storage::url($about->resume_file) : null;
    @endphp
    <div class="section-header">
        <h1>About</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">About</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">About Content</h2>
        <p class="section-lead">Update the content shown in the about section of your portfolio.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('about.update') }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit About</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="title">Title</label>
                                    <input id="title" name="title" type="text" class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title', $about->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="subtitle">Subtitle</label>
                                    <input id="subtitle" name="subtitle" type="text" class="form-control @error('subtitle') is-invalid @enderror"
                                        value="{{ old('subtitle', $about->subtitle) }}" required>
                                    @error('subtitle')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="description_1">Description 1</label>
                                    <textarea id="description_1" name="description_1" rows="4"
                                        class="form-control @error('description_1') is-invalid @enderror" required>{{ old('description_1', $about->description_1) }}</textarea>
                                    @error('description_1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="description_2">Description 2</label>
                                    <textarea id="description_2" name="description_2" rows="4"
                                        class="form-control @error('description_2') is-invalid @enderror" required>{{ old('description_2', $about->description_2) }}</textarea>
                                    @error('description_2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <x-image-cropper name="image" label="Image" :image-url="$imageUrl" />
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="resume_file">Resume File</label>
                                    @if ($resumeUrl)
                                        <div class="mb-3">
                                            <a href="{{ $resumeUrl }}" target="_blank" rel="noopener">View current resume</a>
                                        </div>
                                    @else
                                        <div class="text-muted mb-3">No resume uploaded.</div>
                                    @endif
                                    <div class="custom-file">
                                        <input id="resume_file" name="resume_file" type="file"
                                            class="custom-file-input @error('resume_file') is-invalid @enderror">
                                        <label class="custom-file-label" for="resume_file">Choose File</label>
                                    </div>
                                    @error('resume_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">PDF only. Maximum size 5MB.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="button_text">Button Text</label>
                                    <input id="button_text" name="button_text" type="text"
                                        class="form-control @error('button_text') is-invalid @enderror"
                                        value="{{ old('button_text', $about->button_text) }}" required>
                                    @error('button_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label>Status</label>
                                    <div class="control-label">Show this section on the portfolio</div>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" id="is_active" name="is_active" value="1" class="custom-switch-input"
                                            {{ old('is_active', $about->is_active) ? 'checked' : '' }}>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Active</span>
                                    </label>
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
    <script>
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
            });
        });
    </script>
@endpush
