@extends('backend.layouts.backend-master')
@section('title', 'User Messages')
@section('content')
    <div class="section-header">
        <h1>User Messages</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">User Messages</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Manage User Messages</h2>
        <p class="section-lead">View, reply, and manage messages from users.</p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Messages</h4>
                        <div class="card-header-action">
                            <form id="bulk-action-form" method="POST" action="{{ route('user-messages.bulk-destroy') }}" class="d-inline">
                                @csrf
                                <div class="input-group">
                                    <select class="form-control" id="bulk-action-select" name="action" style="width: 180px;">
                                        <option value="">Action For Selected</option>
                                        <option value="mark-read">Mark as Read</option>
                                        <option value="delete">Delete Permanently</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary" id="bulk-action-btn">Apply</button>
                                    </div>
                                </div>
                                <div id="bulk-ids-container"></div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            <div class="custom-checkbox custom-control">
                                                <input type="checkbox" data-checkboxes="mygroup" data-checkbox-role="dad" class="custom-control-input" id="checkbox-all">
                                                <label for="checkbox-all" class="custom-control-label">&nbsp;</label>
                                            </div>
                                        </th>
                                        <th>Name</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($userMessages as $userMessage)
                                        <tr class="{{ $userMessage->status ? '' : 'font-weight-bold' }}">
                                            <td class="p-0 text-center">
                                                <div class="custom-checkbox custom-control">
                                                    <input type="checkbox" data-checkboxes="mygroup" class="custom-control-input message-checkbox" id="checkbox-{{ $userMessage->id }}" value="{{ $userMessage->id }}">
                                                    <label for="checkbox-{{ $userMessage->id }}" class="custom-control-label">&nbsp;</label>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $userMessage->name }}
                                                <div class="text-muted text-small">{{ $userMessage->email }}</div>
                                            </td>
                                            <td>{{ \Illuminate\Support\Str::limit($userMessage->subject, 50) }}</td>
                                            <td>
                                                <div class="badge {{ $userMessage->status ? 'badge-success' : 'badge-warning' }}">
                                                    {{ $userMessage->status ? 'Read' : 'Unread' }}
                                                </div>
                                            </td>
                                            <td>{{ $userMessage->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('user-messages.show', $userMessage) }}" class="btn btn-info btn-sm">View</a>
                                                <form action="{{ route('user-messages.destroy', $userMessage) }}" method="POST" class="d-inline delete-message-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No messages found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        {{ $userMessages->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/sweetalert/sweetalert.min.js') }}"></script>
    <script>
        document.querySelectorAll('.delete-message-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                swal({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this message!',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(function (willDelete) {
                    if (willDelete) { form.submit(); }
                });
            });
        });

        document.getElementById('bulk-action-form').addEventListener('submit', function (event) {
            event.preventDefault();
            var action = document.getElementById('bulk-action-select').value;
            var checked = document.querySelectorAll('.message-checkbox:checked');
            if (!action) { swal('Error', 'Please select an action.', 'error'); return; }
            if (checked.length === 0) { swal('Error', 'Please select at least one message.', 'error'); return; }

            var form = this;
            var container = document.getElementById('bulk-ids-container');
            container.innerHTML = '';
            checked.forEach(function (cb) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });

            if (action === 'delete') {
                form.action = '{{ route('user-messages.bulk-destroy') }}';
                swal({
                    title: 'Are you sure?',
                    text: 'Selected messages will be deleted permanently!',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(function (willDelete) {
                    if (willDelete) { form.submit(); }
                });
            } else if (action === 'mark-read') {
                form.action = '{{ route('user-messages.bulk-mark-read') }}';
                form.submit();
            }
        });
    </script>
@endpush
