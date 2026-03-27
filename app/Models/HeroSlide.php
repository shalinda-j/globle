<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'hero_section_id',
        'title',
        'subtitle',
        'points',
        'background_image',
        'button_text',
        'button_link',
        'show_form',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'points' => 'array',
        'show_form' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the hero section this slide belongs to.
     */
    public function heroSection()
    {
        return $this->belongsTo(HeroSection::class);
    }

    /**
     * Scope to get only active slides.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order slides.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get all active slides for carousel.
     */
    public static function getActiveSlides()
    {
        return static::active()->ordered()->get();
    }
}