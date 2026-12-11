<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category',
        'title',
        'description',
        'image',
        'icon',
        'button_text',
        'button_modal',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeCab($query)
    {
        return $query->where('category', 'cab');
    }

    public function scopeFerry($query)
    {
        return $query->where('category', 'ferry');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
