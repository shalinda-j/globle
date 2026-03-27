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
            // SMTP Settings
            $table->string('smtp_host')->nullable()->after('custom_scripts')->comment('SMTP server host');
            $table->integer('smtp_port')->nullable()->after('smtp_host')->comment('SMTP server port');
            $table->string('smtp_username')->nullable()->after('smtp_port')->comment('SMTP username');
            $table->string('smtp_password')->nullable()->after('smtp_username')->comment('SMTP password (encrypted)');
            $table->string('smtp_encryption')->nullable()->default('tls')->after('smtp_password')->comment('SMTP encryption (tls/ssl)');
            $table->string('smtp_from_address')->nullable()->after('smtp_encryption')->comment('From email address');
            $table->string('smtp_from_name')->nullable()->after('smtp_from_address')->comment('From name');

            // Google reCAPTCHA Settings
            $table->boolean('recaptcha_enabled')->default(false)->after('smtp_from_name')->comment('Enable reCAPTCHA');
            $table->string('recaptcha_site_key')->nullable()->after('recaptcha_enabled')->comment('reCAPTCHA site key');
            $table->string('recaptcha_secret_key')->nullable()->after('recaptcha_site_key')->comment('reCAPTCHA secret key');
            $table->string('recaptcha_version')->default('v3')->after('recaptcha_secret_key')->comment('reCAPTCHA version (v2/v3)');

            // AI Chatbot Settings
            $table->boolean('chatbot_enabled')->default(false)->after('recaptcha_version')->comment('Enable AI chatbot');
            $table->string('chatbot_provider')->nullable()->after('chatbot_enabled')->comment('Chatbot provider (openai/anthropic/custom)');
            $table->string('chatbot_api_key')->nullable()->after('chatbot_provider')->comment('Chatbot API key');
            $table->string('chatbot_model')->nullable()->after('chatbot_api_key')->comment('AI model to use');
            $table->text('chatbot_welcome_message')->nullable()->after('chatbot_model')->comment('Welcome message for chatbot');
            $table->text('chatbot_system_prompt')->nullable()->after('chatbot_welcome_message')->comment('System prompt for AI behavior');
            $table->string('chatbot_position')->default('bottom-right')->after('chatbot_system_prompt')->comment('Chatbot widget position');
            $table->string('chatbot_color')->default('#dc2626')->after('chatbot_position')->comment('Chatbot theme color');

            // Integration Settings
            $table->string('google_maps_api_key')->nullable()->after('chatbot_color')->comment('Google Maps API key');
            $table->string('facebook_pixel_id')->nullable()->after('google_maps_api_key')->comment('Facebook Pixel ID');
            $table->string('linkedin_partner_id')->nullable()->after('facebook_pixel_id')->comment('LinkedIn Partner ID');
            $table->string('twitter_pixel_id')->nullable()->after('linkedin_partner_id')->comment('Twitter Pixel ID');
            $table->text('zapier_webhook_url')->nullable()->after('twitter_pixel_id')->comment('Zapier webhook URL');
            $table->text('slack_webhook_url')->nullable()->after('zapier_webhook_url')->comment('Slack webhook URL');
            $table->text('whatsapp_number')->nullable()->after('slack_webhook_url')->comment('WhatsApp business number');
            $table->text('whatsapp_api_token')->nullable()->after('whatsapp_number')->comment('WhatsApp API token');

            // Notification Settings
            $table->boolean('email_notifications_enabled')->default(true)->after('whatsapp_api_token')->comment('Enable email notifications');
            $table->boolean('sms_notifications_enabled')->default(false)->after('email_notifications_enabled')->comment('Enable SMS notifications');
            $table->string('twilio_sid')->nullable()->after('sms_notifications_enabled')->comment('Twilio Account SID');
            $table->string('twilio_token')->nullable()->after('twilio_sid')->comment('Twilio Auth Token');
            $table->string('twilio_from_number')->nullable()->after('twilio_token')->comment('Twilio From Number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                // SMTP
                'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password',
                'smtp_encryption', 'smtp_from_address', 'smtp_from_name',
                // reCAPTCHA
                'recaptcha_enabled', 'recaptcha_site_key', 'recaptcha_secret_key', 'recaptcha_version',
                // Chatbot
                'chatbot_enabled', 'chatbot_provider', 'chatbot_api_key', 'chatbot_model',
                'chatbot_welcome_message', 'chatbot_system_prompt', 'chatbot_position', 'chatbot_color',
                // Integrations
                'google_maps_api_key', 'facebook_pixel_id', 'linkedin_partner_id', 'twitter_pixel_id',
                'zapier_webhook_url', 'slack_webhook_url', 'whatsapp_number', 'whatsapp_api_token',
                // Notifications
                'email_notifications_enabled', 'sms_notifications_enabled',
                'twilio_sid', 'twilio_token', 'twilio_from_number',
            ]);
        });
    }
};