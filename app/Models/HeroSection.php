<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'points',
        'background_image',
        'form_enabled',
        'button_text',
        'button_link',
        'is_active',
        'carousel_enabled',
        'carousel_interval',
    ];

    protected $casts = [
        'points' => 'array',
        'form_enabled' => 'boolean',
        'is_active' => 'boolean',
        'carousel_enabled' => 'boolean',
    ];

    /**
     * Get the active hero section.
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Scope to get only active hero sections.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get slides for carousel.
     */
    public function slides()
    {
        return $this->hasMany(HeroSlide::class, 'hero_section_id')->ordered();
    }

    /**
     * Check if carousel should be shown.
     */
    public function showCarousel(): bool
    {
        return $this->carousel_enabled && $this->slides()->count() > 0;
    }
}