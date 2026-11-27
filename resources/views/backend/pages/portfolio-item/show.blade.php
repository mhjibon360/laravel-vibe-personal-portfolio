@extends('backend.layouts.backend-master')
@section('title', 'Portfolio Item Detail')
@section('content')
    <div class="section-header">
        <h1>Portfolio Items</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('portfolio-items.index') }}">Portfolio Items</a></div>
            <div class="breadcrumb-item">Detail</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Portfolio Item Detail</h2>
        <p class="section-lead">Full details of the selected portfolio item.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $portfolioItem->title }}</h4>
                        <div class="card-header-action">
                            <a href="{{ route('portfolio-items.edit', $portfolioItem) }}" class="btn btn-warning btn-sm">Edit</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <img alt="{{ $portfolioItem->title }}"
                                src="{{ \Illuminate\Support\Facades\Storage::url($portfolioItem->image) }}"
                                class="img-thumbnail" width="220">
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width: 180px;">Category</th>
                                    <td>{{ $portfolioItem->portfolioCategory?->category_name ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th>Title</th>
                                    <td>{{ $portfolioItem->title }}</td>
                                </tr>
                                <tr>
                                    <th>Slug</th>
                                    <td><code>{{ $portfolioItem->slug }}</code></td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $portfolioItem->desc }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <div class="badge {{ $portfolioItem->status ? 'badge-success' : 'badge-danger' }}">
                                            {{ $portfolioItem->status ? 'Active' : 'Inactive' }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $portfolioItem->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $portfolioItem->updated_at->format('d M Y, H:i') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('portfolio-items.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
