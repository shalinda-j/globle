<?php

use App\Helpers\Theme;

if (!function_exists('theme')) {
    /**
     * Get the Theme helper instance.
     */
    function theme(): Theme
    {
        return new Theme();
    }
}

if (!function_exists('site_setting')) {
    /**
     * Get a site setting value.
     */
    function site_setting(string $key, mixed $default = null): mixed
    {
        return Theme::get($key, $default);
    }
}

if (!function_exists('theme_css')) {
    /**
     * Get theme CSS variables.
     */
    function theme_css(): string
    {
        return Theme::cssVariables();
    }
}

if (!function_exists('theme_enabled')) {
    /**
     * Check if a theme feature is enabled.
     */
    function theme_enabled(string $feature): bool
    {
        return Theme::enabled($feature);
    }
}