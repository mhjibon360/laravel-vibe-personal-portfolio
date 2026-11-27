<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('header_logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->longText('footer_desc')->nullable();
            $table->string('footer_user_title')->nullable();
            $table->string('footer_contact_title')->nullable();
            $table->string('footer_help_title')->nullable();
            $table->string('footer_useful_home_title')->nullable();
            $table->string('footer_useful_home_link')->nullable();
            $table->string('footer_useful_about_title')->nullable();
            $table->string('footer_useful_about_link')->nullable();
            $table->string('footer_useful_portfolio_title')->nullable();
            $table->string('footer_useful_portfolio_link')->nullable();
            $table->string('footer_useful_blog_title')->nullable();
            $table->string('footer_useful_blog_link')->nullable();
            $table->text('footer_contact_address')->nullable();
            $table->string('footer_contact_phone')->nullable();
            $table->string('footer_contact_website')->nullable();
            $table->string('footer_help_privacy_title')->nullable();
            $table->string('footer_help_privacy_link')->nullable();
            $table->string('footer_help_404_title')->nullable();
            $table->string('footer_help_404_link')->nullable();
            $table->string('footer_help_terms_title')->nullable();
            $table->string('footer_help_terms_link')->nullable();
            $table->string('footer_help_documentation_title')->nullable();
            $table->string('footer_help_documentation_link')->nullable();
            $table->string('site_name')->nullable();
            $table->string('site_tagline')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->text('map_url')->nullable();
            $table->longText('footer_text')->nullable();
            $table->string('copyright_text_left')->nullable();
            $table->string('copyright_text_right')->nullable();
            $table->string('copyright_year')->nullable();
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('favicon')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('behance_url')->nullable();
            $table->boolean('maintenance_mode')->default(false);
            $table->string('meta_title')->nullable();
            $table->longText('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('robots')->nullable();
            $table->string('og_title')->nullable();
            $table->longText('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('og_type')->nullable();
            $table->string('twitter_card')->nullable();
            $table->string('twitter_title')->nullable();
            $table->longText('twitter_description')->nullable();
            $table->string('twitter_image')->nullable();
            $table->string('google_analytics_id')->nullable();
            $table->text('google_search_console_code')->nullable();
            $table->longText('head_scripts')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
