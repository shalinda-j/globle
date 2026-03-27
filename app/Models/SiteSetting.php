<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'logo_white',
        'favicon',
        'email',
        'phone',
        'address',
        'social_links',
        'working_hours',
        'theme_color',
        // Theme Colors
        'primary_color',
        'secondary_color',
        'accent_color',
        'text_color',
        'heading_color',
        'link_color',
        'background_color',
        // Typography
        'body_font',
        'heading_font',
        'font_size_base',
        'line_height',
        // Layout Settings
        'container_width',
        'border_radius',
        'button_style',
        'corner_style',
        // Custom Styling
        'custom_css',
        'custom_js',
        // Feature Toggles
        'enable_dark_mode',
        'enable_breadcrumbs',
        'enable_back_to_top',
        'enable_preloader',
        // Header
        'header_logo_white',
        'header_cta_text',
        'header_cta_link',
        // Footer
        'footer_about',
        'footer_copyright',
        'footer_newsletter_title',
        'footer_newsletter_subtitle',
        // Contact Page
        'contact_map_embed',
        'contact_form_title',
        'contact_form_subtitle',
        // CTA Section
        'cta_title',
        'cta_description',
        'cta_button_text',
        'cta_button_link',
        'cta_background_image',
        'cta_enabled',
        // About Page
        'about_title',
        'about_subtitle',
        'about_content',
        'about_image',
        'about_video_url',
        // Professional Advisors Section (About Page)
        'advisors_subtitle',
        'advisors_title',
        'advisors_content',
        'advisors_image',
        // SEO
        'meta_description',
        'meta_keywords',
        'google_analytics_id',
        'custom_scripts',
        // SMTP Settings
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'smtp_from_address',
        'smtp_from_name',
        // Google reCAPTCHA Settings
        'recaptcha_enabled',
        'recaptcha_site_key',
        'recaptcha_secret_key',
        'recaptcha_version',
        // AI Chatbot Settings
        'chatbot_enabled',
        'chatbot_provider',
        'chatbot_api_key',
        'chatbot_model',
        'chatbot_welcome_message',
        'chatbot_system_prompt',
        'chatbot_position',
        'chatbot_color',
        // Integration Settings
        'google_maps_api_key',
        'facebook_pixel_id',
        'linkedin_partner_id',
        'twitter_pixel_id',
        'zapier_webhook_url',
        'slack_webhook_url',
        'whatsapp_number',
        'whatsapp_api_token',
        // Notification Settings
        'email_notifications_enabled',
        'sms_notifications_enabled',
        'twilio_sid',
        'twilio_token',
        'twilio_from_number',
    ];

    protected $casts = [
        'social_links' => 'array',
        'working_hours' => 'array',
        'cta_enabled' => 'boolean',
        'enable_dark_mode' => 'boolean',
        'enable_breadcrumbs' => 'boolean',
        'enable_back_to_top' => 'boolean',
        'enable_preloader' => 'boolean',
        'recaptcha_enabled' => 'boolean',
        'chatbot_enabled' => 'boolean',
        'email_notifications_enabled' => 'boolean',
        'sms_notifications_enabled' => 'boolean',
    ];

    /**
     * Get the current site settings.
     */
    public static function current(): ?self
    {
        return static::first();
    }

    /**
     * Generate CSS variables for the theme.
     */
    public function getCssVariables(): string
    {
        return "
            --primary-color: {$this->primary_color};
            --secondary-color: {$this->secondary_color};
            --accent-color: {$this->accent_color};
            --text-color: {$this->text_color};
            --heading-color: {$this->heading_color};
            --link-color: {$this->link_color};
            --background-color: {$this->background_color};
            --body-font: '{$this->body_font}', sans-serif;
            --heading-font: '{$this->heading_font}', sans-serif;
            --font-size-base: {$this->font_size_base};
            --line-height: {$this->line_height};
            --container-width: {$this->container_width};
            --border-radius: {$this->border_radius};
        ";
    }

    /**
     * Check if SMTP is configured.
     */
    public function isSmtpConfigured(): bool
    {
        return !empty($this->smtp_host) && !empty($this->smtp_username);
    }

    /**
     * Check if reCAPTCHA is enabled and configured.
     */
    public function isRecaptchaEnabled(): bool
    {
        return $this->recaptcha_enabled && !empty($this->recaptcha_site_key) && !empty($this->recaptcha_secret_key);
    }

    /**
     * Check if chatbot is enabled and configured.
     */
    public function isChatbotEnabled(): bool
    {
        return $this->chatbot_enabled && !empty($this->chatbot_api_key);
    }

    /**
     * Get chatbot configuration.
     */
    public function getChatbotConfig(): array
    {
        return [
            'enabled' => $this->chatbot_enabled,
            'provider' => $this->chatbot_provider,
            'model' => $this->chatbot_model,
            'welcome_message' => $this->chatbot_welcome_message,
            'position' => $this->chatbot_position,
            'color' => $this->chatbot_color,
        ];
    }
}