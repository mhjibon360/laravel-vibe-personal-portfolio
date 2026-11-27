@php
    $footerLogo = $setting?->footer_logo ?: $setting?->logo_light;
    $footerLogoUrl = $footerLogo ? \Illuminate\Support\Facades\Storage::url($footerLogo) : asset('frontend/images/logo.png');
    $plainText = function (?string $html): string {
        $withSpaces = str_ireplace(['</p>', '</div>', '</li>', '<br>', '<br/>', '<br />'], ' ', (string) $html);

        return trim(preg_replace('/\s+/', ' ', strip_tags($withSpaces)) ?? '');
    };
    $footerDescription = $plainText($setting->footer_desc ?? null);
    $footerAddress = $plainText($setting->footer_contact_address ?? null);
    $footerText = $plainText($setting->footer_text ?? null);
    $copyrightLeft = $setting?->copyright_text_left ?: null;
    $copyrightRight = $setting?->copyright_text_right ?: null;
    $socialUrl = function (?string $url): string {
        $url = trim((string) $url);

        return $url === '' ? '' : (preg_match('/^https?:\/\//i', $url) ? $url : 'https://'.$url);
    };
@endphp
<footer class="footer-area">
    <div class="container">
        <div class="row footer-widgets">
            <div class="col-md-12 col-lg-3 widget">
                <div class="text-box">
                    <figure class="footer-logo">
                        <img src="{{ $footerLogoUrl }}" alt="{{ $setting->site_name ?? config('app.name') }}">
                    </figure>
                    @if ($footerDescription !== '')
                        <p>{{ $footerDescription }}</p>
                    @endif
                    <ul class="d-flex flex-wrap">
                        @if (! empty($setting?->facebook_url))
                            <li><a href="{{ $socialUrl($setting->facebook_url) }}"><i class="fab fa-facebook-f"></i></a></li>
                        @endif
                        @if (! empty($setting?->linkedin_url))
                            <li><a href="{{ $socialUrl($setting->linkedin_url) }}"><i class="fab fa-linkedin-in"></i></a></li>
                        @endif
                        @if (! empty($setting?->twitter_url))
                            <li><a href="{{ $socialUrl($setting->twitter_url) }}"><i class="fab fa-twitter"></i></a></li>
                        @endif
                        @if (! empty($setting?->behance_url))
                            <li><a href="{{ $socialUrl($setting->behance_url) }}"><i class="fab fa-behance"></i></a></li>
                        @endif
                        @if (! empty($setting?->instagram_url))
                            <li><a href="{{ $socialUrl($setting->instagram_url) }}"><i class="fab fa-instagram"></i></a></li>
                        @endif
                        @if (! empty($setting?->github_url))
                            <li><a href="{{ $socialUrl($setting->github_url) }}"><i class="fab fa-github"></i></a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="col-md-4 col-lg-2 offset-lg-1 widget">
                <h3 class="widget-title">{{ $setting->footer_user_title ?? 'Useful Link' }}</h3>
                <ul class="nav-menu">
                    @if (! empty($setting?->footer_useful_home_title))
                        <li><a href="{{ $setting->footer_useful_home_link ?? route('home') }}">{{ $setting->footer_useful_home_title }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_useful_about_title))
                        <li><a href="{{ $setting->footer_useful_about_link ?? '#about-page' }}">{{ $setting->footer_useful_about_title }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_useful_portfolio_title))
                        <li><a href="{{ $setting->footer_useful_portfolio_link ?? '#portfolio-page' }}">{{ $setting->footer_useful_portfolio_title }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_useful_blog_title))
                        <li><a href="{{ $setting->footer_useful_blog_link ?? '#blog-page' }}">{{ $setting->footer_useful_blog_title }}</a></li>
                    @endif
                </ul>
            </div>
            <div class="col-md-4 col-lg-3 widget">
                <h3 class="widget-title">{{ $setting->footer_contact_title ?? 'Contact Info' }}</h3>
                <ul>
                    @if (! empty($setting?->footer_contact_address))
                        <li>{{ $footerAddress }}</li>
                    @endif
                    @if (! empty($setting?->footer_contact_phone))
                        <li><a href="tel:{{ preg_replace('/[^+\d]/', '', $setting->footer_contact_phone) }}">{{ $setting->footer_contact_phone }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_contact_website))
                        <li><a href="{{ str_starts_with($setting->footer_contact_website, 'http') ? $setting->footer_contact_website : 'mailto:'.$setting->footer_contact_website }}">{{ $setting->footer_contact_website }}</a></li>
                    @endif
                </ul>
            </div>
            <div class="col-md-4 col-lg-3 widget">
                <h3 class="widget-title">{{ $setting->footer_help_title ?? 'Help' }}</h3>
                <ul class="nav-menu">
                    @if (! empty($setting?->footer_help_privacy_title))
                        <li><a href="{{ $setting->footer_help_privacy_link ?? '#' }}">{{ $setting->footer_help_privacy_title }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_help_404_title))
                        <li><a href="{{ $setting->footer_help_404_link ?? '#' }}">{{ $setting->footer_help_404_title }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_help_terms_title))
                        <li><a href="{{ $setting->footer_help_terms_link ?? '#' }}">{{ $setting->footer_help_terms_title }}</a></li>
                    @endif
                    @if (! empty($setting?->footer_help_documentation_title))
                        <li><a href="{{ $setting->footer_help_documentation_link ?? '#' }}">{{ $setting->footer_help_documentation_title }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="copyright">
                        @if ($copyrightLeft)
                            <p>{{ $copyrightLeft }}</p>
                        @else
                            <p>Copyright {{ $setting?->copyright_year ?: date('Y') }} <span>{{ $setting->site_name ?? config('app.name') }}</span>. {{ $footerText ?: 'All Rights Reserved.' }}</p>
                        @endif
                        @if ($copyrightRight)
                            <p>{{ $copyrightRight }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
