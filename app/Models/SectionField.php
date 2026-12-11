<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionField extends Model
{
    protected $fillable = [
        'page_section_id',
        'key',
        'label',
        'type',
        'value',
        'default_value',
        'sort_order',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }
}
