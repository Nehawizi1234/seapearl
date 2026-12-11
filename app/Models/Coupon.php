<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'title', 'description',
        'type', 'value',
        'valid_from', 'valid_to',
        'usage_limit', 'used_count',
        'is_active',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_to'   => 'date',
        'is_active'  => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    
    public function isValid(float $bookingAmount, ?string $checkin = null): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'This coupon is no longer active.'];
        }

      
        $compareDate = $checkin
            ? Carbon::parse($checkin)->startOfDay()
            : now()->startOfDay();

        if ($this->valid_from && $this->valid_from->startOfDay()->gt($compareDate)) {
            return [
                'valid'   => false,
                'message' => 'This coupon is valid for stays from '
                             . $this->valid_from->format('d M Y') . ' onwards.',
            ];
        }

        if ($this->valid_to && $this->valid_to->endOfDay()->lt($compareDate)) {
            return [
                'valid'   => false,
                'message' => 'This coupon is valid till '
                             . $this->valid_to->format('d M Y') . ' only.',
            ];
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon has reached its usage limit.'];
        }

        return ['valid' => true, 'message' => 'Coupon applied successfully!'];
    }

    public function calculateDiscount(float $bookingAmount): float
    {
        if ($this->type === 'percent') {
            $discount = ($bookingAmount * $this->value) / 100;
        } else {
            $discount = $this->value;
        }

        return min($discount, $bookingAmount);
    }
}