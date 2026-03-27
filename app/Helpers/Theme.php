<?php

namespace App\Helpers;

use App\Services\ThemeService;

class Theme
{
    protected static ?ThemeService $service = null;

    /**
     * Get the theme service instance.
     */
    public static function service(): ThemeService
    {
        if (static::$service === null) {
            static::$service = app(ThemeService::class);
        }

        return static::$service;
    }

    /**
     * Get CSS variables.
     */
    public static function cssVariables(): string
    {
        return static::service()->getCssVariables();
    }

    /**
     * Get header styles.
     */
    public static function headerStyles(): string
    {
        return static::service()->getHeaderStyles();
    }

    /**
     * Get custom CSS.
     */
    public static function customCss(): string
    {
        return static::service()->getCustomCss();
    }

    /**
     * Get custom JS.
     */
    public static function customJs(): string
    {
        return static::service()->getCustomJs();
    }

    /**
     * Get header class.
     */
    public static function headerClass(): string
    {
        return static::service()->getHeaderClass();
    }

    /**
     * Check if feature is enabled.
     */
    public static function enabled(string $feature): bool
    {
        return static::service()->isFeatureEnabled($feature);
    }

    /**
     * Get site setting value.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::service()->getSettings();

        if (!$settings) {
            return $default;
        }

        return $settings->{$key} ?? $default;
    }

    /**
     * Clear theme cache.
     */
    public static function clearCache(): void
    {
        static::service()->clearCache();
    }
}