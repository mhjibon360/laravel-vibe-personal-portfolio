<nav class="navbar navbar-expand-lg main-navbar">
    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
            <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
        </ul>
        <div class="search-element">
            <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="250">
            <button class="btn" type="submit"><i class="fas fa-search"></i></button>
            <div class="search-backdrop"></div>
        </div>
    </form>
    <ul class="navbar-nav navbar-right">
        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
                <span class="message-icon">
                    <i class="far fa-envelope"></i>
                    @if ($unreadMessagesCount)
                        <span class="badge badge-danger badge-counter">{{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}</span>
                    @endif
                </span>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right">
                <div class="dropdown-header">Unread Messages</div>
                <div class="dropdown-list-content dropdown-list-message is-end dropdown-list-content-auto">
                    @forelse ($unreadMessages as $unreadMessage)
                        <a href="{{ route('user-messages.show', $unreadMessage) }}" class="dropdown-item dropdown-item-unread">
                            <div class="dropdown-item-avatar">
                                <img alt="{{ $unreadMessage->name }}"
                                    src="{{ Avatar::create($unreadMessage->name)->setDimension(40)->toBase64() }}"
                                    class="rounded-circle">
                            </div>
                            <div class="dropdown-item-desc">
                                <b>{{ $unreadMessage->name }}</b>
                                <p>{{ \Illuminate\Support\Str::limit($unreadMessage->subject, 50) }}</p>
                                <div class="time">{{ $unreadMessage->created_at->diffForHumans() }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="dropdown-item text-center text-muted">No unread messages.</div>
                    @endforelse
                </div>
                <div class="dropdown-footer text-center">
                    <a href="{{ route('user-messages.index') }}">View All <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <img alt="{{ auth()->user()->name }}"
                    src="{{ auth()->user()->profile ? \Illuminate\Support\Facades\Storage::url(auth()->user()->profile) : Avatar::create(auth()->user()->name)->setDimension(40)->toBase64() }}"
                    class="rounded-circle mr-1">
                <div class="d-sm-none d-lg-inline-block">Hi, {{ auth()->user()->name }}</div>
            </a>
            <div class="dropdown-menu dropdown-menu-right user-dropdown-menu">
                <div class="dropdown-title">{{ auth()->user()->email }}</div>
                <a href="{{ route('profile') }}" class="dropdown-item has-icon">
                    <i class="far fa-user"></i><span>Profile</span>
                </a>
                <a href="{{ route('password') }}" class="dropdown-item has-icon">
                    <i class="fas fa-lock"></i><span>Change Password</span>
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item has-icon text-danger">
                        <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>
