<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterLink extends Model
{
    protected $fillable = [
        'label',
        'url',
        'column',
        'sort_order',
    ];

    /**
     * Scope to filter by column.
     */
    public function scopeColumn($query, string $column)
    {
        return $query->where('column', $column);
    }

    /**
     * Scope to get useful links.
     */
    public function scopeUsefulLinks($query)
    {
        return $query->where('column', 'useful_links');
    }

    /**
     * Scope to get contact links.
     */
    public function scopeContact($query)
    {
        return $query->where('column', 'contact');
    }

    /**
     * Scope to get social links.
     */
    public function scopeSocial($query)
    {
        return $query->where('column', 'social');
    }

    /**
     * Scope to order by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}