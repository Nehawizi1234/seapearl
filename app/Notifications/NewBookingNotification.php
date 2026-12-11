<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookingNotification extends Notification
{
    use Queueable;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'booking_id'    => $this->booking->id,
            'booking_ref'   => $this->booking->booking_ref,
            'guest_name'    => $this->booking->guest_name,
            'room_name'     => $this->booking->room->name ?? '—',
            'checkin'       => $this->booking->checkin->format('d M Y'),
            'total_amount'  => $this->booking->total_amount,
            'message'       => 'New booking from ' . $this->booking->guest_name . ' (' . $this->booking->booking_ref . ')',
            'url'           => route('backend.bookings.show', $this->booking->id),
        ];
    }
}
