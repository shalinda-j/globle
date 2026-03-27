<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('header_settings', function (Blueprint $table) {
            $table->id();

            // Top Bar Settings
            $table->boolean('show_top_bar')->default(true);
            $table->string('top_bar_background')->default('#f5f5f5');
            $table->string('top_bar_text_color')->default('#666666');
            $table->text('top_bar_left_content')->nullable();
            $table->text('top_bar_right_content')->nullable();

            // Main Header Settings
            $table->string('header_style')->default('standard');
            $table->string('header_background')->default('#ffffff');
            $table->string('header_text_color')->default('#333333');
            $table->boolean('sticky_header')->default(true);
            $table->boolean('transparent_header')->default(false);
            $table->boolean('show_search')->default(false);

            // Logo Settings
            $table->string('desktop_logo_width')->default('180px');
            $table->string('desktop_logo_height')->default('45px');
            $table->string('mobile_logo_width')->default('150px');
            $table->string('mobile_logo_height')->default('40px');

            // Navigation Settings
            $table->string('nav_style')->default('default');
            $table->string('nav_background')->nullable();
            $table->string('nav_text_color')->default('#333333');
            $table->string('nav_hover_color')->default('#dc2626');
            $table->boolean('mega_menu_enabled')->default(false);

            // CTA Button
            $table->boolean('show_cta_button')->default(true);
            $table->string('cta_button_style')->default('primary');
            $table->string('cta_button_size')->default('medium');

            // Mobile Menu
            $table->string('mobile_menu_style')->default('slide');
            $table->string('mobile_menu_background')->default('#1a1a1a');
            $table->string('mobile_menu_text_color')->default('#ffffff');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('header_settings');
    }
};