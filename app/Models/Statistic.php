<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Statistic extends Model
{
    protected $fillable = [
        'icon',
        'number',
        'label',
        'suffix',
        'link',
        'country_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the country this statistic is related to.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Get the link URL (with fallback).
     */
    public function getLinkUrl(): ?string
    {
        if (!$this->link) {
            return null;
        }

        // If it's already a full URL, return as-is
        if (str_starts_with($this->link, 'http')) {
            return $this->link;
        }

        // Otherwise, treat as internal route
        return url($this->link);
    }
}