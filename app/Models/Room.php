<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'description',
        'about_1',
        'about_2',
        'price',
        'old_price',
        'offer',
        'rating',
        'reviews',
        'size',
        'bed',
        'guests',
        'view',
        'total_rooms',
        'base_adults',
        'max_guests',
        'free_children',
        'child_free_max_age',
        'max_extra_adults',
        'extra_adult_price',
        'images',
        'featured_image',
        'hero_image',
        'is_featured',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'images'     => 'array',
        'is_featured' => 'boolean',
        'is_active'  => 'boolean',
    ];

    // Relationships
    public function amenities(): HasMany
    {
        return $this->hasMany(RoomAmenity::class)->where('type', 'amenity')->orderBy('sort_order');
    }

    public function services(): HasMany
    {
        return $this->hasMany(RoomAmenity::class)->where('type', 'service')->orderBy('sort_order');
    }

    public function allFeatures(): HasMany
    {
        return $this->hasMany(RoomAmenity::class)->orderBy('sort_order');
    }

    public function ratePlans(): HasMany
    {
        return $this->hasMany(RoomRatePlan::class)->orderBy('sort_order');
    }

    public function activeRatePlans(): HasMany
    {
        return $this->hasMany(RoomRatePlan::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }


    public function availableRooms(string $checkin, string $checkout): int
    {
        $booked = $this->bookings()
            ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
            ->where(function ($q) use ($checkin, $checkout) {
                $q->where('checkin', '<', $checkout)
                    ->where('checkout', '>', $checkin);
            })
            ->sum('rooms_count');

        return max(0, $this->total_rooms - $booked);
    }


    public function isAvailable(string $checkin, string $checkout, int $requestedRooms = 1): bool
    {
        return $this->availableRooms($checkin, $checkout) >= $requestedRooms;
    }


    public function confirmedRooms(string $checkin, string $checkout): int
    {
        return $this->bookings()
            ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
            ->where(function ($q) use ($checkin, $checkout) {
                $q->where('checkin', '<', $checkout)
                    ->where('checkout', '>', $checkin);
            })
            ->sum('rooms_count');
    }


    public function pendingBookingsCount(string $checkin, string $checkout): int
    {
        return $this->bookings()
            ->where('status', 'pending')
            ->where(function ($q) use ($checkin, $checkout) {
                $q->where('checkin', '<', $checkout)
                    ->where('checkout', '>', $checkin);
            })
            ->count();
    }
}
