<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();

            // Page Reference
            $table->string('page_slug');
            $table->string('section_name');
            $table->string('section_title')->nullable();

            // Ordering
            $table->integer('sort_order')->default(0);

            // Visibility
            $table->boolean('is_active')->default(true);

            // Background Settings
            $table->enum('background_type', ['none', 'color', 'image', 'gradient'])->default('none');
            $table->string('background_color')->nullable();
            $table->string('background_image')->nullable();
            $table->string('background_gradient')->nullable();
            $table->string('background_size')->default('cover');
            $table->string('background_position')->default('center center');
            $table->string('background_attachment')->default('scroll');

            // Padding/Margin
            $table->string('padding_top')->default('70px');
            $table->string('padding_bottom')->default('70px');
            $table->string('margin_top')->default('0');
            $table->string('margin_bottom')->default('0');

            // Styling
            $table->string('custom_class')->nullable();
            $table->string('custom_id')->nullable();
            $table->string('container_class')->default('container');

            // Content Override
            $table->text('custom_content')->nullable();

            // Animation
            $table->string('animation_type')->nullable();
            $table->integer('animation_delay')->default(0);

            $table->timestamps();
            $table->index(['page_slug', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};