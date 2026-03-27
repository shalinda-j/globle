<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();

            // File Details
            $table->string('name');
            $table->string('original_name');
            $table->string('path');
            $table->string('thumb_path')->nullable();

            // File Info
            $table->enum('type', ['image', 'document', 'video', 'audio', 'other'])->default('other');
            $table->string('mime_type');
            $table->string('extension', 10);
            $table->bigInteger('size')->default(0);

            // Dimensions
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();

            // Meta
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('caption')->nullable();

            // Organization
            $table->string('folder')->default('uploads');
            $table->json('tags')->nullable();

            // Ownership
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

            // Status
            $table->boolean('is_public')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'folder']);
            $table->index('uploaded_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};