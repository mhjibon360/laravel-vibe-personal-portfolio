@extends('backend.layouts.backend-master')
@section('title', 'Skills')
@section('content')
    <div class="section-header">
        <h1>Skills</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Skills</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage Skills</h2>
        <p class="section-lead">Add, edit, and track the skills displayed on your portfolio.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Skill List</h4>
                        <div class="card-header-action">
                            <a href="{{ route('skills.create') }}" class="btn btn-primary">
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
                                        <th>Skill Name</th>
                                        <th>Slug</th>
                                        <th>Percentage</th>
                                        <th>Color</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($skills as $skill)
                                        <tr>
                                            <td>{{ $skills->firstItem() + $loop->index }}</td>
                                            <td>{{ $skill->skill_name }}</td>
                                            <td><code>{{ $skill->slug }}</code></td>
                                            <td>
                                                <div class="progress progress-sm mb-2">
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $skill->percentage }}%; background-color: {{ $skill->color }};"
                                                        aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                                <span>{{ $skill->percentage }}%</span>
                                            </td>
                                            <td>
                                                <span class="d-inline-block rounded mr-2"
                                                    style="width: 16px; height: 16px; background-color: {{ $skill->color }};"></span>
                                                <code>{{ $skill->color }}</code>
                                            </td>
                                            <td>
                                                <div class="badge {{ $skill->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $skill->status ? 'Active' : 'Inactive' }}
                                                </div>
                                            </td>
                                            <td>{{ $skill->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('skills.show', $skill) }}" class="btn btn-info btn-sm">Detail</a>
                                                <a href="{{ route('skills.edit', $skill) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('skills.destroy', $skill) }}" method="POST" class="d-inline delete-skill-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">No skills found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $skills->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-skill-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this skill!',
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
