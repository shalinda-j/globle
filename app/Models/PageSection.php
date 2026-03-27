<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page_slug',
        'section_name',
        'section_title',
        'sort_order',
        'is_active',
        'background_type',
        'background_color',
        'background_image',
        'background_gradient',
        'background_size',
        'background_position',
        'background_attachment',
        'padding_top',
        'padding_bottom',
        'margin_top',
        'margin_bottom',
        'custom_class',
        'custom_id',
        'container_class',
        'custom_content',
        'animation_type',
        'animation_delay',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active sections.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by page.
     */
    public function scopeForPage($query, string $pageSlug)
    {
        return $query->where('page_slug', $pageSlug);
    }

    /**
     * Scope to order by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get sections for a specific page.
     */
    public static function getForPage(string $pageSlug): \Illuminate\Support\Collection
    {
        return static::active()
            ->forPage($pageSlug)
            ->ordered()
            ->get()
            ->keyBy('section_name');
    }

    /**
     * Generate inline styles for the section.
     */
    public function getInlineStyles(): string
    {
        $styles = [];

        // Padding
        if ($this->padding_top) $styles[] = "padding-top: {$this->padding_top}";
        if ($this->padding_bottom) $styles[] = "padding-bottom: {$this->padding_bottom}";

        // Margin
        if ($this->margin_top) $styles[] = "margin-top: {$this->margin_top}";
        if ($this->margin_bottom) $styles[] = "margin-bottom: {$this->margin_bottom}";

        // Background
        switch ($this->background_type) {
            case 'color':
                if ($this->background_color) $styles[] = "background-color: {$this->background_color}";
                break;
            case 'image':
                if ($this->background_image) {
                    $styles[] = "background-image: url('" . asset($this->background_image) . "')";
                    $styles[] = "background-size: {$this->background_size}";
                    $styles[] = "background-position: {$this->background_position}";
                    $styles[] = "background-attachment: {$this->background_attachment}";
                    $styles[] = "background-repeat: no-repeat";
                }
                break;
            case 'gradient':
                if ($this->background_gradient) $styles[] = "background: {$this->background_gradient}";
                break;
        }

        return implode('; ', $styles);
    }
}