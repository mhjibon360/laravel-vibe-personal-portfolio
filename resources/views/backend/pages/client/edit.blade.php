@extends('backend.layouts.backend-master')
@section('title', 'Edit Client')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
@endpush
@section('content')
    @php
        $imageUrl = $client->client_image ? \Illuminate\Support\Facades\Storage::url($client->client_image) : null;
    @endphp
    <div class="section-header">
        <h1>Clients</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('clients.index') }}">Clients</a></div>
            <div class="breadcrumb-item">Edit</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Edit Client</h2>
        <p class="section-lead">Update the details of this client testimonial.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <form method="POST" action="{{ route('clients.update', $client) }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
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
                                        value="{{ old('name', $client->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="slug">Slug</label>
                                    <input id="slug" name="slug" type="text"
                                        class="form-control @error('slug') is-invalid @enderror"
                                        value="{{ old('slug', $client->slug) }}" required>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">You can edit the slug. Leave it unchanged to keep the current slug.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="designation">Designation</label>
                                    <input id="designation" name="designation" type="text"
                                        class="form-control @error('designation') is-invalid @enderror"
                                        value="{{ old('designation', $client->designation) }}" required>
                                    @error('designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label for="icon">Icon Class</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i id="icon-preview"
                                                    class="{{ old('icon', $client->icon) }}"></i></div>
                                        </div>
                                        <input id="icon" name="icon" type="text"
                                            class="form-control @error('icon') is-invalid @enderror"
                                            value="{{ old('icon', $client->icon) }}" placeholder="fas fa-quote-left">
                                    </div>
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">Enter a Font Awesome class, e.g. fas fa-quote-left.</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label for="client_image">Client Image</label>
                                    @if ($imageUrl)
                                        <div class="mb-3">
                                            <img alt="{{ $client->name }}" src="{{ $imageUrl }}" class="img-thumbnail" width="100">
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input id="client_image" name="client_image" type="file"
                                            class="custom-file-input @error('client_image') is-invalid @enderror">
                                        <label class="custom-file-label" for="client_image">Choose File</label>
                                    </div>
                                    @error('client_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="form-text text-muted">JPG, PNG, JPEG or WEBP. Maximum size 2MB. Leave empty to keep current image.</div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label>Status</label>
                                    <div class="control-label">Show this client on the portfolio</div>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" id="status" name="status" value="1" class="custom-switch-input"
                                            {{ old('status', $client->status) ? 'checked' : '' }}>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Active</span>
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-12">
                                    <label for="comment">Comment</label>
                                    <textarea id="comment" name="comment"
                                        class="summernote-simple form-control @error('comment') is-invalid @enderror" required>{{ old('comment', $client->comment) }}</textarea>
                                    @error('comment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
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
