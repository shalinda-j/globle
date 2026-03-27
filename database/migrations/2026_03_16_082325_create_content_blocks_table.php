<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();

            // Block Details
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Content
            $table->enum('content_type', ['text', 'html', 'rich_text', 'code'])->default('rich_text');
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();

            // Location
            $table->enum('location', ['header', 'footer', 'sidebar', 'page', 'popup', 'anywhere'])->default('anywhere');
            $table->json('pages')->nullable();

            // Position
            $table->string('position')->nullable();
            $table->integer('sort_order')->default(0);

            // Scheduling
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            // Styling
            $table->string('custom_class')->nullable();
            $table->string('custom_id')->nullable();
            $table->string('background_color')->nullable();

            $table->timestamps();
            $table->index(['slug', 'is_active']);
            $table->index(['location', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_blocks');
    }
};