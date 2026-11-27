@extends('backend.layouts.backend-master')
@section('title', 'Feature Details')
@section('content')
    <div class="section-header">
        <h1>Features</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('features.index') }}">Features</a></div>
            <div class="breadcrumb-item">Detail</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Feature Details</h2>
        <p class="section-lead">Preview all information for this portfolio feature.</p>

        <div class="row mt-sm-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $feature->title }}</h4>
                        <div class="card-header-action">
                            <a href="{{ route('features.edit', $feature) }}" class="btn btn-warning">Edit</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="{{ $feature->icon }} fa-3x text-primary"></i>
                        </div>
                        <table class="table table-bordered table-md">
                            <tr>
                                <th>Title</th>
                                <td>{{ $feature->title }}</td>
                            </tr>
                            <tr>
                                <th>Icon Class</th>
                                <td><code>{{ $feature->icon }}</code></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $feature->description }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <div class="badge {{ $feature->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $feature->status ? 'Active' : 'Inactive' }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Order</th>
                                <td>{{ $feature->order }}</td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $feature->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $feature->updated_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('features.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
