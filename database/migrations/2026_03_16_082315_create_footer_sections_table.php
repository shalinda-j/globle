<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_sections', function (Blueprint $table) {
            $table->id();

            // Section Details
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('section_type', ['about', 'links', 'contact', 'newsletter', 'social', 'custom'])->default('links');
            $table->text('content')->nullable();
            $table->string('image')->nullable();

            // Layout
            $table->integer('column_order')->default(1);
            $table->string('column_width')->default('col-lg-3');
            $table->integer('sort_order')->default(0);

            // Links
            $table->json('links')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            // Styling
            $table->string('title_color')->nullable();
            $table->string('text_color')->nullable();

            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_sections');
    }
};