<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Mail\BookingConfirmedMail;
use App\Mail\BookingCompletedMail;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Booking::with(['room', 'ratePlan'])
            ->orderByDesc('created_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $bookings = $query->get();

        $counts = [
            'all'         => Booking::count(),
            'pending'     => Booking::where('status', 'pending')->count(),
            'confirmed'   => Booking::where('status', 'confirmed')->count(),
            'completed'   => Booking::where('status', 'completed')->count(),
            'checked_in'  => Booking::where('status', 'checked_in')->count(),
            'checked_out' => Booking::where('status', 'checked_out')->count(),
            'cancelled'   => Booking::where('status', 'cancelled')->count(),
            'refunded'    => Booking::where('status', 'refunded')->count(),
        ];

        return view('backend.pages.room.guest-list', compact('bookings', 'status', 'counts'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['room', 'ratePlan']);
        return view('backend.pages.room.guest-details', compact('booking'));
    }

    /**
     * Confirm booking — Advance payment received
     * Admin ne manually UTR verify kiya aur advance aaya
     */
    public function confirm(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Only pending bookings can be confirmed.');
        }

        // Status sirf confirmed karo — amount_paid touch mat karo
        // (Razorpay ya manual entry se already set hai)
        $booking->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
        ]);

        $booking->load(['room', 'ratePlan']);

        // Send email
        try {
            Mail::to($booking->guest_email)->send(new \App\Mail\BookingConfirmedMail($booking, false));
        } catch (\Exception $e) {
            \Log::error('User booking email failed: ' . $e->getMessage());
        }

        try {
            $adminEmail = config('mail.admin_email', 'seapearlhomestay059@gmail.com');
            Mail::to($adminEmail)->send(new \App\Mail\BookingConfirmedMail($booking, true));
        } catch (\Exception $e) {
            \Log::error('Admin booking email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Booking confirmed. Email sent to guest & admin.');
    }

    /**
     * Cancel booking
     */
    public function cancel(Request $request, Booking $booking)
    {
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Refresh + load relationships
        $booking->refresh();
        $booking->load(['room', 'ratePlan']);

        // Send cancellation email + invoice to GUEST
        try {
            Mail::to($booking->guest_email)
                ->send(new \App\Mail\BookingConfirmedMail($booking, false));
        } catch (\Exception $e) {
            \Log::error('Guest cancellation email failed: ' . $e->getMessage());
        }

        // Send to ADMIN
        try {
            $adminEmail = config('mail.admin_email', 'seapearlhomestay059@gmail.com');
            Mail::to($adminEmail)
                ->send(new \App\Mail\BookingConfirmedMail($booking, true));
        } catch (\Exception $e) {
            \Log::error('Admin cancellation email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Booking cancelled. Cancellation email with invoice sent to guest & admin.');
    }

    /**
     * Refund booking
     */
    public function refund(Request $request, Booking $booking)
    {
        $request->validate([
            'refund_amount' => 'required|numeric|min:0|max:' . $booking->amount_paid,
            'refund_note'   => 'nullable|string|max:255',
        ]);

        // Append to payment_history
        $history = $booking->payment_history ?? [];
        $history[] = [
            'type'   => 'refund',
            'method' => 'manual',
            'amount' => $request->refund_amount,
            'note'   => $request->refund_note ?? 'Refund processed by admin',
            'at'     => now()->format('Y-m-d H:i:s'),
        ];

        $booking->update([
            'status'          => 'refunded',
            'refund_amount'   => $request->refund_amount,
            'refunded_at'     => now(),
            'payment_history' => $history,
        ]);

        $booking->refresh();
        $booking->load(['room', 'ratePlan']);

        // Send refund email + invoice to GUEST
        try {
            Mail::to($booking->guest_email)
                ->send(new \App\Mail\BookingConfirmedMail($booking, false));
        } catch (\Exception $e) {
            \Log::error('Guest refund email failed: ' . $e->getMessage());
        }

        // Send to ADMIN
        try {
            $adminEmail = config('mail.admin_email', 'seapearlhomestay059@gmail.com');
            Mail::to($adminEmail)
                ->send(new \App\Mail\BookingConfirmedMail($booking, true));
        } catch (\Exception $e) {
            \Log::error('Admin refund email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Refund of ₹' . number_format($request->refund_amount, 0) . ' recorded. Invoice sent to guest & admin.');
    }

    /**
     * Delete booking
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking deleted.');
    }

    /**
     * Mark booking as completed — Full payment received
     * Admin ne manually UTR verify kiya aur full amount aaya
     */
    public function markCompleted(Request $request, Booking $booking)
    {
        if (!in_array($booking->status, ['pending', 'confirmed', 'checked_in'])) {
            return back()->with('error', 'This booking cannot be marked as completed.');
        }

        $booking->update([
            'status'       => 'completed',
            'amount_paid'  => $booking->total_amount,
            'amount_due'   => 0,
            'confirmed_at' => $booking->confirmed_at ?? now(),
            'completed_at' => now(),
        ]);

        // Send email to guest
        try {
            Mail::to($booking->guest_email)->send(new BookingConfirmedMail($booking));
        } catch (\Exception $e) {
            \Log::error('Booking email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Booking marked as completed. Full payment received (₹' . number_format($booking->total_amount, 0) . ').');
    }

    /**
     * Update payment amount — Custom partial payment
     * Admin koi bhi amount daal sakta hai
     */
    /**
     * Add a new payment (cash / bank / upi) to the booking.
     * Admin enters the amount RECEIVED (not total).
     */
    public function updatePayment(Request $request, Booking $booking)
    {
        $request->validate([
            'add_amount' => 'required|numeric|min:1',
            'method' => 'required|in:cash,upi,bank_transfer',
            'note'       => 'nullable|string|max:255',
        ]);

        $addAmount = (float) $request->add_amount;
        $totalAmount = $booking->total_amount;

        // New total paid
        $newPaid = min($booking->amount_paid + $addAmount, $totalAmount);
        $newDue = max(0, $totalAmount - $newPaid);

        // Status auto-decide
        $status = $booking->status;
        if ($newPaid >= $totalAmount) {
            $status = 'completed';
        } elseif ($newPaid > 0 && in_array($booking->status, ['pending'])) {
            $status = 'confirmed';
        }

        // Payment history append — record the ADDED amount
        $history = $booking->payment_history ?? [];
        $history[] = [
            'type'   => 'payment',
            'method' => $request->method,
            'amount' => $addAmount,
            'note'   => $request->note ?? 'Payment received',
            'at'     => now()->format('Y-m-d H:i:s'),
        ];

        $booking->update([
            'amount_paid'     => $newPaid,
            'amount_due'      => $newDue,
            'status'          => $status,
            'payment_history' => $history,
            'confirmed_at'    => $booking->confirmed_at ?? ($newPaid > 0 ? now() : null),
            'completed_at'    => $status === 'completed' ? ($booking->completed_at ?? now()) : $booking->completed_at,
        ]);

        // Send updated invoice email
        $booking->refresh();
        $this->sendInvoiceEmail($booking);

        return back()->with('success', '₹' . number_format($addAmount, 2) . ' added. Total paid: ₹' . number_format($newPaid, 2) . '. Status: ' . ucfirst($status) . '. Invoice sent to guest.');
    }


    /**
     * Generate Razorpay Payment Link for remaining amount
     */
    public function generatePaymentLink(Request $request, Booking $booking)
    {
        if ($booking->amount_due <= 0) {
            return back()->with('error', 'No amount due. Booking is fully paid.');
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Payment link can only be generated for pending or confirmed bookings.');
        }

        try {
            $api = new \Razorpay\Api\Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $amountInPaise = (int) round($booking->amount_due * 100);

            $link = $api->paymentLink->create([
                'amount'          => $amountInPaise,
                'currency'        => 'INR',
                'accept_partial'  => false,
                'description'     => 'Remaining payment for booking ' . $booking->booking_ref,
                'customer'        => [
                    'name'    => $booking->guest_name,
                    'email'   => $booking->guest_email,
                    'contact' => $booking->guest_phone,
                ],
                'notify'          => [
                    'sms'   => false,
                    'email' => false,
                ],
                'reminder_enable' => true,
                'notes'           => [
                    'booking_ref' => $booking->booking_ref,
                    'booking_id'  => $booking->id,
                ],
                'callback_url'    => route('payment-link.callback') . '?booking_ref=' . $booking->booking_ref,
                'callback_method' => 'get',
            ]);

            $booking->update([
                'payment_link_id' => $link['id'],
                'payment_link_url' => $link['short_url'],
            ]);

            // Send link via email
            try {
                Mail::to($booking->guest_email)->send(
                    new \App\Mail\PaymentLinkMail($booking, $link['short_url'])
                );
            } catch (\Exception $e) {
                \Log::error('Payment link email failed: ' . $e->getMessage());
            }

            return back()->with('success', 'Payment link generated for ₹' . number_format($booking->amount_due, 0) . ' and sent to guest email.');
        } catch (\Exception $e) {
            \Log::error('Payment link generation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to generate payment link: ' . $e->getMessage());
        }
    }

    /**
     * Send invoice email helper
     */
    private function sendInvoiceEmail(Booking $booking)
    {
        $booking->load(['room', 'ratePlan']);

        try {
            Mail::to($booking->guest_email)->send(new \App\Mail\BookingConfirmedMail($booking, false));
        } catch (\Exception $e) {
            \Log::error('Guest invoice email failed: ' . $e->getMessage());
        }

        try {
            $adminEmail = config('mail.admin_email', 'seapearlhomestay059@gmail.com');
            Mail::to($adminEmail)->send(new \App\Mail\BookingConfirmedMail($booking, true));
        } catch (\Exception $e) {
            \Log::error('Admin invoice email failed: ' . $e->getMessage());
        }
    }
}
