@extends('frontend.layouts.frontend_master')

@section('title', $blogPost->title.' - '.($setting->site_name ?? config('app.name', 'Portfolio')))

@section('content')
    <header class="site-header parallax-bg">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-sm-8">
                    <h2 class="title">Blog Details</h2>
                </div>
                <div class="col-sm-4">
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Blog Details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="blog-details section-padding">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h2 class="head-title">{{ $blogPost->title }}</h2>
                    <div class="blog-meta">
                        <div class="single-meta">
                            <div class="meta-title">Published</div>
                            <h4 class="meta-value"><a href="#">{{ $blogPost->created_at?->format('d F, Y') }}</a></h4>
                        </div>
                        <div class="single-meta">
                            <div class="meta-title">Category</div>
                            <h4 class="meta-value">
                                @if ($blogPost->category)
                                    <a href="{{ route('blog.category', $blogPost->category) }}">{{ $blogPost->category->category_name }}</a>
                                @else
                                    <span>Uncategorized</span>
                                @endif
                            </h4>
                        </div>
                        <div class="single-meta">
                            <div class="meta-title">Views</div>
                            <h4 class="meta-value">{{ number_format($blogPost->views_count) }} Views</h4>
                        </div>
                    </div>
                    <figure class="image-block">
                        <img src="{{ $blogPost->image ? \Illuminate\Support\Facades\Storage::url($blogPost->image) : asset('frontend/images/blog-block-image.jpg') }}"
                            alt="{{ $blogPost->title }}">
                    </figure>
                    <div class="description">
                        {!! $blogPost->description !!}
                    </div>
                    @if (! empty($tags))
                        <div class="blog-tags">
                            <span class="blog-tags-label"><i class="fal fa-tags"></i> Tags</span>
                            @foreach ($tags as $tag)
                                <a href="{{ route('blog.tag', ['tag' => $tag]) }}" class="blog-tag">{{ $tag }}</a>
                            @endforeach
                        </div>
                    @endif
                    <div class="single-navigation">
                        @if ($previousPost)
                            <a href="{{ route('blog.details', $previousPost) }}" class="nav-link"><span class="icon"><i class="fal fa-angle-left"></i></span><span class="text">{{ \Illuminate\Support\Str::limit($previousPost->title, 45) }}</span></a>
                        @else
                            <span class="nav-link"></span>
                        @endif
                        @if ($nextPost)
                            <a href="{{ route('blog.details', $nextPost) }}" class="nav-link"><span class="text">{{ \Illuminate\Support\Str::limit($nextPost->title, 45) }}</span><span class="icon"><i class="fal fa-angle-right"></i></span></a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="quote-area section-padding-bottom">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="quote-box">
                        <div class="row ">
                            <div class="col-lg-6 offset-lg-3">
                                <div class="quote-content">
                                    <h3 class="title">Your Journey Today</h3>
                                    <div class="desc">
                                        <p>{{ $setting->site_tagline ?? 'Have a project in mind? Let\'s work together.' }}</p>
                                    </div>
                                    <a href="{{ route('home') }}#contact-page" class="button-orange mouse-dir">Get Started <span class="dir-part"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
