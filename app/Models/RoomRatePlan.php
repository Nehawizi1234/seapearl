<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomRatePlan extends Model
{
    protected $fillable = [
        'room_id',
        'name',
        'badge',
        'description',
        'features',
        'image',
        'old_price',
        'price',
        'price_raw',
        'offer',
        'tax_note',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'features'  => 'array',
        'is_active' => 'boolean',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
