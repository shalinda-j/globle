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
        Schema::table('countries', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
        });

        // Update existing countries with slugs
        DB::table('countries')->whereNull('slug')->orWhere('slug', '')->get()->each(function($country) {
            DB::table('countries')->where('id', $country->id)->update([
                'slug' => \Illuminate\Support\Str::slug($country->name)
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};