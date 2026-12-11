<?php

namespace App\Mail;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $isAdmin;
    public $paymentLinkUrl;

    /**
     * @param Booking     $booking
     * @param bool        $isAdmin
     * @param string|null $paymentLinkUrl  Razorpay payment link for remaining amount
     */
    public function __construct(Booking $booking, bool $isAdmin = false, ?string $paymentLinkUrl = null)
    {
        $this->booking = $booking;
        $this->isAdmin = $isAdmin;
        $this->paymentLinkUrl = $paymentLinkUrl;
    }

    public function build()
    {
        $pdf = Pdf::loadView('backend.invoice.pdf', ['booking' => $this->booking]);
        $pdf->setPaper('A4', 'portrait');

        $status = $this->booking->status;
        $ref = $this->booking->booking_ref;

        if ($status === 'cancelled') {
            $subject = $this->isAdmin
                ? "Booking Cancelled — {$ref} ({$this->booking->guest_name})"
                : "Booking Cancelled — {$ref}";
        } elseif ($status === 'refunded') {
            $subject = $this->isAdmin
                ? "Booking Refunded — {$ref} ({$this->booking->guest_name})"
                : "Refund Processed — {$ref}";
        } elseif ($status === 'completed') {
            $subject = $this->isAdmin
                ? "Booking Completed — {$ref} ({$this->booking->guest_name})"
                : "Booking Completed — {$ref}";
        } else {
            $subject = $this->isAdmin
                ? "New Booking Confirmed — {$ref} ({$this->booking->guest_name})"
                : "Booking Confirmed — {$ref}";
        }

        return $this->subject($subject)
            ->view('emails.booking-confirmed')
            ->with([
                'booking'        => $this->booking,
                'isAdmin'        => $this->isAdmin,
                'paymentLinkUrl' => $this->paymentLinkUrl,
            ])
            ->attachData($pdf->output(), 'Invoice-' . $ref . '.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}