<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $image = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:2048'];
        $str = ['nullable', 'string', 'max:255'];
        $text = ['nullable', 'string'];

        return [
            'header_logo' => $image,
            'footer_logo' => $image,
            'footer_desc' => $text,
            'footer_user_title' => $str,
            'footer_contact_title' => $str,
            'footer_help_title' => $str,
            'footer_useful_home_title' => $str,
            'footer_useful_home_link' => $str,
            'footer_useful_about_title' => $str,
            'footer_useful_about_link' => $str,
            'footer_useful_portfolio_title' => $str,
            'footer_useful_portfolio_link' => $str,
            'footer_useful_blog_title' => $str,
            'footer_useful_blog_link' => $str,
            'footer_contact_address' => $text,
            'footer_contact_phone' => $str,
            'footer_contact_website' => $str,
            'footer_help_privacy_title' => $str,
            'footer_help_privacy_link' => $str,
            'footer_help_404_title' => $str,
            'footer_help_404_link' => $str,
            'footer_help_terms_title' => $str,
            'footer_help_terms_link' => $str,
            'footer_help_documentation_title' => $str,
            'footer_help_documentation_link' => $str,
            'site_name' => $str,
            'site_tagline' => $str,
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => $str,
            'address' => $text,
            'map_url' => $text,
            'footer_text' => $text,
            'copyright_text_left' => $str,
            'copyright_text_right' => $str,
            'copyright_year' => $str,
            'logo_light' => $image,
            'logo_dark' => $image,
            'favicon' => $image,
            'facebook_url' => $str,
            'twitter_url' => $str,
            'instagram_url' => $str,
            'linkedin_url' => $str,
            'github_url' => $str,
            'behance_url' => $str,
            'meta_title' => $str,
            'meta_description' => $text,
            'meta_keywords' => $text,
            'canonical_url' => $str,
            'robots' => $str,
            'og_title' => $str,
            'og_description' => $text,
            'og_image' => $image,
            'og_type' => $str,
            'twitter_card' => $str,
            'twitter_title' => $str,
            'twitter_description' => $text,
            'twitter_image' => $image,
            'google_analytics_id' => $str,
            'google_search_console_code' => $text,
            'head_scripts' => $text,
        ];
    }
}
