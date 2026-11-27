@extends('backend.layouts.backend-master')
@section('title', 'Features')
@section('content')
    <div class="section-header">
        <h1>Features</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Features</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage Features</h2>
        <p class="section-lead">Add, edit, and arrange the features displayed on your portfolio.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Feature List</h4>
                        <div class="card-header-action">
                            <a href="{{ route('features.create') }}" class="btn btn-primary">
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
                                        <th>Icon</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Order</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($features as $feature)
                                        <tr>
                                            <td>{{ $features->firstItem() + $loop->index }}</td>
                                            <td><i class="{{ $feature->icon }}"></i></td>
                                            <td>{{ $feature->title }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($feature->description, 60) }}</td>
                                            <td>
                                                <div class="badge {{ $feature->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $feature->status ? 'Active' : 'Inactive' }}
                                                </div>
                                            </td>
                                            <td>{{ $feature->order }}</td>
                                            <td>{{ $feature->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('features.show', $feature) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('features.edit', $feature) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('features.destroy', $feature) }}" method="POST" class="d-inline delete-feature-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">No features found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $features->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-feature-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this feature!',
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
