@extends('backend.layouts.backend-master')
@section('title', 'Show Hero Typewriter')
@section('content')
    <div class="section-header">
        <h1>Hero Typewriters</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('hero-typewriters.index') }}">Hero Typewriters</a></div>
            <div class="breadcrumb-item">Show</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Typewriter Details</h2>
        <p class="section-lead">Review the typewriter text information below.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Typewriter Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Text</label>
                            <p class="form-control-plaintext">
                                @forelse (array_filter(array_map('trim', explode(',', (string) $heroTypewriter->text))) as $tag)
                                    <span class="badge badge-primary">{{ $tag }}</span>
                                @empty
                                    —
                                @endforelse
                            </p>
                        </div>
                        <div class="form-group">
                            <label>Slug</label>
                            <p class="form-control-plaintext">{{ $heroTypewriter->slug }}</p>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <p class="form-control-plaintext">
                                <span class="badge {{ $heroTypewriter->status ? 'badge-success' : 'badge-danger' }}">
                                    {{ $heroTypewriter->status ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('hero-typewriters.index') }}" class="btn btn-secondary">Back</a>
                        <a href="{{ route('hero-typewriters.edit', $heroTypewriter) }}" class="btn btn-primary">Edit Typewriter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
