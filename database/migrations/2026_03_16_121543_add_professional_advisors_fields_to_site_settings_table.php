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
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('advisors_subtitle')->nullable()->after('about_video_url')->comment('Professional Advisors section subtitle');
            $table->string('advisors_title')->nullable()->after('advisors_subtitle')->comment('Professional Advisors section title');
            $table->text('advisors_content')->nullable()->after('advisors_title')->comment('Professional Advisors section content (bullet points)');
            $table->string('advisors_image')->nullable()->after('advisors_content')->comment('Professional Advisors section image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['advisors_subtitle', 'advisors_title', 'advisors_content', 'advisors_image']);
        });
    }
};
