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
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->json('points')->nullable();
            $table->string('background_image')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_link')->nullable();
            $table->boolean('show_form')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add carousel_enabled to hero_sections table
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->boolean('carousel_enabled')->default(false)->after('is_active');
            $table->integer('carousel_interval')->default(5000)->after('carousel_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');

        Schema::table('hero_sections', function (Blueprint $table) {
            $table->dropColumn(['carousel_enabled', 'carousel_interval']);
        });
    }
};