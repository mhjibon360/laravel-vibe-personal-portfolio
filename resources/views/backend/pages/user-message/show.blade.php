@extends('backend.layouts.backend-master')
@section('title', 'View Message')
@section('content')
    <div class="section-header">
        <h1>User Messages</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('user-messages.index') }}">User Messages</a></div>
            <div class="breadcrumb-item">View</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Message Details</h2>
        <p class="section-lead">Read the message and send a reply.</p>

        <div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $userMessage->subject }}</h4>
                        <div class="card-header-action">
                            <span class="badge {{ $userMessage->status ? 'badge-success' : 'badge-warning' }}">
                                {{ $userMessage->status ? 'Read' : 'Unread' }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <strong>From:</strong> {{ $userMessage->name }} &lt;{{ $userMessage->email }}&gt;<br>
                            <strong>Date:</strong> {{ $userMessage->created_at->format('d M Y, h:i A') }}
                        </div>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($userMessage->message)) !!}
                        </div>
                    </div>
                    <div class="card-footer bg-whitesmoke text-md-right">
                        <a href="{{ route('user-messages.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Reply to {{ $userMessage->name }}</h4>
                    </div>
                    <form method="POST" action="{{ route('user-messages.reply', $userMessage) }}" class="needs-validation" novalidate>
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="reply_subject">Subject</label>
                                <input id="reply_subject" name="reply_subject" type="text"
                                    class="form-control @error('reply_subject') is-invalid @enderror"
                                    value="{{ old('reply_subject', 'Re: ' . $userMessage->subject) }}" required>
                                @error('reply_subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="reply_message">Message</label>
                                <textarea id="reply_message" name="reply_message" rows="6"
                                    class="form-control @error('reply_message') is-invalid @enderror"
                                    required>{{ old('reply_message') }}</textarea>
                                @error('reply_message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer bg-whitesmoke text-md-right">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-reply"></i> Send Reply</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
