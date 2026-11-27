@extends('backend.layouts.backend-master')
@section('title', 'Portfolio Items')
@section('content')
    <div class="section-header">
        <h1>Portfolio Items</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Portfolio Items</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage Portfolio Items</h2>
        <p class="section-lead">Showcase your work and organize it by category.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Portfolio Item List</h4>
                        <div class="card-header-action">
                            <a href="{{ route('portfolio-items.create') }}" class="btn btn-primary">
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
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($portfolioItems as $portfolioItem)
                                        <tr>
                                            <td>{{ $portfolioItems->firstItem() + $loop->index }}</td>
                                            <td>
                                                <img alt="{{ $portfolioItem->title }}" src="{{ \Illuminate\Support\Facades\Storage::url($portfolioItem->image) }}"
                                                    class="img-thumbnail" width="60">
                                            </td>
                                            <td>{{ $portfolioItem->title }}</td>
                                            <td>{{ $portfolioItem->portfolioCategory?->category_name ?? '—' }}</td>
                                            <td><code>{{ $portfolioItem->slug }}</code></td>
                                            <td>
                                                <div class="badge {{ $portfolioItem->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $portfolioItem->status ? 'Active' : 'Inactive' }}
                                                </div>
                                            </td>
                                            <td>{{ $portfolioItem->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('portfolio-items.show', $portfolioItem) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('portfolio-items.edit', $portfolioItem) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('portfolio-items.destroy', $portfolioItem) }}" method="POST"
                                                    class="d-inline delete-portfolio-item-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">No portfolio items found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $portfolioItems->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-portfolio-item-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this portfolio item!',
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
