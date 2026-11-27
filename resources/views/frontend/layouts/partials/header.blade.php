@php
    $logo = $setting?->header_logo ?: $setting?->logo_light;
    $logoUrl = $logo ? \Illuminate\Support\Facades\Storage::url($logo) : asset('frontend/images/logo.png');
@endphp
<nav class="navbar navbar-expand-lg main_menu" id="main_menu_area">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ $logoUrl }}" alt="{{ $setting->site_name ?? config('app.name', 'Portfolio') }}">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="far fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ request()->routeIs('home') ? '#home-page' : route('home').'#home-page' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ request()->routeIs('home') ? '#about-page' : route('home').'#about-page' }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ request()->routeIs('home') ? '#portfolio-page' : route('home').'#portfolio-page' }}">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ request()->routeIs('home') ? '#skills-page' : route('home').'#skills-page' }}">Skills</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ request()->routeIs('home') ? '#blog-page' : route('home').'#blog-page' }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ request()->routeIs('home') ? '#contact-page' : route('home').'#contact-page' }}">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
