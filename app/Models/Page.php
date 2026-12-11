<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'meta_title',
        'meta_description',
        'og_image',
        'is_active',
        'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    /**
     * Get a field value by dot notation: "hero.heading"
     * Falls back to default_value if DB value is empty.
     */
    public function field(string $dotKey, $fallback = null)
    {
        [$sectionKey, $fieldKey] = array_pad(explode('.', $dotKey, 2), 2, null);

        $section = $this->sections->firstWhere('key', $sectionKey);
        if (!$section) return $fallback;

        $field = $section->fields->firstWhere('key', $fieldKey);
        if (!$field) return $fallback;

        return ($field->value !== null && $field->value !== '')
            ? $field->value
            : ($field->default_value ?? $fallback);
    }
}
