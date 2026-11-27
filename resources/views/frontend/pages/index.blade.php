@extends('frontend.layouts.frontend_master')

@section('title', $setting->site_name ?? config('app.name', 'Portfolio'))

@section('content')
    @php
        $heroBg = ! empty($homeHero?->bg_image)
            ? (\Illuminate\Support\Str::startsWith($homeHero->bg_image, ['http://', 'https://', '/storage/', 'storage/'])
                ? asset(ltrim($homeHero->bg_image, '/'))
                : asset('storage/'.ltrim($homeHero->bg_image, '/')))
            : null;
    @endphp
    <header class="header-area parallax-bg" id="home-page" @if ($heroBg) style="background-image: url('{{ $heroBg }}'); background-size: cover; background-position: center;" @endif>
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="header-text">
                        <h3 class="typer-title wow fadeInUp" data-wow-delay="0.2s">{{ $homeHero->title ?? "I'm a Designer" }}</h3>
                        <h1 class="title wow fadeInUp" data-wow-delay="0.3s">{{ $homeHero->name ?? 'Hi, I am' }}</h1>
                        <div class="desc wow fadeInUp" data-wow-delay="0.4s">
                            {!! $homeHero->details ?? '' !!}
                        </div>
                        @if (! empty($homeHero?->btn_text))
                            <a href="{{ $homeHero->btn_link ?? '#contact-page' }}" class="button-dark mouse-dir wow fadeInUp" data-wow-delay="0.5s"
                                @if (! empty($homeHero->btn_color)) style="background-color: {{ $homeHero->btn_color }}; border-color: {{ $homeHero->btn_color }};" @endif>
                                {{ $homeHero->btn_text }} <span class="dir-part"></span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="service-area section-padding-top" id="about-page">
        <div class="container">
            <div class="row">
                @forelse ($features as $feature)
                    <div class="col-lg-4 {{ ! $loop->first ? 'd-none d-lg-block' : '' }}">
                        <div class="single-service">
                            <h3 class="title wow fadeInRight" data-wow-delay="0.3s">{{ $feature->title }}</h3>
                            <div class="desc wow fadeInRight" data-wow-delay="0.4s">
                                <p>{!! nl2br(e($feature->description)) !!}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><p class="text-center">No features available.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="about-area section-padding-top">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-lg-6">
                    <figure class="about-image">
                        <img src="{{ ! empty($about?->image) ? (\Illuminate\Support\Str::startsWith($about->image, ['http://', 'https://', '/']) ? asset(ltrim($about->image, '/')) : asset('storage/'.ltrim($about->image, '/'))) : asset('frontend/images/about-image.png') }}" alt="" class="wow fadeInUp" data-wow-delay="0.3s">
                    </figure>
                </div>
                <div class="col-lg-6">
                    <div class="about-text">
                        <h3 class="title wow fadeInUp" data-wow-delay="0.3s">{{ $about->title ?? 'About Me' }}</h3>
                        <div class="sub-title wow fadeInUp" data-wow-delay="0.4s">
                            <p>{{ $about->subtitle ?? '' }}</p>
                        </div>
                        <div class="desc wow fadeInUp" data-wow-delay="0.4s">
                            @if (! empty($about?->description_1))
                                <p>{!! nl2br(e($about->description_1)) !!}</p>
                            @endif
                            @if (! empty($about?->description_2))
                                <p>{!! nl2br(e($about->description_2)) !!}</p>
                            @endif
                        </div>
                        <a href="{{ ! empty($about?->resume_file) ? route('resume.download') : '#' }}" class="button-primary-trans mouse-dir wow fadeInUp" data-wow-delay="0.5s">
                            <span class="icon"><i class="fal fa-download"></i></span>
                            <span class="text">{{ $about->button_text ?? 'Download Resume' }}</span>
                            <span class="dir-part"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="portfolio-area section-padding-top" id="portfolio-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 text-center">
                    <div class="section-title">
                        <h3 class="title">{{ $siteCaption->portfolio_title ?? 'Latest Portfolio' }}</h3>
                        <div class="desc">{!! $siteCaption->portfolio_desc ?? '' !!}</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <ul class="filter-menu">
                        <li class="active" data-filter="*">All Projects</li>
                        @foreach ($portfolioCategories as $category)
                            <li data-filter=".cat-{{ $category->id }}">{{ $category->category_name }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="portfolio-wrapper">
                <div class="row portfolios">
                    @foreach ($portfolioItems as $item)
                        <div data-wow-delay="0.3s" class="col-md-6 col-lg-4 filter-item cat-{{ $item->portfolio_categories_id }}">
                            <div class="single-portfolio">
                                <figure class="portfolio-image">
                                    @php $itemImage = \Illuminate\Support\Str::startsWith($item->image, ['http://', 'https://', '/']) ? asset(ltrim($item->image, '/')) : asset('storage/'.ltrim($item->image, '/')); @endphp
                                    <img src="{{ $itemImage }}" alt="{{ $item->title }}">
                                </figure>
                                <div class="portfolio-content">
                                    <a href="{{ $itemImage }}" data-lity class="icon"><i class="fas fa-plus"></i></a>
                                    <h4 class="title"><a href="#portfolio-page">{{ $item->title }}</a></h4>
                                    <div class="desc"><p>{{ \Illuminate\Support\Str::limit(strip_tags($item->desc), 80) }}</p></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="skills-area section-padding-top" id="skills-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="section-title">
                                <h3 class="title">{{ $siteCaption->skill_title ?? 'Skills' }}</h3>
                                <div class="desc">{!! $siteCaption->skill_desc ?? '' !!}</div>
                            </div>
                        </div>
                    </div>
                    <div class="row skills">
                        @foreach ($skills as $skill)
                            <div class="col-sm-6">
                                <div class="bar_group wow fadeInUp" data-wow-delay="0.3s" data-max="100">
                                    <div class="title">{{ $skill->skill_name }}</div>
                                    <div class="bar_group__bar thick elastic" data-value="{{ $skill->percentage }}" data-color="{{ $skill->color ?: '#558bff' }}"
                                        data-tooltip="true" data-show-values="false" data-unit="%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <figure class="single-image text-right wow fadeInRight">
                        <img src="{{ ! empty($siteCaption?->skill_img) ? (\Illuminate\Support\Str::startsWith($siteCaption->skill_img, ['http://', 'https://', '/']) ? asset(ltrim($siteCaption->skill_img, '/')) : asset('storage/'.ltrim($siteCaption->skill_img, '/'))) : asset('frontend/images/skill.jpg') }}" alt="">
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <section class="experience-area section-padding">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-lg-6 d-none d-lg-block">
                    <figure class="single-image wow fadeInLeft">
                        <img src="{{ ! empty($experience?->profile) ? (\Illuminate\Support\Str::startsWith($experience->profile, ['http://', 'https://', '/']) ? asset(ltrim($experience->profile, '/')) : asset('storage/'.ltrim($experience->profile, '/'))) : asset('frontend/images/exper.jpg') }}" alt="">
                    </figure>
                </div>
                <div class="col-lg-6">
                    <div class="experience-text">
                        <h3 class="title wow fadeInUp" data-wow-delay="0.3s">{{ $experience->title ?? 'Experience' }}</h3>
                        <div class="desc wow fadeInUp" data-wow-delay="0.4s">{!! $experience->description ?? '' !!}</div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="icon-info wow fadeInUp" data-wow-delay="0.3s">
                                    <div class="icon"><i class="{{ $experience->phone_icon ?? 'fas fa-mobile-android-alt' }}"></i></div>
                                    <h6><a href="tel:{{ preg_replace('/[^+\d]/', '', $experience->phone_number ?? '') }}" class="text">{{ $experience->phone_number ?? '' }}</a></h6>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="icon-info wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="icon"><i class="{{ $experience->email_icon ?? 'fas fa-envelope' }}"></i></div>
                                    <h6><a href="mailto:{{ $experience->email_address ?? '' }}" class="text">{{ $experience->email_address ?? '' }}</a></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonial-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 text-center">
                    <div class="section-title">
                        <h3 class="title">{{ $siteCaption->client_title ?? 'Our client Feedback' }}</h3>
                        <div class="desc">{!! $siteCaption->client_desc ?? '' !!}</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="testimonial-slider">
                        @foreach ($clients as $client)
                            <div class="single-testimonial">
                                <div class="testimonial-header">
                                    <div class="quote"><i class="{{ $client->icon ?: 'fas fa-quote-left' }}"></i></div>
                                    <h5 class="title">{{ $client->name }}</h5>
                                    <h6 class="position">{{ $client->designation }}</h6>
                                </div>
                                <div class="content">{!! $client->comment !!}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="blog-area section-padding-top" id="blog-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 text-center">
                    <div class="section-title">
                        <h3 class="title">{{ $siteCaption->blog_title ?? 'Creative Blog Post' }}</h3>
                        <div class="desc">{!! $siteCaption->blog_desc ?? '' !!}</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="blog-slider">
                        @foreach ($blogPosts as $post)
                            <div class="single-blog">
                                <figure class="blog-image">
                                    <img src="{{ $post->image ? \Illuminate\Support\Facades\Storage::url($post->image) : asset('frontend/images/blog-1.jpg') }}"
                                        alt="{{ $post->title }}">
                                </figure>
                                <div class="blog-content">
                                    <h3 class="title"><a href="{{ route('blog.details', $post) }}">{{ $post->title }}</a></h3>
                                    <div class="desc"><p>{{ \Illuminate\Support\Str::limit(strip_tags($post->description), 120) }}</p></div>
                                    <a href="{{ route('blog.details', $post) }}" class="button-primary-trans mouse-dir">Read More <span class="dir-part"></span> <i class="fal fa-arrow-right"></i></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-area section-padding" id="contact-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 text-center">
                    <div class="section-title">
                        <h3 class="title">{{ $siteCaption->contact_title ?? 'Lets Work Together' }}</h3>
                        <div class="desc">{!! $siteCaption->contact_desc ?? '' !!}</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <form class="contact-form" id="contact-form" method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-box">
                                    <input type="text" name="name" id="form-name" class="input-box" placeholder="Name" value="{{ old('name') }}" required>
                                    <label for="form-name" class="icon lb-name"><i class="fal fa-user"></i></label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-box">
                                    <input type="email" name="email" id="form-email" class="input-box" placeholder="Email" value="{{ old('email') }}" required>
                                    <label for="form-email" class="icon lb-email"><i class="fal fa-envelope"></i></label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-box">
                                    <input type="text" name="subject" id="form-subject" class="input-box" placeholder="Subject" value="{{ old('subject') }}" required>
                                    <label for="form-subject" class="icon lb-subject"><i class="fal fa-check-square"></i></label>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-box">
                                    <textarea class="input-box" id="form-message" placeholder="Message" cols="30" rows="4" name="message" required>{{ old('message') }}</textarea>
                                    <label for="form-message" class="icon lb-message"><i class="fal fa-edit"></i></label>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-box">
                                    <button id="contact-submit" class="button-primary mouse-dir" type="submit" data-sending-text="Sending...">Send Now <span class="dir-part"></span></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('page-scripts')
    @if ($heroTypewriters->isNotEmpty())
        <script>
            $(function () {
                var texts = @json($heroTypewriters->values());
                if (texts.length && $.fn.typer) {
                    var $typer = $('.header-area .typer-title');
                    $typer.data('typer-initialized', true);
                    $typer.typer(texts);
                }
            });
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const contactForm = document.getElementById('contact-form');
            if (!contactForm) {
                return;
            }

            contactForm.addEventListener('submit', function () {
                const submitButton = document.getElementById('contact-submit');
                if (!submitButton || submitButton.disabled) {
                    return;
                }

                submitButton.dataset.originalText = submitButton.textContent;
                submitButton.textContent = submitButton.dataset.sendingText;
                submitButton.classList.add('is-sending');
                submitButton.disabled = true;
            });
        });
    </script>
@endpush
