@extends('backend.layouts.backend-master')
@section('title', 'Portfolio Categories')
@section('content')
    <div class="section-header">
        <h1>Portfolio Categories</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Portfolio Categories</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage Categories</h2>
        <p class="section-lead">Organize your portfolio items into categories.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Category List</h4>
                        <div class="card-header-action">
                            <a href="{{ route('portfolio-categories.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add New
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-md">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($portfolioCategories as $portfolioCategory)
                                        <tr>
                                            <td>{{ $portfolioCategories->firstItem() + $loop->index }}</td>
                                            <td>{{ $portfolioCategory->category_name }}</td>
                                            <td><code>{{ $portfolioCategory->category_slug }}</code></td>
                                            <td>
                                                <div class="badge {{ $portfolioCategory->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $portfolioCategory->status ? 'Active' : 'Inactive' }}
                                                </div>
                                            </td>
                                            <td>{{ $portfolioCategory->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('portfolio-categories.show', $portfolioCategory) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('portfolio-categories.edit', $portfolioCategory) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('portfolio-categories.destroy', $portfolioCategory) }}" method="POST"
                                                    class="d-inline delete-category-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No categories found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $portfolioCategories->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-category-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this category!',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(function (willDelete) {
                    if (willDelete) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
