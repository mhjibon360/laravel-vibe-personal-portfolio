@extends('backend.layouts.backend-master')
@section('title', 'Settings')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
@endpush
@section('content')
    @php
        $img = fn($path) => $path ? \Illuminate\Support\Facades\Storage::url($path) : null;
    @endphp
    <div class="section-header">
        <h1>Settings</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Settings</div>
        </div>
    </div>

    <div class="section-body">
        <h2 class="section-title">Site Settings</h2>
        <p class="section-lead">Manage general, site, and SEO settings.</p>

        <form method="POST" action="{{ route('setting.update') }}" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header"><h4>Settings</h4></div>
                <div class="card-body">
                    <ul class="nav nav-pills" id="settingTab" role="tablist">
                        <li class="nav-item"><a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab">General</a></li>
                        <li class="nav-item"><a class="nav-link" id="site-tab" data-toggle="tab" href="#site" role="tab">Site</a></li>
                        <li class="nav-item"><a class="nav-link" id="seo-tab" data-toggle="tab" href="#seo" role="tab">SEO</a></li>
                    </ul>
                    <div class="tab-content mt-4" id="settingTabContent">

                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="row">
                                <div class="form-group col-md-6"><label>Site Name</label><input name="site_name" class="form-control @error('site_name') is-invalid @enderror" value="{{ old('site_name', $setting->site_name) }}">@error('site_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-md-6"><label>Site Tagline</label><input name="site_tagline" class="form-control @error('site_tagline') is-invalid @enderror" value="{{ old('site_tagline', $setting->site_tagline) }}">@error('site_tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-md-4"><label>Email</label><input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $setting->email) }}">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-md-4"><label>Phone</label><input name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $setting->phone) }}">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-md-4"><label>Copyright Year</label><input name="copyright_year" class="form-control @error('copyright_year') is-invalid @enderror" value="{{ old('copyright_year', $setting->copyright_year) }}">@error('copyright_year')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-md-6"><label>Address</label><textarea name="address" class="summernote form-control @error('address') is-invalid @enderror">{{ old('address', $setting->address) }}</textarea>@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-md-6"><label>Map URL</label><textarea name="map_url" class="summernote form-control @error('map_url') is-invalid @enderror">{{ old('map_url', $setting->map_url) }}</textarea>@error('map_url')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-12"><label>Footer Description</label><textarea name="footer_desc" class="summernote form-control @error('footer_desc') is-invalid @enderror">{{ old('footer_desc', $setting->footer_desc) }}</textarea>@error('footer_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                <div class="form-group col-12"><label>Footer Text</label><textarea name="footer_text" class="summernote form-control @error('footer_text') is-invalid @enderror">{{ old('footer_text', $setting->footer_text) }}</textarea>@error('footer_text')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                            <hr>
                            <h6>Footer Titles & Links</h6>
                            <div class="row">
                                @foreach ([
                                    ['footer_user_title','Footer User Title'],['footer_contact_title','Footer Contact Title'],['footer_help_title','Footer Help Title'],
                                    ['footer_useful_home_title','Useful Home Title'],['footer_useful_home_link','Useful Home Link'],
                                    ['footer_useful_about_title','Useful About Title'],['footer_useful_about_link','Useful About Link'],
                                    ['footer_useful_portfolio_title','Useful Portfolio Title'],['footer_useful_portfolio_link','Useful Portfolio Link'],
                                    ['footer_useful_blog_title','Useful Blog Title'],['footer_useful_blog_link','Useful Blog Link'],
                                    ['footer_contact_phone','Footer Contact Phone'],['footer_contact_website','Footer Contact Website'],
                                    ['footer_help_privacy_title','Help Privacy Title'],['footer_help_privacy_link','Help Privacy Link'],
                                    ['footer_help_404_title','Help 404 Title'],['footer_help_404_link','Help 404 Link'],
                                    ['footer_help_terms_title','Help Terms Title'],['footer_help_terms_link','Help Terms Link'],
                                    ['footer_help_documentation_title','Help Documentation Title'],['footer_help_documentation_link','Help Documentation Link'],
                                    ['copyright_text_left','Copyright Text Left'],['copyright_text_right','Copyright Text Right'],
                                ] as [$name,$label])
                                    <div class="form-group col-md-6"><label>{{ $label }}</label><input name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" value="{{ old($name, $setting->{$name}) }}">@error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                @endforeach
                                <div class="form-group col-12"><label>Footer Contact Address</label><textarea name="footer_contact_address" class="summernote form-control @error('footer_contact_address') is-invalid @enderror">{{ old('footer_contact_address', $setting->footer_contact_address) }}</textarea>@error('footer_contact_address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="site" role="tabpanel">
                            <div class="row">
                                @foreach ([['header_logo','Header Logo'],['footer_logo','Footer Logo'],['logo_light','Logo Light'],['logo_dark','Logo Dark'],['favicon','Favicon']] as [$field,$label])
                                    <div class="form-group col-md-6">
                                        <label>{{ $label }}</label>
                                        @if($img($setting->{$field}))<div class="mb-2"><img src="{{ $img($setting->{$field}) }}" class="img-thumbnail" width="120"></div>@endif
                                        <div class="custom-file"><input type="file" name="{{ $field }}" class="custom-file-input @error($field) is-invalid @enderror" id="{{ $field }}"><label class="custom-file-label" for="{{ $field }}">Choose File</label></div>
                                        @error($field)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                @endforeach
                            </div>
                            <hr>
                            <h6>Social Links</h6>
                            <div class="row">
                                @foreach ([['facebook_url','Facebook URL'],['twitter_url','Twitter URL'],['instagram_url','Instagram URL'],['linkedin_url','LinkedIn URL'],['github_url','GitHub URL'],['behance_url','Behance URL']] as [$name,$label])
                                    <div class="form-group col-md-6"><label>{{ $label }}</label><input name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" value="{{ old($name, $setting->{$name}) }}">@error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                @endforeach
                            </div>
                            <div class="alert alert-light">
                                <div class="alert-title">Maintenance Mode</div>
                                Manage site availability from the dedicated <a href="{{ route('maintenance.edit') }}">Maintenance Mode</a> page.
                            </div>
                        </div>

                        <div class="tab-pane fade" id="seo" role="tabpanel">
                            <div class="row">
                                @foreach ([['meta_title','Meta Title'],['canonical_url','Canonical URL'],['robots','Robots'],['og_title','OG Title'],['og_type','OG Type'],['twitter_card','Twitter Card'],['twitter_title','Twitter Title'],['google_analytics_id','Google Analytics ID']] as [$name,$label])
                                    <div class="form-group col-md-6"><label>{{ $label }}</label><input name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" value="{{ old($name, $setting->{$name}) }}">@error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                @endforeach
                                @foreach ([['meta_description','Meta Description'],['meta_keywords','Meta Keywords'],['og_description','OG Description'],['twitter_description','Twitter Description'],['google_search_console_code','Google Search Console Code'],['head_scripts','Head Scripts']] as [$name,$label])
                                    <div class="form-group col-12"><label>{{ $label }}</label><textarea name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" rows="3">{{ old($name, $setting->{$name}) }}</textarea>@error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                                @endforeach
                                @foreach ([['og_image','OG Image'],['twitter_image','Twitter Image']] as [$field,$label])
                                    <div class="form-group col-md-6">
                                        <label>{{ $label }}</label>
                                        @if($img($setting->{$field}))<div class="mb-2"><img src="{{ $img($setting->{$field}) }}" class="img-thumbnail" width="120"></div>@endif
                                        <div class="custom-file"><input type="file" name="{{ $field }}" class="custom-file-input @error($field) is-invalid @enderror" id="{{ $field }}"><label class="custom-file-label" for="{{ $field }}">Choose File</label></div>
                                        @error($field)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-whitesmoke text-md-right">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('backend/assets/modules/summernote/summernote-bs4.js') }}"></script>
    <script>
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose File';
            });
        });
    </script>
@endpush
