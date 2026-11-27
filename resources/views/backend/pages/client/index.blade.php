@extends('backend.layouts.backend-master')
@section('title', 'Clients')
@section('content')
    <div class="section-header">
        <h1>Clients</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Clients</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage Clients</h2>
        <p class="section-lead">Add, edit, and manage client testimonials on your portfolio.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Client List</h4>
                        <div class="card-header-action">
                            <a href="{{ route('clients.create') }}" class="btn btn-primary">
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
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Comment</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($clients as $client)
                                        <tr>
                                            <td>{{ $clients->firstItem() + $loop->index }}</td>
                                            <td>
                                                @if ($client->client_image)
                                                    <img alt="{{ $client->name }}" src="{{ \Illuminate\Support\Facades\Storage::url($client->client_image) }}" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                                @else
                                                    <div class="text-muted">—</div>
                                                @endif
                                            </td>
                                            <td>{{ $client->name }}</td>
                                            <td>{{ $client->designation }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($client->comment, 50) }}</td>
                                            <td>
                                                <div class="badge {{ $client->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $client->status ? 'Active' : 'Inactive' }}
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('clients.show', $client) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline delete-client-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No clients found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $clients->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-client-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this client!',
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
