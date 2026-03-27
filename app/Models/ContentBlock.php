<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ContentBlock extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'content_type',
        'content',
        'image',
        'image_alt',
        'location',
        'pages',
        'position',
        'sort_order',
        'start_at',
        'end_at',
        'is_active',
        'custom_class',
        'custom_id',
        'background_color',
    ];

    protected $casts = [
        'pages' => 'array',
        'is_active' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    /**
     * Scope to get only active blocks.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by location.
     */
    public function scopeForLocation($query, string $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Scope to order by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Scope to get currently visible blocks (with scheduling).
     */
    public function scopeVisible($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('start_at')
                ->orWhere('start_at', '<=', now());
        })->where(function ($q) {
            $q->whereNull('end_at')
                ->orWhere('end_at', '>=', now());
        });
    }

    /**
     * Get a block by slug.
     */
    public static function getBySlug(string $slug): ?self
    {
        return static::active()
            ->visible()
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Get blocks for a specific page and location.
     */
    public static function getForPage(string $pageSlug, string $location = null): \Illuminate\Support\Collection
    {
        $query = static::active()->visible();

        if ($location) {
            $query->where(function ($q) use ($location) {
                $q->where('location', $location)
                    ->orWhere('location', 'anywhere');
            });
        }

        return $query->ordered()
            ->get()
            ->filter(function ($block) use ($pageSlug) {
                if (empty($block->pages)) {
                    return true;
                }
                return in_array($pageSlug, $block->pages) || in_array('*', $block->pages);
            });
    }

    /**
     * Render the block content.
     */
    public function render(): string
    {
        $content = $this->content ?? '';

        if ($this->content_type === 'html' || $this->content_type === 'rich_text') {
            return $content;
        }

        return nl2br(e($content));
    }
}