<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'author',
        'comments_count',
        'short_description',
        'content',
        'featured_image',
        'category',
        'tags',
        'published_at',
        'is_active',
        'sort_order',
        'quote_text',
        'quote_author',
        'quote_designation',
        'content_2',
        'image_1',
        'image_2',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'tags'         => 'array',
        'published_at' => 'date',
        'is_active'    => 'boolean',
    ];
}
