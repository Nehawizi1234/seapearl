@extends('backend.includes.layout')

@section('css')
    <style>
        /* ============== PAYMENT + REQUEST GRID ============== */
        .inv-info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 24px;
        }

        .inv-info-row .inv-info-block {
            margin-bottom: 0;
            height: 100%;
        }

        .inv-page {
            background: #ffffff;
            max-width: 900px;
            margin: 0 auto 30px;
            padding: 50px 55px;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }

        @media (max-width: 768px) {
            .inv-info-row {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

        /* ============== HEADER ============== */
        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 24px;
            margin-bottom: 32px;
        }

        .inv-brand-name {
            font-family: Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            color: #102445;
            letter-spacing: 1px;
            margin: 0 0 8px;
        }

        .inv-brand-tag {
            font-size: 11px;
            color: #b98432;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 12px;
        }

        .inv-brand-line {
            font-size: 12px;
            color: #6c757d;
            margin: 3px 0;
            line-height: 1.5;
        }

        .inv-title-block {
            text-align: right;
        }

        .inv-title-word {
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: 700;
            color: #b98432;
            letter-spacing: 3px;
            margin: 0 0 10px;
        }

        .inv-title-meta {
            font-size: 11px;
            color: #6c757d;
            margin: 3px 0;
            letter-spacing: 0.3px;
        }

        .inv-title-meta strong {
            color: #102445;
            font-weight: 700;
        }

        .inv-status {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 12px;
        }

        .inv-status.confirmed {
            background: #e6f7ec;
            color: #14733a;
        }

        .inv-status.pending {
            background: #fff4e0;
            color: #a4690c;
        }

        .inv-status.cancelled {
            background: #fde8ea;
            color: #a3222f;
        }

        .inv-status.checked_in {
            background: #e3edff;
            color: #0b4fc2;
        }

        .inv-status.checked_out {
            background: #eef0f4;
            color: #4a5568;
        }

        .inv-status.completed {
            background: #e6f7ec;
            color: #14733a;
        }

        .inv-status.refunded {
            background: #f0e6fb;
            color: #5d2f91;
        }

        /* ============== INFO GRID ============== */
        .inv-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 28px 0;
            margin-bottom: 32px;
            border-top: 1px solid #eef1f6;
            border-bottom: 1px solid #eef1f6;
        }

        .inv-info-heading {
            font-size: 10px;
            font-weight: 700;
            color: #b98432;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 14px;
        }

        .inv-info-line {
            font-size: 13px;
            color: #343a40;
            margin: 5px 0;
            line-height: 1.6;
        }

        .inv-info-line strong {
            color: #102445;
            font-weight: 700;
        }

        .inv-info-line.muted {
            color: #6c757d;
        }

        /* ============== SECTION HEADING ============== */
        .inv-section-title {
            font-size: 11px;
            font-weight: 700;
            color: #102445;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 16px;
        }

        /* ============== ITEMS TABLE ============== */
        .inv-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .inv-items thead th {
            background: #102445;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 12px 16px;
            text-align: left;
        }

        .inv-items thead th.right {
            text-align: right;
        }

        .inv-items tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: #343a40;
            border-bottom: 1px solid #f1f3f5;
            vertical-align: top;
        }

        .inv-items tbody td.right {
            text-align: right;
        }

        .inv-items tbody td .sub {
            display: block;
            font-size: 11px;
            color: #8a8a8a;
            margin-top: 3px;
        }

        .inv-items tbody tr:last-child td {
            border-bottom: 1px solid #eef1f6;
        }

        /* ============== TOTALS ============== */
        .inv-totals {
            margin-left: auto;
            width: 340px;
            margin-bottom: 32px;
        }

        .inv-totals-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #343a40;
        }

        .inv-totals-row span:first-child {
            color: #6c757d;
        }

        .inv-totals-row span:last-child {
            color: #102445;
            font-weight: 600;
        }

        .inv-totals-row.grand {
            padding: 16px 0 8px;
            margin-top: 10px;
            border-top: 2px solid #102445;
        }

        .inv-totals-row.grand span:first-child {
            font-size: 12px;
            font-weight: 700;
            color: #102445;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .inv-totals-row.grand span:last-child {
            font-family: Georgia, serif;
            font-size: 20px;
            font-weight: 700;
            color: #b98432;
        }

        .inv-totals-row.paid span:last-child {
            color: #14733a;
        }

        .inv-totals-row.due span:last-child {
            color: #a3222f;
        }

        /* ============== PAYMENT INFO ============== */
        .inv-info-block {
            background: #fbfcfe;
            padding: 20px 24px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .inv-info-block .inv-section-title {
            margin-bottom: 12px;
        }

        .inv-info-block p {
            margin: 4px 0;
            font-size: 12.5px;
            color: #495057;
            line-height: 1.7;
        }

        .inv-info-block strong {
            color: #102445;
            font-weight: 700;
        }

        /* ============== TERMS ============== */
        .inv-terms {
            padding-top: 24px;
            margin-top: 32px;
            border-top: 1px solid #eef1f6;
        }

        .inv-terms-list {
            margin: 0;
            padding-left: 18px;
            font-size: 12px;
            color: #6c757d;
            line-height: 1.9;
        }

        .inv-terms-list li {
            margin-bottom: 2px;
        }

        /* ============== COMPANY ============== */
        .inv-company {
            padding-top: 24px;
            margin-top: 32px;
            border-top: 1px solid #eef1f6;
        }

        .inv-company-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .inv-company-grid p {
            margin: 0 0 8px;
            font-size: 12px;
            color: #6c757d;
            line-height: 1.7;
        }

        .inv-company-grid strong {
            color: #102445;
            font-weight: 700;
        }

        /* ============== IMPORTANT ============== */
        .inv-important {
            background: #fdf9f3;
            padding: 18px 22px;
            border-radius: 8px;
            margin-top: 32px;
        }

        .inv-important p {
            margin: 0;
            font-size: 12px;
            color: #495057;
            line-height: 1.8;
        }

        .inv-important strong {
            color: #b98432;
        }

        /* ============== FOOTER ============== */
        .inv-footer-note {
            margin-top: 32px;
            padding-top: 22px;
            border-top: 1px solid #eef1f6;
            text-align: center;
        }

        .inv-footer-note p {
            margin: 5px 0;
            font-size: 11px;
            color: #8a8a8a;
            line-height: 1.6;
        }

        .inv-footer-note p.thanks {
            font-size: 13px;
            font-weight: 700;
            color: #102445;
        }

        .inv-footer-note p.brand {
            font-size: 11px;
            color: #b98432;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .inv-footer-note p.tiny {
            font-size: 10px;
            color: #adb5bd;
            margin-top: 12px;
        }

        /* ============== ACTION BAR ============== */
        .inv-action-bar {
            max-width: 900px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .inv-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            border: 0;
            cursor: pointer;
        }

        .inv-btn-back {
            background: #f5f6f8;
            color: #495057;
        }

        .inv-btn-back:hover {
            background: #e9ecef;
            color: #102445;
        }

        .inv-btn-pdf {
            background: #b98432;
            color: #ffffff;
        }

        .inv-btn-pdf:hover {
            background: #9b6820;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* ============== PRINT ============== */
        @media print {

            .inv-action-bar,
            .sidebar,
            .header,
            .footer {
                display: none !important;
            }

            .inv-page {
                box-shadow: none;
                padding: 20px;
                margin: 0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- ACTION BAR --}}
        <div class="inv-action-bar">
            <a href="{{ route('backend.bookings.show', $booking) }}" class="inv-btn inv-btn-back">
                <i class="fas fa-arrow-left"></i> Back to Booking
            </a>
            <a href="{{ route('backend.bookings.invoice', $booking) }}" class="inv-btn inv-btn-pdf">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>

        {{-- INVOICE PAGE --}}
        <div class="inv-page">

            {{-- HEADER --}}
            <div class="inv-header">
                <div>
                    <h1 class="inv-brand-name">SEA PEARL HOMESTAY</h1>
                    <p class="inv-brand-tag">Your Home Away From Home</p>
                    <p class="inv-brand-line">Phonix Bay Road, Marine Hill, Sri Vijaya Puram</p>
                    <p class="inv-brand-line">Andaman and Nicobar Islands 744101</p>
                    <p class="inv-brand-line">+91-9933272874 &nbsp;•&nbsp; seapearlhomestay059@gmail.com</p>
                </div>
                <div class="inv-title-block">
                    <h2 class="inv-title-word">INVOICE</h2>
                    <p class="inv-title-meta"><strong>Invoice #</strong> {{ $booking->booking_ref }}</p>
                    <p class="inv-title-meta"><strong>Date</strong> {{ $booking->created_at->format('d M Y') }}</p>
                    <span class="inv-status {{ $booking->status }}">
                        {{ str_replace('_', ' ', $booking->status) }}
                    </span>
                </div>
            </div>

            {{-- INFO GRID --}}
            <div class="inv-info-grid">
                <div>
                    <h4 class="inv-info-heading">Billed To</h4>
                    <p class="inv-info-line"><strong>{{ $booking->guest_name }}</strong></p>
                    <p class="inv-info-line muted">{{ $booking->guest_email }}</p>
                    <p class="inv-info-line muted">{{ $booking->guest_phone }}</p>
                    @if ($booking->guest_address)
                        <p class="inv-info-line muted">{{ $booking->guest_address }}</p>
                    @endif
                    @if ($booking->guest_city)
                        <p class="inv-info-line muted">
                            {{ $booking->guest_city }}, {{ $booking->guest_state }} - {{ $booking->guest_pincode }}
                        </p>
                    @endif
                </div>
                <div>
                    <h4 class="inv-info-heading">Stay Details</h4>
                    <p class="inv-info-line"><strong>Room:</strong> {{ $booking->room->name ?? '—' }}</p>
                    @if ($booking->ratePlan)
                        <p class="inv-info-line"><strong>Plan:</strong> {{ $booking->ratePlan->name }}</p>
                    @endif
                    <p class="inv-info-line"><strong>Check-in:</strong> {{ $booking->checkin->format('d M Y (D)') }}</p>
                    <p class="inv-info-line"><strong>Check-out:</strong> {{ $booking->checkout->format('d M Y (D)') }}</p>
                    <p class="inv-info-line"><strong>Nights:</strong> {{ $booking->nights }}</p>
                    <p class="inv-info-line">
                        <strong>Guests:</strong> {{ $booking->adults }} Adults, {{ $booking->children }} Children
                    </p>
                    <p class="inv-info-line"><strong>Rooms:</strong> {{ $booking->rooms_count }}</p>
                </div>
            </div>

            {{-- ITEMS TABLE --}}
            <h4 class="inv-section-title">Booking Summary</h4>
            <table class="inv-items">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="right">Rate</th>
                        <th class="right">Qty</th>
                        <th class="right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            {{ $booking->room->name ?? 'Room' }}
                            @if ($booking->ratePlan)
                                <span class="sub">{{ $booking->ratePlan->name }}</span>
                            @endif
                        </td>
                        <td class="right">
                            ₹{{ number_format($booking->room_charges / max($booking->nights * $booking->rooms_count, 1), 2) }}
                        </td>
                        <td class="right">{{ $booking->nights }} × {{ $booking->rooms_count }}</td>
                        <td class="right">₹{{ number_format($booking->room_charges, 2) }}</td>
                    </tr>

                    @if ($booking->extra_adult_charges > 0)
                        <tr>
                            <td>Extra Adult Charges</td>
                            <td class="right">—</td>
                            <td class="right">—</td>
                            <td class="right">₹{{ number_format($booking->extra_adult_charges, 2) }}</td>
                        </tr>
                    @endif

                    @if ($booking->coupon_discount > 0)
                        <tr>
                            <td>Coupon Discount <span class="sub">{{ $booking->coupon_code }}</span></td>
                            <td class="right">—</td>
                            <td class="right">—</td>
                            <td class="right" style="color:#14733a;">
                                − ₹{{ number_format($booking->coupon_discount, 2) }}
                            </td>
                        </tr>
                    @endif

                    @if ($booking->taxes > 0)
                        <tr>
                            <td>Taxes &amp; Fees</td>
                            <td class="right">—</td>
                            <td class="right">—</td>
                            <td class="right">₹{{ number_format($booking->taxes, 2) }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            {{-- TOTALS --}}
            <div class="inv-totals">
                <div class="inv-totals-row">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($booking->subtotal, 2) }}</span>
                </div>
                @if ($booking->coupon_discount > 0)
                    <div class="inv-totals-row">
                        <span>Discount</span>
                        <span style="color:#14733a;">− ₹{{ number_format($booking->coupon_discount, 2) }}</span>
                    </div>
                @endif
                @if ($booking->taxes > 0)
                    <div class="inv-totals-row">
                        <span>Taxes</span>
                        <span>₹{{ number_format($booking->taxes, 2) }}</span>
                    </div>
                @endif
                <div class="inv-totals-row grand">
                    <span>Total</span>
                    <span>₹{{ number_format($booking->total_amount, 2) }}</span>
                </div>
                <div class="inv-totals-row paid">
                    <span>Amount Paid</span>
                    <span>₹{{ number_format($booking->amount_paid, 2) }}</span>
                </div>
                <div class="inv-totals-row due">
                    <span>Amount Due</span>
                    <span>₹{{ number_format($booking->amount_due, 2) }}</span>
                </div>
            </div>

                      {{-- SPECIAL REQUEST --}}
            @if ($booking->special_request)
                <div class="inv-info-block">
                    <h4 class="inv-section-title">Special Request</h4>
                    <p>{{ $booking->special_request }}</p>
                </div>
            @endif

            {{-- PAYMENT HISTORY --}}
            @if (!empty($booking->payment_history) && count((array) $booking->payment_history) > 0)
                <div style="margin-top: 32px;">
                    <h4 class="inv-section-title">Payment History</h4>
                    <table style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr style="background:#fafafa;">
                                <th
                                    style="padding:10px 12px; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.4px; color:#495057; text-align:left; border-bottom:1px solid #eaeaea;">
                                    Date &amp; Time
                                </th>
                                <th
                                    style="padding:10px 12px; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.4px; color:#495057; text-align:left; border-bottom:1px solid #eaeaea;">
                                    Method
                                </th>
                                <th
                                    style="padding:10px 12px; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.4px; color:#495057; text-align:left; border-bottom:1px solid #eaeaea;">
                                    Type
                                </th>
                                <th
                                    style="padding:10px 12px; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.4px; color:#495057; text-align:right; border-bottom:1px solid #eaeaea;">
                                    Amount
                                </th>
                                <th
                                    style="padding:10px 12px; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.4px; color:#495057; text-align:left; border-bottom:1px solid #eaeaea;">
                                    Note / Transaction ID
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->payment_history as $entry)
                                <tr>
                                    <td
                                        style="padding:12px; font-size:11.5px; color:#6c757d; border-bottom:1px solid #f4f4f4; vertical-align:top;">
                                        {{ $entry['at'] ?? '—' }}
                                    </td>
                                    <td style="padding:12px; border-bottom:1px solid #f4f4f4; vertical-align:top;">
                                        <span
                                            style="display:inline-block; padding:3px 9px; border-radius:4px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px;
                                                @if (($entry['method'] ?? '') === 'razorpay') background:#e3edff; color:#0b4fc2;
                                                @elseif (($entry['method'] ?? '') === 'cash') background:#d1f0d8; color:#156f2a;
                                                @elseif (($entry['method'] ?? '') === 'bank_transfer') background:#fce4d6; color:#8a4a12;
                                                @elseif (($entry['method'] ?? '') === 'upi') background:#e3edff; color:#0b4fc2;
                                                @else background:#e2e3e5; color:#383d41; @endif">
                                            {{ $entry['method'] ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td
                                        style="padding:12px; font-size:11.5px; color:#1e1e2d; border-bottom:1px solid #f4f4f4; vertical-align:top;">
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
                                        style="padding:12px; font-size:11.5px; color:#495057; border-bottom:1px solid #f4f4f4; vertical-align:top;">
                                        {{ $entry['note'] ?? '' }}
                                        @if (!empty($entry['txn_id']))
                                            <div
                                                style="font-family:'Courier New', monospace; font-size:11px; color:#495057; margin-top:3px; word-break:break-all; background:#f8f9fa; padding:2px 6px; border-radius:3px; display:inline-block;">
                                                {{ $entry['txn_id'] }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- TERMS --}}
            <div class="inv-terms">
                <h4 class="inv-section-title">Note / Terms &amp; Conditions</h4>
                <ul class="inv-terms-list">
                    <li>Check-in time is 12:00 PM and Check-out time is 10:00 AM. Early check-in / late check-out is subject
                        to availability.</li>
                    <li>Valid government-issued photo ID (Aadhaar, Driving License, Voter ID, Passport) is mandatory at the
                        time of check-in. PAN card is not a valid proof.</li>
                    <li>Free cancellation up to 48 hours before check-in. Cancellations made within 48 hours will be subject
                        to a hotel fee equal to one night's booking amount.</li>
                    <li>Any extra services (laundry, food, activities, cab, ferry) availed during the stay are to be paid
                        directly at the property.</li>
                    <li>Unmarried couples are requested to carry valid ID proof. The property reserves the right of
                        admission.</li>
                    <li>Smoking and alcohol consumption are not permitted inside the rooms. Designated areas only.</li>
                    <li>Pets are not allowed on the premises.</li>
                    <li>In case of any damage to property, the guest will be liable to pay the repair/replacement charges.
                    </li>
                    <li>The property is not responsible for any loss of personal belongings. Please use the locker facility.
                    </li>
                    <li>All disputes are subject to the jurisdiction of Port Blair, Andaman &amp; Nicobar Islands only.</li>
                </ul>
            </div>

            {{-- COMPANY --}}
            <div class="inv-company">
                <h4 class="inv-section-title">Sea Pearl Homestay Details</h4>
                <div class="inv-company-grid">
                    <div>
                        <p><strong>Business Name:</strong> Sea Pearl Homestay</p>
                        <p><strong>Address:</strong><br>
                            Phonix Bay Road, Marine Hill,<br>
                            Sri Vijaya Puram,<br>
                            Andaman and Nicobar Islands 744101
                        </p>
                        <p><strong>Phone:</strong> +91-9933272874</p>
                        <p><strong>Email:</strong> seapearlhomestay059@gmail.com</p>
                    </div>
                    <div>
                        <p><strong>GSTIN:</strong> — (Not Registered)</p>
                        <p><strong>Service Category:</strong> Reservation services for accommodation</p>
                        <p><strong>Check-in:</strong> 12:00 PM</p>
                        <p><strong>Check-out:</strong> 10:00 AM</p>
                    </div>
                </div>
            </div>

            {{-- IMPORTANT --}}
            <div class="inv-important">
                <p>
                    <strong>Important:</strong><br>
                    Please do not reply to this email. It is an automated mailbox.
                    For any assistance, please contact us at
                    <a href="mailto:seapearlhomestay059@gmail.com" style="color:#b98432; text-decoration:none;">
                        seapearlhomestay059@gmail.com
                    </a>
                    or call <strong>+91-9933272874</strong>.
                    Kindly carry a valid ID proof at the time of check-in.
                </p>
            </div>

            {{-- FOOTER --}}
            <div class="inv-footer-note">
                <p class="thanks">Thank you for choosing Sea Pearl Homestay!</p>
                <p>We look forward to hosting you in the beautiful Andaman Islands.</p>
                <p class="brand">SEA PEARL HOMESTAY — YOUR HOME AWAY FROM HOME</p>
                <p>Phonix Bay Road, Marine Hill, Sri Vijaya Puram, Andaman and Nicobar Islands 744101</p>
                <p class="tiny">This is a computer-generated invoice. No signature required.</p>
            </div>

        </div>
    </div>
@endsection
