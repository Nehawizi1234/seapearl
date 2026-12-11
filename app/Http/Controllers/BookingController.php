<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomRatePlan;
use App\Mail\BookingConfirmedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id'  => 'required|exists:rooms,id',
            'checkin'  => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
            'rooms'    => 'nullable|integer|min:1',
        ]);

        $room = Room::find($request->room_id);
        $requestedRooms = (int) ($request->rooms ?? 1);
        $available = $room->availableRooms($request->checkin, $request->checkout);

        return response()->json([
            'available'    => $available,
            'total_rooms'  => $room->total_rooms,
            'requested'    => $requestedRooms,
            'is_available' => $available >= $requestedRooms,
            'message' => $available >= $requestedRooms
                ? "{$available} room(s) available for these dates"
                : "Only {$available} " . ($available === 1 ? 'room is' : 'rooms are') . " available for the selected dates. Please reduce the number of rooms or choose another date.",
        ]);
    }

    /**
     * Create Razorpay order
     */
    public function createRazorpayOrder(Request $request)
    {
        $request->validate([
            'amount'       => 'required|integer|min:100',
            'room_id'      => 'required|exists:rooms,id',
            'guest_name'   => 'required|string',
            'guest_email'  => 'required|email',
            'guest_phone'  => 'required|string',
            'payment_type' => 'required|in:full,advance',
        ]);

        try {
            $api = new \Razorpay\Api\Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $order = $api->order->create([
                'receipt'  => 'rcpt_' . time() . '_' . rand(1000, 9999),
                'amount'   => $request->amount,
                'currency' => 'INR',
                'notes'    => [
                    'room_id'      => $request->room_id,
                    'guest_name'   => $request->guest_name,
                    'guest_email'  => $request->guest_email,
                    'guest_phone'  => $request->guest_phone,
                    'payment_type' => $request->payment_type,
                ],
            ]);

            return response()->json([
                'success'  => true,
                'order_id' => $order['id'],
                'amount'   => $order['amount'],
                'currency' => $order['currency'],
                'key'      => config('services.razorpay.key'),
                'prefill'  => [
                    'name'    => $request->guest_name,
                    'email'   => $request->guest_email,
                    'contact' => $request->guest_phone,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Razorpay order create failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment gateway error. Please try again.',
            ], 500);
        }
    }

    /**
     * Store booking (handles hotel / razorpay)
     */
    public function store(Request $request)
    {
        Log::info('BOOKING STORE:', $request->all());

        $request->validate([
            'room_id'              => 'required|exists:rooms,id',
            'room_rate_plan_id'    => 'nullable|exists:room_rate_plans,id',
            'guest_name'           => 'required|string|max:255',
            'guest_email'          => 'required|email|max:255',
            'guest_phone'          => 'required|string|max:20',
            'guest_address'        => 'nullable|string|max:255',
            'guest_city'           => 'nullable|string|max:100',
            'guest_state'          => 'nullable|string|max:100',
            'guest_pincode'        => 'nullable|string|max:10',
            'checkin'              => 'required|date|after_or_equal:today',
            'checkout'             => 'required|date|after:checkin',
            'adults'               => 'required|integer|min:1',
            'children'             => 'nullable|integer|min:0',
            'rooms_count'          => 'required|integer|min:1',
            'payment_type'         => 'nullable|in:full,advance',
            'payment_method'       => 'nullable|in:hotel,online',
            'coupon_code'          => 'nullable|string|max:50',
            'coupon_discount'      => 'nullable|numeric|min:0',
            'razorpay_order_id'    => 'nullable|string',
            'razorpay_payment_id'  => 'nullable|string',
            'razorpay_signature'   => 'nullable|string',
        ]);

        $paymentMethod = $request->payment_method ?? 'hotel';
        if (!in_array($paymentMethod, ['hotel', 'online'])) {
            $paymentMethod = 'hotel';
        }

        $paymentType = $request->payment_type ?? 'full';
        if (!in_array($paymentType, ['full', 'advance'])) {
            $paymentType = 'full';
        }

        // If online, verify Razorpay signature
        if ($paymentMethod === 'online') {
            if (!$request->razorpay_order_id || !$request->razorpay_payment_id || !$request->razorpay_signature) {
                return back()->withInput()->with('error', 'Payment verification failed. Missing payment details.');
            }

            try {
                $api = new \Razorpay\Api\Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );

                $api->utility->verifyPaymentSignature([
                    'razorpay_order_id'   => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature'  => $request->razorpay_signature,
                ]);
            } catch (\Exception $e) {
                Log::error('Razorpay signature verification failed: ' . $e->getMessage());
                return back()->withInput()->with('error', 'Payment verification failed. Please contact support.');
            }
        }

        try {
            $booking = DB::transaction(function () use ($request, $paymentMethod, $paymentType) {
                $room = Room::lockForUpdate()->find($request->room_id);

                if (!$room->isAvailable($request->checkin, $request->checkout, $request->rooms_count)) {
                    $available = $room->availableRooms($request->checkin, $request->checkout);
                    throw new \Exception("Only {$available} room(s) available for the selected dates.");
                }

                $nights = \Carbon\Carbon::parse($request->checkin)
                    ->diffInDays(\Carbon\Carbon::parse($request->checkout));

                $plan = $request->room_rate_plan_id
                    ? RoomRatePlan::find($request->room_rate_plan_id)
                    : $room->activeRatePlans->first();

                $basePrice = $plan ? $plan->price_raw : (int) preg_replace('/[^0-9]/', '', $room->price);
                $roomsCount = $request->rooms_count;

                $roomCharges = $basePrice * $nights * $roomsCount;

                $baseAdults = $room->base_adults * $roomsCount;
                $extraAdults = max(0, $request->adults - $baseAdults);
                $extraAdultCharges = $extraAdults * $room->extra_adult_price * $nights;

                $subtotal = $roomCharges + $extraAdultCharges;
                $couponDiscount = min((float) $request->coupon_discount, $subtotal);
                $taxes = 0;
                $totalAmount = $subtotal - $couponDiscount + $taxes;

                // ============================
                // PAYMENT LOGIC
                // ============================
                $amountPaid = 0;
                $status = 'pending';
                $paymentHistory = [];
                $confirmedAt = null;
                $completedAt = null;

                if ($paymentMethod === 'online') {
                    $amountPaid = $paymentType === 'advance'
                        ? round($totalAmount * 0.30, 2)
                        : $totalAmount;

                    if ($paymentType === 'full') {
                        $status = 'completed';
                        $completedAt = now();
                        $confirmedAt = now();
                    } else {
                        $status = 'confirmed';
                        $confirmedAt = now();
                    }

                    $paymentHistory[] = [
                        'type'      => $paymentType,
                        'method'    => 'razorpay',
                        'amount'    => $amountPaid,
                        'txn_id'    => $request->razorpay_payment_id,
                        'order_id'  => $request->razorpay_order_id,
                        'note'      => $paymentType === 'advance' ? '30% advance via Razorpay' : 'Full payment via Razorpay',
                        'at'        => now()->format('Y-m-d H:i:s'),
                    ];
                } else {
                    $status = 'pending';
                }

                $amountDue = max(0, $totalAmount - $amountPaid);

                $booking = Booking::create([
                    'room_id'              => $room->id,
                    'room_rate_plan_id'    => $plan->id ?? null,
                    'guest_name'           => $request->guest_name,
                    'guest_email'          => $request->guest_email,
                    'guest_phone'          => $request->guest_phone,
                    'guest_address'        => $request->guest_address,
                    'guest_city'           => $request->guest_city,
                    'guest_state'          => $request->guest_state,
                    'guest_pincode'        => $request->guest_pincode,
                    'checkin'              => $request->checkin,
                    'checkout'             => $request->checkout,
                    'nights'               => $nights,
                    'adults'               => $request->adults,
                    'children'             => $request->children ?? 0,
                    'rooms_count'          => $roomsCount,
                    'room_charges'         => $roomCharges,
                    'extra_adult_charges'  => $extraAdultCharges,
                    'subtotal'             => $subtotal,
                    'coupon_discount'      => $couponDiscount,
                    'coupon_code'          => $request->coupon_code,
                    'taxes'                => $taxes,
                    'total_amount'         => $totalAmount,
                    'amount_paid'          => $amountPaid,
                    'amount_due'           => $amountDue,
                    'payment_type'         => $paymentType,
                    'payment_method'       => $paymentMethod,
                    'utr_number'           => null,
                    'razorpay_order_id'    => $request->razorpay_order_id,
                    'razorpay_payment_id'  => $request->razorpay_payment_id,
                    'razorpay_signature'   => $request->razorpay_signature,
                    'payment_history'      => $paymentHistory,
                    'status'               => $status,
                    'confirmed_at'         => $confirmedAt,
                    'completed_at'         => $completedAt,
                    'special_request'      => $request->special_request,
                    'ip_address'           => $request->ip(),
                ]);

                if ($request->coupon_code) {
                    $coupon = \App\Models\Coupon::where('code', strtoupper($request->coupon_code))->first();
                    if ($coupon) {
                        $coupon->increment('used_count');
                    }
                }

                return $booking;
            });

            // ============================
            // GENERATE PAYMENT LINK (if amount_due > 0)
            // ============================
            $paymentLinkUrl = null;
            if ($booking->amount_due > 0) {
                $paymentLinkUrl = $this->generatePaymentLinkOnly($booking);
            }

            // ============================
            // SEND INVOICE EMAIL (payment link embedded)
            // ============================
            $this->sendBookingEmails($booking, $paymentLinkUrl);

            $successMsg = $paymentMethod === 'online'
                ? 'Booking confirmed! Payment received. Invoice sent to your email.'
                : 'Booking received! Our team will contact you shortly. Invoice sent to your email.';

            return redirect()
                ->route('booking.success', $booking->booking_ref)
                ->with('success', $successMsg);
        } catch (\Exception $e) {
            Log::error('Booking store failed: ' . $e->getMessage());
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Send invoice email to guest + admin
     * @param string|null $paymentLinkUrl  Razorpay payment link for guest
     */
    private function sendBookingEmails(Booking $booking, ?string $paymentLinkUrl = null)
    {
        $booking->load(['room', 'ratePlan']);

        try {
            Mail::to($booking->guest_email)->send(
                new BookingConfirmedMail($booking, false, $paymentLinkUrl)
            );
        } catch (\Exception $e) {
            Log::error('Guest booking email failed: ' . $e->getMessage());
        }

        try {
            $adminEmail = config('mail.admin_email', 'seapearlhomestay059@gmail.com');
            Mail::to($adminEmail)->send(
                new BookingConfirmedMail($booking, true, null)  // admin ko payment link nahi
            );
        } catch (\Exception $e) {
            Log::error('Admin booking email failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate Razorpay payment link for remaining amount.
     * Returns short_url or null.
     * NOTE: Does NOT send email — caller embeds link in invoice email.
     */
    private function generatePaymentLinkOnly(Booking $booking): ?string
    {
        try {
            $api = new \Razorpay\Api\Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $amountInPaise = (int) round($booking->amount_due * 100);

            if ($amountInPaise < 100) {
                return null;
            }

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
                'payment_link_id'  => $link['id'],
                'payment_link_url' => $link['short_url'],
            ]);

            Log::info('Payment link generated: ' . $booking->booking_ref . ' → ' . $link['short_url']);

            return $link['short_url'];

        } catch (\Exception $e) {
            Log::error('Payment link generation failed for ' . $booking->booking_ref . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Razorpay Webhook handler
     */
    public function razorpayWebhook(Request $request)
    {
        $webhookSecret = config('services.razorpay.webhook_secret');
        $webhookSignature = $request->header('X-Razorpay-Signature');
        $payload = $request->getContent();

        $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
        if (!hash_equals($expectedSignature, $webhookSignature)) {
            Log::warning('Razorpay webhook signature mismatch');
            return response()->json(['status' => 'invalid signature'], 400);
        }

        $data = json_decode($payload, true);
        $event = $data['event'] ?? null;

        Log::info('Razorpay webhook: ' . $event, $data);

        try {
            if ($event === 'payment.captured' || $event === 'payment_link.paid') {
                $paymentEntity = $data['payload']['payment']['entity'] ?? null;
                $orderId = $paymentEntity['order_id'] ?? null;
                $paymentId = $paymentEntity['id'] ?? null;
                $amount = ($paymentEntity['amount'] ?? 0) / 100;

                if (!$orderId && isset($data['payload']['payment_link']['entity']['id'])) {
                    $linkId = $data['payload']['payment_link']['entity']['id'];
                    $booking = Booking::where('payment_link_id', $linkId)->first();
                } else {
                    $booking = Booking::where('razorpay_order_id', $orderId)->first();
                }

                if ($booking) {
                    $history = $booking->payment_history ?? [];
                    $history[] = [
                        'type'     => 'webhook',
                        'method'   => 'razorpay',
                        'amount'   => $amount,
                        'txn_id'   => $paymentId,
                        'note'     => 'Webhook: ' . $event,
                        'at'       => now()->format('Y-m-d H:i:s'),
                    ];

                    $newPaid = $booking->amount_paid + $amount;
                    $newDue = max(0, $booking->total_amount - $newPaid);
                    $newStatus = $booking->status;

                    if ($newDue <= 0) {
                        $newStatus = 'completed';
                    } elseif (in_array($booking->status, ['pending'])) {
                        $newStatus = 'confirmed';
                    }

                    $booking->update([
                        'amount_paid'          => $newPaid,
                        'amount_due'           => $newDue,
                        'razorpay_payment_id'  => $paymentId ?: $booking->razorpay_payment_id,
                        'payment_history'      => $history,
                        'status'               => $newStatus,
                        'confirmed_at'         => $booking->confirmed_at ?? now(),
                        'completed_at'         => $newStatus === 'completed' ? now() : $booking->completed_at,
                    ]);

                    Log::info('Webhook: booking ' . $booking->booking_ref . ' updated');
                }
            }
        } catch (\Exception $e) {
            Log::error('Webhook processing failed: ' . $e->getMessage());
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Handle Razorpay payment link callback
     */
    public function paymentLinkCallback(Request $request)
    {
        $bookingRef = $request->query('booking_ref');
        $razorpayPaymentId = $request->query('razorpay_payment_id');
        $razorpayPaymentLinkId = $request->query('razorpay_payment_link_id');
        $razorpayPaymentLinkReferenceId = $request->query('razorpay_payment_link_reference_id');
        $razorpayPaymentLinkStatus = $request->query('razorpay_payment_link_status');
        $razorpaySignature = $request->query('razorpay_signature');

        if (!$bookingRef) {
            return redirect('/')->with('error', 'Invalid payment callback.');
        }

        $booking = Booking::where('booking_ref', $bookingRef)->first();

        if (!$booking) {
            return redirect('/')->with('error', 'Booking not found.');
        }

        if ($booking->amount_due <= 0) {
            return redirect()->route('booking.success', $booking->booking_ref)
                ->with('success', 'Booking already fully paid.');
        }

        if ($razorpayPaymentLinkStatus === 'paid' && $razorpaySignature) {
            try {
                $api = new \Razorpay\Api\Api(
                    config('services.razorpay.key'),
                    config('services.razorpay.secret')
                );

                $api->utility->verifyPaymentSignature([
                    'razorpay_payment_link_id'           => $razorpayPaymentLinkId,
                    'razorpay_payment_link_reference_id' => $razorpayPaymentLinkReferenceId,
                    'razorpay_payment_link_status'       => $razorpayPaymentLinkStatus,
                    'razorpay_payment_id'                => $razorpayPaymentId,
                    'razorpay_signature'                 => $razorpaySignature,
                ]);
            } catch (\Exception $e) {
                \Log::error('Payment link signature verification failed: ' . $e->getMessage());
                return redirect()->route('booking.success', $booking->booking_ref)
                    ->with('error', 'Payment verification failed. Please contact us.');
            }

            try {
                $payment = $api->payment->fetch($razorpayPaymentId);
                $paidAmount = $payment['amount'] / 100;
            } catch (\Exception $e) {
                $paidAmount = $booking->amount_due;
            }

            $newPaid = min($booking->amount_paid + $paidAmount, $booking->total_amount);
            $newDue = max(0, $booking->total_amount - $newPaid);
            $newStatus = $newDue <= 0 ? 'completed' : 'confirmed';

            $history = $booking->payment_history ?? [];
            $history[] = [
                'type'    => 'payment',
                'method'  => 'razorpay',
                'amount'  => $paidAmount,
                'txn_id'  => $razorpayPaymentId,
                'link_id' => $razorpayPaymentLinkId,
                'note'    => 'Payment link — ' . $razorpayPaymentLinkReferenceId,
                'at'      => now()->format('Y-m-d H:i:s'),
            ];

            $booking->update([
                'amount_paid'         => $newPaid,
                'amount_due'          => $newDue,
                'status'              => $newStatus,
                'razorpay_payment_id' => $razorpayPaymentId,
                'payment_history'     => $history,
                'confirmed_at'        => $booking->confirmed_at ?? now(),
                'completed_at'        => $newStatus === 'completed' ? ($booking->completed_at ?? now()) : $booking->completed_at,
            ]);

            try {
                $booking->refresh();
                Mail::to($booking->guest_email)->send(new \App\Mail\BookingConfirmedMail($booking, false));
                $adminEmail = config('mail.admin_email', 'seapearlhomestay059@gmail.com');
                Mail::to($adminEmail)->send(new \App\Mail\BookingConfirmedMail($booking, true));
            } catch (\Exception $e) {
                \Log::error('Payment link invoice email failed: ' . $e->getMessage());
            }

            return redirect()->route('booking.success', $booking->booking_ref)
                ->with('success', 'Payment of ₹' . number_format($paidAmount, 2) . ' received. Invoice sent to your email.');
        }

        return redirect()->route('booking.success', $booking->booking_ref)
            ->with('error', 'Payment was not successful. Please try again.');
    }

    public function success($ref)
    {
        $booking = Booking::with(['room', 'ratePlan'])->where('booking_ref', $ref)->firstOrFail();
        return view('frontend.booking-success', compact('booking'));
    }

    public function roomInfo(Room $room)
    {
        $firstImg = $room->images[0] ?? null;
        $imgSrc = $firstImg
            ? (str_starts_with($firstImg, 'uploads/') ? asset('storage/' . $firstImg) : asset($firstImg))
            : asset('assets/images/resources/about1.png');

        return response()->json([
            'name'              => $room->name,
            'price_raw'         => (int) preg_replace('/[^0-9]/', '', $room->price),
            'base_adults'       => $room->base_adults,
            'max_extra_adults'  => $room->max_extra_adults,
            'extra_adult_price' => $room->extra_adult_price,
            'free_children'     => $room->free_children,
            'max_guests'        => $room->max_guests,
            'view'              => $room->view,
            'image'             => $imgSrc,
        ]);
    }
}