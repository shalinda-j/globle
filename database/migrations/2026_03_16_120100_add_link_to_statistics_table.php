<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('statistics', function (Blueprint $table) {
            $table->string('link')
                ->nullable()
                ->after('suffix')
                ->comment('URL to navigate when statistic is clicked');

            $table->foreignId('country_id')
                ->nullable()
                ->after('link')
                ->constrained('countries')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('statistics', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropColumn(['link', 'country_id']);
        });
    }
};