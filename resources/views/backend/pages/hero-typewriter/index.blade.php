@extends('backend.layouts.backend-master')
@section('title', 'Hero Typewriters')
@section('content')
    <div class="section-header">
        <h1>Hero Typewriters</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Hero Typewriters</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage Hero Typewriters</h2>
        <p class="section-lead">Create, edit, and manage hero typewriter texts.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Typewriter List</h4>
                        <div class="card-header-action">
                            <a href="{{ route('hero-typewriters.create') }}" class="btn btn-primary">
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
                                        <th>Text</th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($heroTypewriters as $heroTypewriter)
                                        <tr>
                                            <td>{{ $heroTypewriters->firstItem() + $loop->index }}</td>
                                            <td>
                                                @forelse (array_filter(array_map('trim', explode(',', (string) $heroTypewriter->text))) as $tag)
                                                    <span class="badge badge-light">{{ $tag }}</span>
                                                @empty
                                                    <span class="text-muted">—</span>
                                                @endforelse
                                            </td>
                                            <td>{{ $heroTypewriter->slug }}</td>
                                            <td>
                                                <div class="badge {{ $heroTypewriter->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $heroTypewriter->status ? 'Active' : 'Inactive' }}
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('hero-typewriters.show', $heroTypewriter) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('hero-typewriters.edit', $heroTypewriter) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('hero-typewriters.destroy', $heroTypewriter) }}" method="POST" class="d-inline delete-typewriter-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No typewriter texts found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $heroTypewriters->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-typewriter-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this typewriter text!',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(function (willDelete) {
                    if (willDelete) { form.submit(); }
                });
            });
        });
    </script>
@endpush
