@extends('backend.layouts.backend-master')
@section('title', 'Client Details')
@section('content')
    <div class="section-header">
        <h1>Clients</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('clients.index') }}">Clients</a></div>
            <div class="breadcrumb-item">Detail</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Client Details</h2>
        <p class="section-lead">Preview all information for this client testimonial.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $client->name }}</h4>
                        <div class="card-header-action">
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">Edit</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($client->client_image)
                            <div class="text-center mb-4">
                                <img alt="{{ $client->name }}" src="{{ \Illuminate\Support\Facades\Storage::url($client->client_image) }}" class="img-thumbnail" width="150">
                            </div>
                        @endif
                        <table class="table table-bordered table-md">
                            <tr>
                                <th>Name</th>
                                <td>{{ $client->name }}</td>
                            </tr>
                            <tr>
                                <th>Slug</th>
                                <td><code>{{ $client->slug }}</code></td>
                            </tr>
                            <tr>
                                <th>Designation</th>
                                <td>{{ $client->designation }}</td>
                            </tr>
                            <tr>
                                <th>Icon</th>
                                <td>
                                    @if ($client->icon)
                                        <i class="{{ $client->icon }}"></i> <code>{{ $client->icon }}</code>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Comment</th>
                                <td>{!! $client->comment !!}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <div class="badge {{ $client->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $client->status ? 'Active' : 'Inactive' }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $client->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $client->updated_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
