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
        Schema::table('testimonials', function (Blueprint $table) {
            $table->foreignId('visa_id')
                ->nullable()
                ->after('visa_type')
                ->constrained('visas')
                ->nullOnDelete();

            $table->foreignId('country_id')
                ->nullable()
                ->after('visa_id')
                ->constrained('countries')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropForeign(['visa_id']);
            $table->dropForeign(['country_id']);
            $table->dropColumn(['visa_id', 'country_id']);
        });
    }
};