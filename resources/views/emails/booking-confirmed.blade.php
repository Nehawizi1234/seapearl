<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Booking Confirmed — {{ $booking->booking_ref }}</title>
</head>

<body style="margin:0; padding:0; background:#f7f3ed; font-family: 'Helvetica Neue', Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ed; padding:20px 0;">
        <tr>
            <td align="center">
                <table width="620" cellpadding="0" cellspacing="0"
                    style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.05);">

                    {{-- HEADER --}}
                    <tr>
                        <td style="background:#b98432; padding:30px 40px; text-align:center;">
                            <h1 style="margin:0; color:#fff; font-size:26px; font-weight:800; letter-spacing:0.5px;">
                                SEA PEARL HOMESTAY
                            </h1>
                            <p style="margin:6px 0 0; color:rgba(255,255,255,0.85); font-size:12px;">
                                Your Home Away From Home in Andaman
                            </p>
                        </td>
                    </tr>

                    {{-- GREETING --}}
                    <tr>
                        <td style="padding:30px 40px 10px;">
                            <h2 style="margin:0 0 10px; color:#102445; font-size:20px;">
                                @if ($isAdmin ?? false)
                                    New Confirmed Booking — {{ $booking->guest_name }}
                                @else
                                    Hi {{ $booking->guest_name }},
                                @endif
                            </h2>
                            <p style="margin:0; color:#6c757d; font-size:14px; line-height:1.6;">
                                @if ($isAdmin ?? false)
                                    @if ($booking->status === 'cancelled')
                                        A booking has been <strong style="color:#dc3545;">cancelled</strong>. Details
                                        are given below.
                                    @elseif ($booking->status === 'refunded')
                                        A booking has been <strong style="color:#5d2f91;">refunded</strong>. Details are
                                        given below.
                                    @else
                                        A booking has been <strong style="color:#156f2a;">confirmed</strong>. Details
                                        are given below.
                                    @endif
                                @else
                                    @if ($booking->status === 'cancelled')
                                        Your booking has been <strong style="color:#dc3545;">cancelled</strong>. Below
                                        is the updated invoice
                                        for your reference. If a refund is due, it will be processed as per our
                                        cancellation policy.
                                    @elseif ($booking->status === 'refunded')
                                        Your booking has been <strong style="color:#5d2f91;">refunded</strong>. Below is
                                        the updated invoice
                                        for your reference.
                                    @else
                                        Thank you for choosing Sea Pearl Homestay. Your booking has been
                                        <strong style="color:#156f2a;">confirmed</strong>. Below is your invoice and
                                        booking
                                        details.
                                    @endif
                                @endif
                            </p>
                        </td>
                    </tr>

                    {{-- STATUS BADGE --}}
                    <tr>
                        <td style="padding:0 40px 20px;">
                            <span
                                style="display:inline-block; padding:6px 16px; border-radius:20px; background:#d1f0d8; color:#156f2a; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">
                                Booking {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                            </span>
                        </td>
                    </tr>

                    {{-- INFO BOXES --}}
                    <tr>
                        <td style="padding:0 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="50%" valign="top" style="padding-right:10px;">
                                        <h4
                                            style="font-size:11px; color:#b98432; text-transform:uppercase; letter-spacing:0.5px; margin:0 0 10px;">
                                            Billed To
                                        </h4>
                                        <p style="margin:0 0 4px; font-size:13px; color:#1e1e2d; font-weight:600;">
                                            {{ $booking->guest_name }}
                                        </p>
                                        <p style="margin:0 0 2px; font-size:12px; color:#6c757d;">
                                            {{ $booking->guest_email }}
                                        </p>
                                        <p style="margin:0 0 2px; font-size:12px; color:#6c757d;">
                                            {{ $booking->guest_phone }}
                                        </p>
                                        @if ($booking->guest_address)
                                            <p style="margin:0 0 2px; font-size:12px; color:#6c757d;">
                                                {{ $booking->guest_address }}
                                            </p>
                                        @endif
                                        @if ($booking->guest_city)
                                            <p style="margin:0; font-size:12px; color:#6c757d;">
                                                {{ $booking->guest_city }}, {{ $booking->guest_state }} -
                                                {{ $booking->guest_pincode }}
                                            </p>
                                        @endif
                                    </td>
                                    <td width="50%" valign="top" style="padding-left:10px;">
                                        <h4
                                            style="font-size:11px; color:#b98432; text-transform:uppercase; letter-spacing:0.5px; margin:0 0 10px;">
                                            Booking ID
                                        </h4>
                                        <p
                                            style="margin:0 0 4px; font-size:13px; color:#1e1e2d; font-weight:700; letter-spacing:0.5px;">
                                            {{ $booking->booking_ref }}
                                        </p>
                                        <p style="margin:0 0 10px; font-size:11px; color:#8a8a8a;">
                                            Booked on: {{ $booking->created_at->format('d M Y, h:i A') }}
                                        </p>

                                        <h4
                                            style="font-size:11px; color:#b98432; text-transform:uppercase; letter-spacing:0.5px; margin:14px 0 10px;">
                                            Stay Details
                                        </h4>
                                        <p style="margin:0 0 2px; font-size:12px; color:#6c757d;">
                                            <strong style="color:#102445;">Check-in:</strong>
                                            {{ $booking->checkin->format('d M Y (D)') }}
                                        </p>
                                        <p style="margin:0 0 2px; font-size:12px; color:#6c757d;">
                                            <strong style="color:#102445;">Check-out:</strong>
                                            {{ $booking->checkout->format('d M Y (D)') }}
                                        </p>
                                        <p style="margin:0 0 2px; font-size:12px; color:#6c757d;">
                                            <strong style="color:#102445;">Nights:</strong> {{ $booking->nights }}
                                        </p>
                                        <p style="margin:0; font-size:12px; color:#6c757d;">
                                            <strong style="color:#102445;">Guests:</strong> {{ $booking->adults }}
                                            Adults,
                                            {{ $booking->children }} Children
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ROOM TABLE --}}
                    <tr>
                        <td style="padding:30px 40px 0;">
                            <h4
                                style="font-size:13px; color:#102445; text-transform:uppercase; letter-spacing:0.5px; margin:0 0 12px;">
                                Your Booking
                            </h4>
                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="border-collapse:collapse; border:1px solid #f1f3f5; border-radius:8px; overflow:hidden;">
                                <thead>
                                    <tr style="background:#b98432;">
                                        <th align="left"
                                            style="padding:10px 14px; color:#fff; font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">
                                            Room / Plan
                                        </th>
                                        <th align="right"
                                            style="padding:10px 14px; color:#fff; font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">
                                            Rate
                                        </th>
                                        <th align="right"
                                            style="padding:10px 14px; color:#fff; font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">
                                            Qty
                                        </th>
                                        <th align="right"
                                            style="padding:10px 14px; color:#fff; font-size:11px; text-transform:uppercase; letter-spacing:0.5px;">
                                            Amount
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                            <strong
                                                style="color:#102445;">{{ $booking->room->name ?? 'Room' }}</strong>
                                            @if ($booking->ratePlan)
                                                <br><small
                                                    style="color:#8a8a8a; font-size:11px;">{{ $booking->ratePlan->name }}</small>
                                            @endif
                                        </td>
                                        <td align="right"
                                            style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                            ₹{{ number_format($booking->room_charges / max($booking->nights * $booking->rooms_count, 1), 2) }}
                                        </td>
                                        <td align="right"
                                            style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                            {{ $booking->nights }}N × {{ $booking->rooms_count }}R
                                        </td>
                                        <td align="right"
                                            style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                            ₹{{ number_format($booking->room_charges, 2) }}
                                        </td>
                                    </tr>
                                    @if ($booking->extra_adult_charges > 0)
                                        <tr>
                                            <td
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                Extra Adult Charges
                                            </td>
                                            <td align="right"
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                —
                                            </td>
                                            <td align="right"
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                —
                                            </td>
                                            <td align="right"
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                ₹{{ number_format($booking->extra_adult_charges, 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($booking->coupon_discount > 0)
                                        <tr>
                                            <td
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                Coupon Discount ({{ $booking->coupon_code }})
                                            </td>
                                            <td align="right"
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                —
                                            </td>
                                            <td align="right"
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5;">
                                                —
                                            </td>
                                            <td align="right"
                                                style="padding:12px 14px; font-size:13px; border-bottom:1px solid #f1f3f5; color:#28a745;">
                                                − ₹{{ number_format($booking->coupon_discount, 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    {{-- TOTALS --}}
                    <tr>
                        <td style="padding:20px 40px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="border:1px solid #f1f3f5; border-radius:8px; overflow:hidden;">
                                <tr>
                                    <td
                                        style="padding:10px 16px; font-size:13px; color:#6c757d; border-bottom:1px solid #f1f3f5;">
                                        Subtotal
                                    </td>
                                    <td align="right"
                                        style="padding:10px 16px; font-size:13px; font-weight:600; color:#1e1e2d; border-bottom:1px solid #f1f3f5;">
                                        ₹{{ number_format($booking->subtotal, 2) }}
                                    </td>
                                </tr>
                                @if ($booking->coupon_discount > 0)
                                    <tr>
                                        <td
                                            style="padding:10px 16px; font-size:13px; color:#6c757d; border-bottom:1px solid #f1f3f5;">
                                            Discount
                                        </td>
                                        <td align="right"
                                            style="padding:10px 16px; font-size:13px; font-weight:600; color:#28a745; border-bottom:1px solid #f1f3f5;">
                                            − ₹{{ number_format($booking->coupon_discount, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                <tr style="background:#b98432;">
                                    <td style="padding:14px 16px; font-size:15px; font-weight:700; color:#fff;">
                                        TOTAL
                                    </td>
                                    <td align="right"
                                        style="padding:14px 16px; font-size:15px; font-weight:700; color:#fff;">
                                        ₹{{ number_format($booking->total_amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="padding:10px 16px; font-size:13px; color:#6c757d; border-bottom:1px solid #f1f3f5;">
                                        Amount Paid
                                    </td>
                                    <td align="right"
                                        style="padding:10px 16px; font-size:13px; font-weight:600; color:#28a745; border-bottom:1px solid #f1f3f5;">
                                        ₹{{ number_format($booking->amount_paid, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 16px; font-size:13px; color:#6c757d;">
                                        Amount Due
                                    </td>
                                    <td align="right"
                                        style="padding:10px 16px; font-size:13px; font-weight:600; color:#dc3545;">
                                        ₹{{ number_format($booking->amount_due, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                   

                    {{-- SPECIAL REQUEST --}}
                    @if ($booking->special_request)
                        <tr>
                            <td style="padding:14px 40px 0;">
                                <div style="background:#fdf9f3; padding:14px 18px; border-radius:6px;">
                                    <p style="margin:0; font-size:12px; color:#495057; line-height:1.6;">
                                        <strong style="color:#b98432;">Special Request</strong><br>
                                        {{ $booking->special_request }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endif

                    {{-- PAYMENT HISTORY --}}
                    @if (!empty($booking->payment_history) && count((array) $booking->payment_history) > 0)
                        <tr>
                            <td style="padding:24px 40px 0;">
                                <h4
                                    style="font-size:12px; color:#102445; text-transform:uppercase; letter-spacing:0.5px; margin:0 0 12px;">
                                    Payment History
                                </h4>
                                <table width="100%" cellpadding="0" cellspacing="0"
                                    style="border-collapse:collapse; border:1px solid #f1f3f5; border-radius:8px; overflow:hidden;">
                                    <thead>
                                        <tr style="background:#fafafa;">
                                            <th align="left"
                                                style="padding:8px 10px; color:#495057; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; border-bottom:1px solid #eaeaea;">
                                                Date &amp; Time
                                            </th>
                                            <th align="left"
                                                style="padding:8px 10px; color:#495057; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; border-bottom:1px solid #eaeaea;">
                                                Method
                                            </th>
                                            <th align="left"
                                                style="padding:8px 10px; color:#495057; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; border-bottom:1px solid #eaeaea;">
                                                Type
                                            </th>
                                            <th align="right"
                                                style="padding:8px 10px; color:#495057; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; border-bottom:1px solid #eaeaea;">
                                                Amount
                                            </th>
                                            <th align="left"
                                                style="padding:8px 10px; color:#495057; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; border-bottom:1px solid #eaeaea;">
                                                Note / Txn ID
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($booking->payment_history as $entry)
                                            <tr>
                                                <td
                                                    style="padding:10px; font-size:11px; color:#6c757d; border-bottom:1px solid #f4f4f4;">
                                                    {{ $entry['at'] ?? '—' }}
                                                </td>
                                                <td style="padding:10px; border-bottom:1px solid #f4f4f4;">
                                                    <span
                                                        style="display:inline-block; padding:3px 8px; border-radius:3px; font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px;
                                                            @if (($entry['method'] ?? '') === 'razorpay') background:#e3edff; color:#0b4fc2;
                                                            @elseif (($entry['method'] ?? '') === 'cash') background:#d1f0d8; color:#156f2a;
                                                            @elseif (($entry['method'] ?? '') === 'bank_transfer') background:#fce4d6; color:#8a4a12;
                                                            @elseif (($entry['method'] ?? '') === 'cheque') background:#f0e1e1; color:#8a3535;
                                                            @else background:#e2e3e5; color:#383d41; @endif">
                                                        {{ $entry['method'] ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td
                                                    style="padding:10px; font-size:11px; color:#1e1e2d; border-bottom:1px solid #f4f4f4;">
                                                    {{ ucfirst($entry['type'] ?? '—') }}
                                                </td>
                                                <td class="right"
                                                    style="font-size: 11px; font-weight: bold; 
    @if (($entry['type'] ?? '') === 'refund') color: #a3222f; @else color: #14733a; @endif">
                                                    @if (($entry['type'] ?? '') === 'refund')
                                                        − ₹{{ number_format($entry['amount'] ?? 0, 2) }}
                                                    @else
                                                        + ₹{{ number_format($entry['amount'] ?? 0, 2) }}
                                                    @endif
                                                </td>
                                                <td
                                                    style="padding:10px; font-size:11px; color:#495057; border-bottom:1px solid #f4f4f4;">
                                                    {{ $entry['note'] ?? '' }}
                                                    @if (!empty($entry['txn_id']))
                                                        <br><span
                                                            style="font-family:'Courier New', monospace; font-size:10px; color:#8a8a8a;">{{ $entry['txn_id'] }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif


                                       {{-- PAYMENT LINK + SITE URL (only for guests, only if amount due > 0) --}}
                    @if (!($isAdmin ?? false) && !empty($paymentLinkUrl) && $booking->amount_due > 0)
                        <tr>
                            <td style="padding:28px 40px 0;">
                                <table width="100%" cellpadding="0" cellspacing="0"
                                    style="background:#fdf9f3; border-radius:10px; border:2px dashed #b98432;">
                                    <tr>
                                        <td align="center" style="padding:24px 20px;">
                                            <h3 style="margin:0 0 8px; font-size:16px; color:#102445; font-weight:700;">
                                                💳 Complete Your Payment
                                            </h3>
                                            <p style="margin:0 0 18px; font-size:13px; color:#6c757d; line-height:1.6;">
                                                Your remaining balance of
                                                <strong style="color:#b98432;">₹{{ number_format($booking->amount_due, 2) }}</strong>
                                                can be paid securely online now.
                                            </p>

                                            <a href="{{ $paymentLinkUrl }}"
                                                style="display:inline-block; background:#b98432; color:#fff; padding:14px 40px; border-radius:8px; text-decoration:none; font-size:15px; font-weight:700;">
                                                Pay ₹{{ number_format($booking->amount_due, 0) }} Now
                                            </a>

                                            <p style="margin:18px 0 0; font-size:12px; color:#8a8a8a;">
                                                Or copy this link:
                                                <br>
                                                <a href="{{ $paymentLinkUrl }}"
                                                    style="color:#b98432; word-break:break-all; font-size:11px;">{{ $paymentLinkUrl }}</a>
                                            </p>

                                            <p style="margin:14px 0 0; font-size:11px; color:#8a8a8a; line-height:1.6;">
                                                Secured by <strong>Razorpay</strong> — UPI, Card, Netbanking, Wallet accepted.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif

                    {{-- SITE URL (only for guests) --}}
                    @if (!($isAdmin ?? false))
                        <tr>
                            <td style="padding:20px 40px 0; text-align:center;">
                                <p style="margin:0 0 8px; font-size:12px; color:#6c757d;">
                                    Need to view or manage your booking?
                                </p>
                                <a href="{{ config('app.url') }}"
                                    style="color:#b98432; font-size:13px; font-weight:700; text-decoration:none;">
                                    Visit {{ config('app.url') }}
                                </a>
                            </td>
                        </tr>
                    @endif



                    {{-- TERMS & CONDITIONS --}}
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <h4
                                style="font-size:12px; color:#102445; text-transform:uppercase; letter-spacing:0.5px; margin:0 0 12px;">
                                Note / Terms & Conditions
                            </h4>
                            <ul style="margin:0; padding-left:18px; font-size:11.5px; color:#6c757d; line-height:1.8;">
                                <li>Check-in time is 12:00 PM and Check-out time is 10:00 AM. Early check-in / late
                                    check-out is subject to availability.</li>
                                <li>Valid government-issued photo ID (Aadhaar, Driving License, Voter ID, Passport) is
                                    mandatory at the time of check-in. PAN card is not a valid proof.</li>
                                <li>Free cancellation up to 48 hours before check-in. Cancellations made within 48 hours
                                    will be subject to a hotel fee equal to one night's booking amount.</li>
                                <li>Any extra services (laundry, food, activities, cab, ferry) availed during the stay
                                    are to be paid directly at the property.</li>
                                <li>Unmarried couples are requested to carry valid ID proof. The property reserves the
                                    right of admission.</li>
                                <li>Smoking and alcohol consumption are not permitted inside the rooms. Designated areas
                                    only.</li>
                                <li>Pets are not allowed on the premises.</li>
                                <li>In case of any damage to property, the guest will be liable to pay the
                                    repair/replacement charges.</li>
                                <li>The property is not responsible for any loss of personal belongings. Please use the
                                    locker facility.</li>
                                <li>All disputes are subject to the jurisdiction of Port Blair, Andaman & Nicobar
                                    Islands only.</li>
                            </ul>
                        </td>
                    </tr>


                    {{-- IMPORTANT NOTE --}}
                    <tr>
                        <td style="padding:24px 40px 0;">
                            <div style="background:#fdf9f3; padding:14px 18px; border-radius:6px;">
                                <p style="margin:0; font-size:11.5px; color:#495057; line-height:1.7;">
                                    <strong style="color:#b98432;">Important:</strong><br>
                                    Please do not reply to this email. It is an automated mailbox.
                                    For any assistance, please contact us at
                                    <a href="mailto:seapearlhomestay059@gmail.com"
                                        style="color:#b98432; text-decoration:none;">seapearlhomestay059@gmail.com</a>
                                    or call <strong>+91-9933272874</strong>.
                                    Kindly carry a valid ID proof at the time of check-in.
                                </p>
                            </div>
                        </td>
                    </tr>
                    {{-- FOOTER --}}
                    <tr>
                        <td style="padding:30px 40px 20px; text-align:center; border-top:1px solid #f1f3f5;">
                            <p style="margin:0 0 8px; font-size:14px; color:#102445; font-weight:700;">
                                Thank you for choosing Sea Pearl Homestay!
                            </p>
                            <p style="margin:0 0 6px; font-size:12px; color:#6c757d;">
                                We look forward to hosting you in the beautiful Andaman Islands.
                            </p>
                            <p style="margin:0 0 4px; font-size:12px; color:#b98432; font-weight:600;">
                                Sea Pearl Homestay — Your Home Away From Home
                            </p>
                            <p style="margin:12px 0 4px; font-size:11px; color:#8a8a8a;">
                                Phonix Bay Road, Marine Hill, Sri Vijaya Puram,<br>
                                Andaman and Nicobar Islands 744101
                            </p>

                            <p style="margin:14px 0 0; font-size:10px; color:#adb5bd;">
                                This is a computer-generated invoice. No signature required.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
