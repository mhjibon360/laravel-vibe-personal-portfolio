<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'header_logo',
    'footer_logo',
    'footer_desc',
    'footer_user_title',
    'footer_contact_title',
    'footer_help_title',
    'footer_useful_home_title',
    'footer_useful_home_link',
    'footer_useful_about_title',
    'footer_useful_about_link',
    'footer_useful_portfolio_title',
    'footer_useful_portfolio_link',
    'footer_useful_blog_title',
    'footer_useful_blog_link',
    'footer_contact_address',
    'footer_contact_phone',
    'footer_contact_website',
    'footer_help_privacy_title',
    'footer_help_privacy_link',
    'footer_help_404_title',
    'footer_help_404_link',
    'footer_help_terms_title',
    'footer_help_terms_link',
    'footer_help_documentation_title',
    'footer_help_documentation_link',
    'site_name',
    'site_tagline',
    'email',
    'phone',
    'address',
    'map_url',
    'footer_text',
    'copyright_text_left',
    'copyright_text_right',
    'copyright_year',
    'logo_light',
    'logo_dark',
    'favicon',
    'facebook_url',
    'twitter_url',
    'instagram_url',
    'linkedin_url',
    'github_url',
    'behance_url',
    'maintenance_mode',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'canonical_url',
    'robots',
    'og_title',
    'og_description',
    'og_image',
    'og_type',
    'twitter_card',
    'twitter_title',
    'twitter_description',
    'twitter_image',
    'google_analytics_id',
    'google_search_console_code',
    'head_scripts',
])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'maintenance_mode' => 'boolean',
        ];
    }
}
