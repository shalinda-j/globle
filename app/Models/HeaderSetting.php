<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderSetting extends Model
{
    protected $fillable = [
        'show_top_bar',
        'top_bar_background',
        'top_bar_text_color',
        'top_bar_left_content',
        'top_bar_right_content',
        'header_style',
        'header_background',
        'header_text_color',
        'sticky_header',
        'transparent_header',
        'show_search',
        'desktop_logo_width',
        'desktop_logo_height',
        'mobile_logo_width',
        'mobile_logo_height',
        'nav_style',
        'nav_background',
        'nav_text_color',
        'nav_hover_color',
        'mega_menu_enabled',
        'show_cta_button',
        'cta_button_style',
        'cta_button_size',
        'mobile_menu_style',
        'mobile_menu_background',
        'mobile_menu_text_color',
    ];

    protected $casts = [
        'show_top_bar' => 'boolean',
        'sticky_header' => 'boolean',
        'transparent_header' => 'boolean',
        'show_search' => 'boolean',
        'mega_menu_enabled' => 'boolean',
        'show_cta_button' => 'boolean',
    ];

    /**
     * Get the current header settings.
     */
    public static function current(): ?self
    {
        return static::first();
    }

    /**
     * Get default header settings.
     */
    public static function getDefaults(): array
    {
        return [
            'show_top_bar' => true,
            'top_bar_background' => '#f5f5f5',
            'top_bar_text_color' => '#666666',
            'header_style' => 'standard',
            'header_background' => '#ffffff',
            'header_text_color' => '#333333',
            'sticky_header' => true,
            'transparent_header' => false,
            'show_search' => false,
            'nav_text_color' => '#333333',
            'nav_hover_color' => '#dc2626',
            'show_cta_button' => true,
        ];
    }
}