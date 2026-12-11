<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use App\Notifications\NewBookingNotification;
use App\Models\User;

class Booking extends Model
{
    protected $fillable = [
        'booking_ref',
        'room_id',
        'room_rate_plan_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'guest_address',
        'guest_city',
        'guest_state',
        'guest_pincode',
        'checkin',
        'checkout',
        'nights',
        'adults',
        'children',
        'rooms_count',
        'room_charges',
        'extra_adult_charges',
        'subtotal',
        'coupon_discount',
        'coupon_code',
        'taxes',
        'total_amount',
        'amount_paid',
        'amount_due',
        'payment_type',
        'payment_method',
        'utr_number',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'payment_link_id',
        'payment_link_url',
        'payment_history',
        'status',
        'special_request',
        'ip_address',
    ];

    protected $casts = [
        'checkin'         => 'date',
        'checkout'        => 'date',
        'cancelled_at'    => 'datetime',
        'confirmed_at'    => 'datetime',
        'checked_in_at'   => 'datetime',
        'checked_out_at'  => 'datetime',
        'completed_at'    => 'datetime',
        'refunded_at'     => 'datetime',
        'payment_history' => 'array',
    ];

    // Relationships
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function ratePlan(): BelongsTo
    {
        return $this->belongsTo(RoomRatePlan::class, 'room_rate_plan_id');
    }

    // Auto-generate booking ref
    protected static function booted(): void
    {
        // Auto booking_ref
        static::creating(function (Booking $booking) {
            if (!$booking->booking_ref) {
                $booking->booking_ref = 'SP-' . date('Y') . '-' . str_pad(
                    Booking::whereYear('created_at', date('Y'))->count() + 1,
                    5,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });

        static::created(function (Booking $booking) {
            try {
                // Admin dhundo email se
                $admin = \App\Models\User::where('email', 'admin@seapearl.com')->first();

                if ($admin) {
                    $admin->notify(new NewBookingNotification($booking));
                }
            } catch (\Exception $e) {
                \Log::error('Admin notification failed: ' . $e->getMessage());
            }
        });
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['confirmed', 'checked_in', 'completed']);
    }

    // Helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
