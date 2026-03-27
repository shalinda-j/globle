<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Theme Colors
            $table->string('primary_color')->default('#dc2626')->after('theme_color');
            $table->string('secondary_color')->nullable()->after('primary_color');
            $table->string('accent_color')->nullable()->after('secondary_color');
            $table->string('text_color')->default('#333333')->after('accent_color');
            $table->string('heading_color')->default('#1a1a1a')->after('text_color');
            $table->string('link_color')->nullable()->after('heading_color');
            $table->string('background_color')->default('#ffffff')->after('link_color');

            // Typography
            $table->string('body_font')->default('Poppins')->after('background_color');
            $table->string('heading_font')->default('Poppins')->after('body_font');
            $table->string('font_size_base')->default('16px')->after('heading_font');
            $table->string('line_height')->default('1.6')->after('font_size_base');

            // Layout Settings
            $table->string('container_width')->default('1200px')->after('line_height');
            $table->string('border_radius')->default('4px')->after('container_width');
            $table->string('button_style')->default('rounded')->after('border_radius');
            $table->string('corner_style')->default('rounded')->after('button_style');

            // Custom Styling
            $table->text('custom_css')->nullable()->after('corner_style');
            $table->text('custom_js')->nullable()->after('custom_css');

            // Feature Toggles
            $table->boolean('enable_dark_mode')->default(false)->after('custom_js');
            $table->boolean('enable_breadcrumbs')->default(true)->after('enable_dark_mode');
            $table->boolean('enable_back_to_top')->default(true)->after('enable_breadcrumbs');
            $table->boolean('enable_preloader')->default(false)->after('enable_back_to_top');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'primary_color', 'secondary_color', 'accent_color', 'text_color',
                'heading_color', 'link_color', 'background_color',
                'body_font', 'heading_font', 'font_size_base', 'line_height',
                'container_width', 'border_radius', 'button_style', 'corner_style',
                'custom_css', 'custom_js',
                'enable_dark_mode', 'enable_breadcrumbs', 'enable_back_to_top', 'enable_preloader'
            ]);
        });
    }
};