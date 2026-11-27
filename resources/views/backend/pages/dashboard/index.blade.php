@extends('backend.layouts.backend-master')
@section('title', 'Dashboard')
@section('content')
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="fas fa-code"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Skills</h4></div>
                    <div class="card-body">{{ $stats['skills'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger"><i class="fas fa-image"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Portfolio Items</h4></div>
                    <div class="card-body">{{ $stats['portfolio_items'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning"><i class="fas fa-file-alt"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Blog Posts</h4></div>
                    <div class="card-body">{{ $stats['blog_posts'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success"><i class="fas fa-users"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Clients</h4></div>
                    <div class="card-body">{{ $stats['clients'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info"><i class="fas fa-envelope"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Messages</h4></div>
                    <div class="card-body">{{ $stats['messages'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning"><i class="fas fa-envelope-open"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Unread Messages</h4></div>
                    <div class="card-body">{{ $stats['unread_messages'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="fas fa-star"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Features</h4></div>
                    <div class="card-body">{{ $stats['features'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-secondary"><i class="fas fa-tools"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Maintenance</h4></div>
                    <div class="card-body">{{ $setting?->maintenance_mode ? 'ON' : 'OFF' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-md-12 col-12 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4>Recent Messages</h4>
                    <div class="card-header-action">
                        <a href="{{ route('user-messages.index') }}" class="btn btn-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentMessages as $message)
                                    <tr>
                                        <td>
                                            <a href="{{ route('user-messages.show', $message) }}">{{ $message->name }}</a>
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($message->subject, 35) }}</td>
                                        <td>
                                            <div class="badge {{ $message->status ? 'badge-success' : 'badge-warning' }}">
                                                {{ $message->status ? 'Read' : 'Unread' }}
                                            </div>
                                        </td>
                                        <td>{{ $message->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">No messages found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-12 col-12 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4>Recent Blog Posts</h4>
                    <div class="card-header-action">
                        <a href="{{ route('blog-posts.index') }}" class="btn btn-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentPosts as $post)
                                    <tr>
                                        <td><a href="{{ route('blog-posts.edit', $post) }}">{{ \Illuminate\Support\Str::limit($post->title, 30) }}</a></td>
                                        <td>{{ $post->category?->category_name ?? '—' }}</td>
                                        <td>
                                            <div class="badge {{ $post->status ? 'badge-success' : 'badge-danger' }}">
                                                {{ $post->status ? 'Active' : 'Inactive' }}
                                            </div>
                                        </td>
                                        <td>{{ $post->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">No blog posts found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
