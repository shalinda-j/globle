<?php

namespace Database\Seeders;

use App\Models\HeaderSetting;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CMSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default site settings if not exists
        if (!SiteSetting::exists()) {
            SiteSetting::create([
                'site_name' => 'Jayalath Global',
                'email' => 'info@jayalathglobal.com',
                'phone' => '+1 234 567 8900',
                'address' => '123 Business Street, City, Country',
                'primary_color' => '#dc2626',
                'secondary_color' => '#1e40af',
                'accent_color' => '#f59e0b',
                'text_color' => '#374151',
                'heading_color' => '#111827',
                'link_color' => '#dc2626',
                'background_color' => '#ffffff',
                'body_font' => 'Inter',
                'heading_font' => 'Poppins',
                'font_size_base' => '16px',
                'line_height' => '1.6',
                'container_width' => '1200px',
                'border_radius' => '0.5rem',
                'button_style' => 'rounded',
                'corner_style' => 'rounded',
                'enable_breadcrumbs' => true,
                'enable_back_to_top' => true,
                'enable_dark_mode' => false,
                'enable_preloader' => false,
                'footer_copyright' => '© 2024 Jayalath Global. All rights reserved.',
                'footer_newsletter_title' => 'Subscribe to Our Newsletter',
                'footer_newsletter_subtitle' => 'Get the latest updates and offers',
                'cta_enabled' => true,
                'cta_title' => 'Ready to Start Your Journey?',
                'cta_description' => 'Contact us today for a free consultation and let us help you achieve your immigration goals.',
                'cta_button_text' => 'Contact Us',
                'cta_button_link' => '/contact',
                'social_links' => [
                    'facebook' => 'https://facebook.com',
                    'twitter' => 'https://twitter.com',
                    'linkedin' => 'https://linkedin.com',
                    'instagram' => 'https://instagram.com',
                ],
                'working_hours' => [
                    'Monday - Friday' => '9:00 AM - 6:00 PM',
                    'Saturday' => '10:00 AM - 4:00 PM',
                    'Sunday' => 'Closed',
                ],
            ]);
        }

        // Create default header settings if not exists
        if (!HeaderSetting::exists()) {
            HeaderSetting::create([
                'show_top_bar' => true,
                'top_bar_background' => '#1e40af',
                'top_bar_text_color' => '#ffffff',
                'top_bar_left_content' => '<i class="fas fa-phone-alt me-2"></i> +1 234 567 8900',
                'top_bar_right_content' => '<i class="fas fa-envelope me-2"></i> info@jayalathglobal.com',
                'header_style' => 'standard',
                'header_background' => '#ffffff',
                'header_text_color' => '#333333',
                'sticky_header' => true,
                'transparent_header' => false,
                'show_search' => false,
                'desktop_logo_width' => '180px',
                'desktop_logo_height' => '45px',
                'mobile_logo_width' => '150px',
                'mobile_logo_height' => '40px',
                'nav_style' => 'default',
                'nav_text_color' => '#333333',
                'nav_hover_color' => '#dc2626',
                'mega_menu_enabled' => false,
                'show_cta_button' => true,
                'cta_button_style' => 'primary',
                'cta_button_size' => 'medium',
                'mobile_menu_style' => 'slide',
                'mobile_menu_background' => '#1a1a1a',
                'mobile_menu_text_color' => '#ffffff',
            ]);
        }

        $this->command->info('CMS default data seeded successfully!');
    }
}