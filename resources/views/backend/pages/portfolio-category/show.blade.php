@extends('backend.layouts.backend-master')
@section('title', 'Category Details')
@section('content')
    <div class="section-header">
        <h1>Portfolio Categories</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('portfolio-categories.index') }}">Portfolio Categories</a></div>
            <div class="breadcrumb-item">Detail</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Category Details</h2>
        <p class="section-lead">Preview all information for this portfolio category.</p>

        <div class="row mt-sm-4">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $portfolioCategory->category_name }}</h4>
                        <div class="card-header-action">
                            <a href="{{ route('portfolio-categories.edit', $portfolioCategory) }}" class="btn btn-warning">Edit</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-md">
                            <tr>
                                <th>Category Name</th>
                                <td>{{ $portfolioCategory->category_name }}</td>
                            </tr>
                            <tr>
                                <th>Category Slug</th>
                                <td><code>{{ $portfolioCategory->category_slug }}</code></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <div class="badge {{ $portfolioCategory->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $portfolioCategory->status ? 'Active' : 'Inactive' }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $portfolioCategory->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $portfolioCategory->updated_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('portfolio-categories.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
