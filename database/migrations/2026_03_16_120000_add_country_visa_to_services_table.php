<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('country_id')
                ->nullable()
                ->after('link')
                ->constrained('countries')
                ->nullOnDelete();

            $table->foreignId('visa_id')
                ->nullable()
                ->after('country_id')
                ->constrained('visas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropForeign(['visa_id']);
            $table->dropColumn(['country_id', 'visa_id']);
        });
    }
};