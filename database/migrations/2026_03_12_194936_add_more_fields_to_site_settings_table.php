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
        Schema::table('site_settings', function (Blueprint $table) {
            // Header Settings
            $table->string('header_logo_white')->nullable()->after('logo');
            $table->string('header_cta_text')->nullable()->after('header_logo_white');
            $table->string('header_cta_link')->nullable()->after('header_cta_text');

            // Footer Settings
            $table->text('footer_about')->nullable()->after('working_hours');
            $table->string('footer_copyright')->nullable()->after('footer_about');
            $table->string('footer_newsletter_title')->nullable()->after('footer_copyright');
            $table->string('footer_newsletter_subtitle')->nullable()->after('footer_newsletter_title');

            // Contact Page Settings
            $table->text('contact_map_embed')->nullable()->after('footer_newsletter_subtitle');
            $table->string('contact_form_title')->nullable()->after('contact_map_embed');
            $table->text('contact_form_subtitle')->nullable()->after('contact_form_title');

            // CTA Section
            $table->string('cta_title')->nullable()->after('contact_form_subtitle');
            $table->text('cta_description')->nullable()->after('cta_title');
            $table->string('cta_button_text')->nullable()->after('cta_description');
            $table->string('cta_button_link')->nullable()->after('cta_button_text');
            $table->string('cta_background_image')->nullable()->after('cta_button_link');
            $table->boolean('cta_enabled')->default(true)->after('cta_background_image');

            // About Page Settings
            $table->string('about_title')->nullable()->after('cta_enabled');
            $table->text('about_subtitle')->nullable()->after('about_title');
            $table->text('about_content')->nullable()->after('about_subtitle');
            $table->string('about_image')->nullable()->after('about_content');
            $table->string('about_video_url')->nullable()->after('about_image');

            // SEO & Scripts
            $table->text('meta_description')->nullable()->after('about_video_url');
            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->text('google_analytics_id')->nullable()->after('meta_keywords');
            $table->text('custom_scripts')->nullable()->after('google_analytics_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'header_logo_white',
                'header_cta_text',
                'header_cta_link',
                'footer_about',
                'footer_copyright',
                'footer_newsletter_title',
                'footer_newsletter_subtitle',
                'contact_map_embed',
                'contact_form_title',
                'contact_form_subtitle',
                'cta_title',
                'cta_description',
                'cta_button_text',
                'cta_button_link',
                'cta_background_image',
                'cta_enabled',
                'about_title',
                'about_subtitle',
                'about_content',
                'about_image',
                'about_video_url',
                'meta_description',
                'meta_keywords',
                'google_analytics_id',
                'custom_scripts',
            ]);
        });
    }
};