<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $setting->meta_title ?? $setting->site_name ?? config('app.name', 'Portfolio'))</title>
    @if (! empty($setting?->meta_description))
        <meta name="description" content="{{ $setting->meta_description }}">
    @endif
    @if (! empty($setting?->meta_keywords))
        <meta name="keywords" content="{{ $setting->meta_keywords }}">
    @endif
    @if (! empty($setting?->robots))
        <meta name="robots" content="{{ $setting->robots }}">
    @endif
    @if (! empty($setting?->canonical_url))
        <link rel="canonical" href="{{ $setting->canonical_url }}">
    @endif
    @if (! empty($setting?->favicon))
        <link rel="shortcut icon" type="image/ico" href="{{ \Illuminate\Support\Facades\Storage::url($setting->favicon) }}" />
    @else
        <link rel="shortcut icon" type="image/ico" href="{{ asset('frontend/images/favicon.png') }}" />
    @endif
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style-plugin-collection.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
    @stack('page-styles')
    @if (! empty($setting?->head_scripts))
        {!! $setting->head_scripts !!}
    @endif
</head>

<body>
    <div class="preloader">
        <img src="{{ asset('frontend/images/preloader.gif') }}" alt="">
    </div>

    @include('frontend.layouts.partials.header')

    <div class="main_wrapper" data-bs-spy="scroll" data-bs-target="#main_menu_area" data-bs-root-margin="0px 0px -40%"
        data-bs-smooth-scroll="true" class="scrollspy-example bg-body-tertiary" tabindex="0">
        @yield('content')
        @include('frontend.layouts.partials.footer')
    </div>

    <script src="{{ asset('frontend/js/vendor/jquery-min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery-plugin-collection.js') }}"></script>
    <script src="{{ asset('frontend/js/vendor/modernizr.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    @stack('page-scripts')
    <x-toastr />
</body>

</html>
