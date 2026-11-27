<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error') | {{ config('app.name', 'Portfolio') }}</title>
    <link rel="shortcut icon" type="image/ico" href="{{ asset('frontend/images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style-plugin-collection.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
    <style>
        .error-area {
            display: flex;
            align-items: center;
            min-height: 100vh;
            padding: 160px 0 120px;
            background: linear-gradient(180deg, #ffffff 0%, #f5f7ff 100%);
        }

        .error-code {
            font-size: clamp(96px, 18vw, 190px);
            font-weight: 700;
            line-height: .9;
            letter-spacing: -6px;
            color: #190844;
            margin-bottom: 24px;
        }

        .error-code::after {
            content: "";
            display: block;
            width: 90px;
            height: 6px;
            margin: 24px auto 0;
            border-radius: 6px;
            background-color: #ff885e;
        }

        .error-title {
            font-size: 36px;
            font-weight: 600;
            color: #190844;
            margin-bottom: 16px;
        }

        .error-message {
            max-width: 620px;
            margin: 0 auto 32px;
            font-size: 18px;
            font-weight: 600;
            color: #6c757d;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: center;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg main_menu" id="main_menu_area">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('frontend/images/logo.png') }}" alt="{{ config('app.name', 'Portfolio') }}">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="far fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#home-page">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about-page">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#portfolio-page">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#skills-page">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#blog-page">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact-page">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="error-area">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="error-code" aria-hidden="true">@yield('code', '404')</div>
                    <div class="section-title mb-0">
                        <h1 class="title error-title">@yield('heading', 'Something went wrong')</h1>
                        <p class="error-message">@yield('message')</p>
                    </div>
                    <div class="error-actions">
                        <a href="{{ route('home') }}" class="button-primary mouse-dir">Back to Home <span
                                class="dir-part"></span></a>
                        <a href="{{ route('home') }}#contact-page" class="button-primary-trans">Contact Me</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer-bottom text-center">
        <div class="container">
            <p class="mb-0">Copyright {{ date('Y') }} {{ config('app.name', 'Portfolio') }}. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('frontend/js/vendor/jquery-min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/vendor/modernizr.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
</body>

</html>
