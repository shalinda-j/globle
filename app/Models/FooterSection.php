<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FooterSection extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'section_type',
        'content',
        'image',
        'column_order',
        'column_width',
        'sort_order',
        'links',
        'is_active',
        'title_color',
        'text_color',
    ];

    protected $casts = [
        'links' => 'array',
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
     * Scope to order by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('column_order')->orderBy('sort_order');
    }

    /**
     * Get footer sections grouped by column.
     */
    public static function getGrouped(): array
    {
        return static::active()
            ->ordered()
            ->get()
            ->groupBy('column_order')
            ->toArray();
    }
}