@extends('frontend.layouts.frontend_master')

@section('title', $title.' - '.($setting->site_name ?? config('app.name', 'Portfolio')))

@section('content')
    <header class="site-header parallax-bg">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-sm-8">
                    <h2 class="title">Blog Archive</h2>
                </div>
                <div class="col-sm-4">
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>{{ $title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="blog-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3 class="title">{{ $title }}</h3>
                        <div class="desc">
                            <p>{{ $subtitle }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse ($posts as $post)
                    <div class="col-md-6 col-lg-4 blog-archive-col">
                        <div class="single-blog h-100">
                            <figure class="blog-image">
                                <img src="{{ $post->image ? \Illuminate\Support\Facades\Storage::url($post->image) : asset('frontend/images/blog-1.jpg') }}"
                                    alt="{{ $post->title }}">
                            </figure>
                            <div class="blog-content">
                                @if ($post->category)
                                    <span class="blog-archive-meta">{{ $post->category->category_name }}</span>
                                @endif
                                <h3 class="title"><a href="{{ route('blog.details', $post) }}">{{ $post->title }}</a></h3>
                                <div class="desc">
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->description), 120) }}</p>
                                </div>
                                <a href="{{ route('blog.details', $post) }}" class="button-primary-trans mouse-dir">Read More <span class="dir-part"></span> <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="blog-empty">No posts found for this filter.</div>
                    </div>
                @endforelse
            </div>
            <div class="row">
                <div class="col-12 text-center mt-4">
                    <a href="{{ route('home') }}#blog-page" class="button-orange mouse-dir">Back to Blog</a>
                </div>
            </div>
        </div>
    </section>
@endsection
