<?php

namespace App\Services;

use App\Models\HeaderSetting;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class ThemeService
{
    protected ?SiteSetting $settings = null;
    protected ?HeaderSetting $headerSettings = null;

    /**
     * Get site settings.
     */
    public function getSettings(): ?SiteSetting
    {
        if ($this->settings === null) {
            $this->settings = Cache::remember('site_settings', 3600, function () {
                return SiteSetting::first();
            });
        }

        return $this->settings;
    }

    /**
     * Get header settings.
     */
    public function getHeaderSettings(): ?HeaderSetting
    {
        if ($this->headerSettings === null) {
            $this->headerSettings = Cache::remember('header_settings', 3600, function () {
                return HeaderSetting::first();
            });
        }

        return $this->headerSettings;
    }

    /**
     * Generate CSS variables from settings.
     */
    public function getCssVariables(): string
    {
        $settings = $this->getSettings();

        if (!$settings) {
            return '';
        }

        $variables = [
            '--primary-color' => $settings->primary_color ?? '#dc2626',
            '--secondary-color' => $settings->secondary_color ?? '#1e40af',
            '--accent-color' => $settings->accent_color ?? '#f59e0b',
            '--text-color' => $settings->text_color ?? '#374151',
            '--heading-color' => $settings->heading_color ?? '#111827',
            '--link-color' => $settings->link_color ?? '#dc2626',
            '--background-color' => $settings->background_color ?? '#ffffff',
            '--body-font' => "'{$settings->body_font}', sans-serif",
            '--heading-font' => "'{$settings->heading_font}', sans-serif",
            '--font-size-base' => $settings->font_size_base ?? '16px',
            '--line-height' => $settings->line_height ?? '1.6',
            '--container-width' => $settings->container_width ?? '1200px',
            '--border-radius' => $settings->border_radius ?? '0.5rem',
        ];

        $css = ':root {';
        foreach ($variables as $name => $value) {
            $css .= "{$name}: {$value};";
        }
        $css .= '}';

        return $css;
    }

    /**
     * Generate header inline styles.
     */
    public function getHeaderStyles(): string
    {
        $settings = $this->getHeaderSettings();

        if (!$settings) {
            return '';
        }

        $styles = [];

        // Top bar styles
        if ($settings->show_top_bar) {
            $styles['.top-bar'] = [
                'background-color' => $settings->top_bar_background,
                'color' => $settings->top_bar_text_color,
            ];
        }

        // Main header styles
        $styles['.main-header'] = [
            'background-color' => $settings->header_background,
        ];

        $styles['.main-header a, .main-header .nav-link'] = [
            'color' => $settings->header_text_color,
        ];

        $styles['.main-header .nav-link:hover'] = [
            'color' => $settings->nav_hover_color,
        ];

        // Logo dimensions
        $styles['.desktop-logo img'] = [
            'width' => $settings->desktop_logo_width,
            'height' => $settings->desktop_logo_height,
        ];

        $styles['.mobile-logo img'] = [
            'width' => $settings->mobile_logo_width,
            'height' => $settings->mobile_logo_height,
        ];

        // Mobile menu styles
        $styles['.mobile-menu'] = [
            'background-color' => $settings->mobile_menu_background,
            'color' => $settings->mobile_menu_text_color,
        ];

        return $this->arrayToCss($styles);
    }

    /**
     * Get custom CSS.
     */
    public function getCustomCss(): string
    {
        $settings = $this->getSettings();

        return $settings?->custom_css ?? '';
    }

    /**
     * Get custom JavaScript.
     */
    public function getCustomJs(): string
    {
        $settings = $this->getSettings();

        return $settings?->custom_js ?? '';
    }

    /**
     * Get header class based on settings.
     */
    public function getHeaderClass(): string
    {
        $settings = $this->getHeaderSettings();

        if (!$settings) {
            return 'header-standard';
        }

        $classes = ['main-header'];

        // Header style
        $classes[] = "header-{$settings->header_style}";

        // Sticky
        if ($settings->sticky_header) {
            $classes[] = 'header-sticky';
        }

        // Transparent
        if ($settings->transparent_header) {
            $classes[] = 'header-transparent';
        }

        // Navigation style
        $classes[] = "nav-{$settings->nav_style}";

        return implode(' ', $classes);
    }

    /**
     * Check if feature is enabled.
     */
    public function isFeatureEnabled(string $feature): bool
    {
        $settings = $this->getSettings();

        if (!$settings) {
            return false;
        }

        return match ($feature) {
            'dark_mode' => $settings->enable_dark_mode ?? false,
            'breadcrumbs' => $settings->enable_breadcrumbs ?? true,
            'back_to_top' => $settings->enable_back_to_top ?? true,
            'preloader' => $settings->enable_preloader ?? false,
            'cta' => $settings->cta_enabled ?? false,
            default => false,
        };
    }

    /**
     * Clear theme cache.
     */
    public function clearCache(): void
    {
        Cache::forget('site_settings');
        Cache::forget('header_settings');
        $this->settings = null;
        $this->headerSettings = null;
    }

    /**
     * Convert array to CSS string.
     */
    protected function arrayToCss(array $styles): string
    {
        $css = '';

        foreach ($styles as $selector => $properties) {
            $css .= "{$selector} {";
            foreach ($properties as $property => $value) {
                if ($value) {
                    $css .= "{$property}: {$value};";
                }
            }
            $css .= '}';
        }

        return $css;
    }
}