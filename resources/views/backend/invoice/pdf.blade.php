<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice — {{ $booking->booking_ref }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #343a40;
            line-height: 1.5;
            padding: 30px 40px;
        }

        /* ============== HEADER ============== */
        .header {
            width: 100%;
            margin-bottom: 28px;
        }

        .header td {
            vertical-align: top;
        }

        .brand-name {
            font-family: 'DejaVu Serif', Georgia, serif;
            font-size: 22px;
            font-weight: bold;
            color: #102445;
            letter-spacing: 1px;
            margin: 0 0 6px;
        }

        .brand-tag {
            font-size: 9px;
            color: #b98432;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin: 0 0 10px;
        }

        .brand-line {
            font-size: 10px;
            color: #6c757d;
            margin: 2px 0;
            line-height: 1.5;
        }

        .title-block {
            text-align: right;
        }

        .title-word {
            font-family: 'DejaVu Serif', Georgia, serif;
            font-size: 26px;
            font-weight: bold;
            color: #b98432;
            letter-spacing: 3px;
            margin: 0 0 8px;
        }

        .title-meta {
            font-size: 10px;
            color: #6c757d;
            margin: 2px 0;
        }

        .title-meta strong {
            color: #102445;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
            border-radius: 3px;
        }

        .status-confirmed {
            background: #e6f7ec;
            color: #14733a;
        }

        .status-pending {
            background: #fff4e0;
            color: #a4690c;
        }

        .status-cancelled {
            background: #fde8ea;
            color: #a3222f;
        }

        .status-checked_in {
            background: #e3edff;
            color: #0b4fc2;
        }

        .status-checked_out {
            background: #eef0f4;
            color: #4a5568;
        }

        .status-completed {
            background: #e6f7ec;
            color: #14733a;
        }

        .status-refunded {
            background: #f0e6fb;
            color: #5d2f91;
        }

        /* ============== DIVIDER ============== */
        .divider {
            border-top: 1px solid #eef1f6;
            margin: 20px 0;
        }

        /* ============== INFO GRID ============== */
        .info-grid {
            width: 100%;
            margin-bottom: 24px;
        }

        .info-grid td {
            vertical-align: top;
            width: 50%;
            padding-right: 20px;
        }

        .info-grid td:last-child {
            padding-right: 0;
            padding-left: 20px;
        }

        .info-heading {
            font-size: 9px;
            font-weight: bold;
            color: #b98432;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin: 0 0 10px;
        }

        .info-line {
            font-size: 11px;
            color: #343a40;
            margin: 4px 0;
            line-height: 1.6;
        }

        .info-line strong {
            color: #102445;
            font-weight: bold;
        }

        .info-line.muted {
            color: #6c757d;
        }

        /* ============== SECTION TITLE ============== */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #102445;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin: 0 0 12px;
        }

        /* ============== ITEMS TABLE ============== */
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items thead th {
            background: #102445;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 12px;
            text-align: left;
        }

        .items thead th.right {
            text-align: right;
        }

        .items tbody td {
            padding: 11px 12px;
            font-size: 11px;
            color: #343a40;
            border-bottom: 1px solid #f1f3f5;
            vertical-align: top;
        }

        .items tbody td.right {
            text-align: right;
        }

        .items tbody td .sub {
            display: block;
            font-size: 9px;
            color: #8a8a8a;
            margin-top: 2px;
        }

        .items tbody tr:last-child td {
            border-bottom: 1px solid #eef1f6;
        }

        /* ============== TOTALS ============== */
        .totals {
            width: 300px;
            margin-left: auto;
            margin-bottom: 24px;
        }

        .totals-row {
            width: 100%;
            padding: 6px 0;
        }

        .totals-row td {
            font-size: 11px;
            color: #343a40;
        }

        .totals-row td:first-child {
            color: #6c757d;
            text-align: left;
        }

        .totals-row td:last-child {
            text-align: right;
            color: #102445;
            font-weight: bold;
        }

        .totals-row.grand {
            border-top: 2px solid #102445;
            padding-top: 12px;
        }

        .totals-row.grand td:first-child {
            font-size: 11px;
            font-weight: bold;
            color: #102445;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .totals-row.grand td:last-child {
            font-family: 'DejaVu Serif', Georgia, serif;
            font-size: 18px;
            font-weight: bold;
            color: #b98432;
        }

        .totals-row.paid td:last-child {
            color: #14733a;
        }

        .totals-row.due td:last-child {
            color: #a3222f;
        }

        /* ============== INFO BLOCK ============== */
        .info-block {
            background: #fbfcfe;
            padding: 16px 20px;
            margin-bottom: 16px;
        }

        .info-block p {
            margin: 3px 0;
            font-size: 11px;
            color: #495057;
            line-height: 1.7;
        }

        .info-block strong {
            color: #102445;
            font-weight: bold;
        }

        /* ============== TERMS ============== */
        .terms-section {
            margin-top: 24px;
        }

        .terms-list {
            margin: 0;
            padding-left: 16px;
            font-size: 10px;
            color: #6c757d;
            line-height: 1.8;
        }

        .terms-list li {
            margin-bottom: 2px;
        }

        /* ============== COMPANY ============== */
        .company-section {
            margin-top: 24px;
        }

        .company-grid {
            width: 100%;
        }

        .company-grid td {
            vertical-align: top;
            width: 50%;
            padding-right: 20px;
        }

        .company-grid td:last-child {
            padding-right: 0;
            padding-left: 20px;
        }

        .company-grid p {
            margin: 0 0 6px;
            font-size: 10px;
            color: #6c757d;
            line-height: 1.7;
        }

        .company-grid strong {
            color: #102445;
            font-weight: bold;
        }

        /* ============== IMPORTANT ============== */
        .important-block {
            background: #fdf9f3;
            padding: 14px 18px;
            margin-top: 24px;
        }

        .important-block p {
            margin: 0;
            font-size: 10px;
            color: #495057;
            line-height: 1.8;
        }

        .important-block strong {
            color: #b98432;
        }

        /* ============== FOOTER ============== */
        .footer-note {
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid #eef1f6;
            text-align: center;
        }

        .footer-note p {
            margin: 4px 0;
            font-size: 10px;
            color: #8a8a8a;
            line-height: 1.6;
        }

        .footer-note p.thanks {
            font-size: 12px;
            font-weight: bold;
            color: #102445;
        }

        .footer-note p.brand {
            font-size: 10px;
            color: #b98432;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .footer-note p.tiny {
            font-size: 9px;
            color: #adb5bd;
            margin-top: 10px;
        }

        /* ============== PAYMENT + REQUEST SIDE BY SIDE ============== */
        .info-block-row {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .info-block-row>tbody>tr>td {
            width: 50%;
            vertical-align: top;
            background: #fbfcfe;
            padding: 16px 20px;
        }

        .info-block-row>tbody>tr>td:first-child {
            border-right: 6px solid #ffffff;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <table class="header">
        <tr>
            <td>
                <h1 class="brand-name">SEA PEARL HOMESTAY</h1>
                <p class="brand-tag">Your Home Away From Home</p>
                <p class="brand-line">Phonix Bay Road, Marine Hill, Sri Vijaya Puram</p>
                <p class="brand-line">Andaman and Nicobar Islands 744101</p>
                <p class="brand-line">+91-9933272874 &nbsp;•&nbsp; seapearlhomestay059@gmail.com</p>
            </td>
            <td class="title-block">
                <h2 class="title-word">INVOICE</h2>
                <p class="title-meta"><strong>Invoice #</strong> {{ $booking->booking_ref }}</p>
                <p class="title-meta"><strong>Date</strong> {{ $booking->created_at->format('d M Y') }}</p>
                <span class="status-badge status-{{ $booking->status }}">
                    {{ str_replace('_', ' ', $booking->status) }}
                </span>
            </td>
        </tr>
    </table>

    {{-- INFO GRID --}}
    <table class="info-grid">
        <tr>
            <td>
                <h4 class="info-heading">Billed To</h4>
                <p class="info-line"><strong>{{ $booking->guest_name }}</strong></p>
                <p class="info-line muted">{{ $booking->guest_email }}</p>
                <p class="info-line muted">{{ $booking->guest_phone }}</p>
                @if ($booking->guest_address)
                    <p class="info-line muted">{{ $booking->guest_address }}</p>
                @endif
                @if ($booking->guest_city)
                    <p class="info-line muted">
                        {{ $booking->guest_city }}, {{ $booking->guest_state }} - {{ $booking->guest_pincode }}
                    </p>
                @endif
            </td>
            <td>
                <h4 class="info-heading">Stay Details</h4>
                <p class="info-line"><strong>Room:</strong> {{ $booking->room->name ?? '—' }}</p>
                @if ($booking->ratePlan)
                    <p class="info-line"><strong>Plan:</strong> {{ $booking->ratePlan->name }}</p>
                @endif
                <p class="info-line"><strong>Check-in:</strong> {{ $booking->checkin->format('d M Y (D)') }}</p>
                <p class="info-line"><strong>Check-out:</strong> {{ $booking->checkout->format('d M Y (D)') }}</p>
                <p class="info-line"><strong>Nights:</strong> {{ $booking->nights }}</p>
                <p class="info-line">
                    <strong>Guests:</strong> {{ $booking->adults }} Adults, {{ $booking->children }} Children
                </p>
                <p class="info-line"><strong>Rooms:</strong> {{ $booking->rooms_count }}</p>
            </td>
        </tr>
    </table>

    {{-- ITEMS TABLE --}}
    <h4 class="section-title">Booking Summary</h4>
    <table class="items">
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
    <table class="totals">
        <tr class="totals-row">
            <td>Subtotal</td>
            <td>₹{{ number_format($booking->subtotal, 2) }}</td>
        </tr>
        @if ($booking->coupon_discount > 0)
            <tr class="totals-row">
                <td>Discount</td>
                <td style="color:#14733a;">− ₹{{ number_format($booking->coupon_discount, 2) }}</td>
            </tr>
        @endif
        @if ($booking->taxes > 0)
            <tr class="totals-row">
                <td>Taxes</td>
                <td>₹{{ number_format($booking->taxes, 2) }}</td>
            </tr>
        @endif
        <tr class="totals-row grand">
            <td>Total</td>
            <td>₹{{ number_format($booking->total_amount, 2) }}</td>
        </tr>
        <tr class="totals-row paid">
            <td>Amount Paid</td>
            <td>₹{{ number_format($booking->amount_paid, 2) }}</td>
        </tr>
        <tr class="totals-row due">
            <td>Amount Due</td>
            <td>₹{{ number_format($booking->amount_due, 2) }}</td>
        </tr>
    </table>   
    {{-- SPECIAL REQUEST --}}
    @if ($booking->special_request)
        <table class="info-block-row">
            <tr>
                <td colspan="2">
                    <h4 class="section-title">Special Request</h4>
                    <p>{{ $booking->special_request }}</p>
                </td>
            </tr>
        </table>
    @endif
    {{-- PAYMENT HISTORY --}}
    @if (!empty($booking->payment_history) && count((array) $booking->payment_history) > 0)
        <h4 class="section-title" style="margin-top: 24px;">Payment History</h4>
        <table class="items" style="margin-bottom: 20px;">
            <thead>
                <tr>
                    <th style="width: 130px;">Date &amp; Time</th>
                    <th style="width: 90px;">Method</th>
                    <th style="width: 90px;">Type</th>
                    <th class="right" style="width: 110px;">Amount</th>
                    <th>Note / Transaction ID</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($booking->payment_history as $entry)
                    <tr>
                        <td style="font-size: 10px;">{{ $entry['at'] ?? '—' }}</td>
                        <td style="font-size: 10px;">
                            <span
                                style="display:inline-block; padding:2px 8px; border-radius:3px; font-size:9px; font-weight:bold; text-transform:uppercase;
                                    @if (($entry['method'] ?? '') === 'razorpay') background:#e3edff; color:#0b4fc2;
                                    @elseif (($entry['method'] ?? '') === 'cash') background:#d1f0d8; color:#156f2a;
                                    @elseif (($entry['method'] ?? '') === 'bank_transfer') background:#fce4d6; color:#8a4a12;
                                    @elseif (($entry['method'] ?? '') === 'upi') background:#e3edff; color:#0b4fc2;
                                    @else background:#e2e3e5; color:#383d41; @endif">
                                {{ $entry['method'] ?? 'N/A' }}
                            </span>
                        </td>
                        <td style="font-size: 10px;">{{ ucfirst($entry['type'] ?? '—') }}</td>
                        <td class="right"
                            style="font-size: 11px; font-weight: bold; 
    @if (($entry['type'] ?? '') === 'refund') color: #a3222f; @else color: #14733a; @endif">
                            @if (($entry['type'] ?? '') === 'refund')
                                − ₹{{ number_format($entry['amount'] ?? 0, 2) }}
                            @else
                                + ₹{{ number_format($entry['amount'] ?? 0, 2) }}
                            @endif
                        </td>
                        <td style="font-size: 10px; color: #6c757d;">
                            {{ $entry['note'] ?? '' }}
                            @if (!empty($entry['txn_id']))
                                <br><span
                                    style="font-family: 'Courier New', monospace; font-size: 9px;">{{ $entry['txn_id'] }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- TERMS --}}
    <div class="terms-section">
        <h4 class="section-title">Note / Terms &amp; Conditions</h4>
        <ul class="terms-list">
            <li>Check-in time is 12:00 PM and Check-out time is 10:00 AM. Early check-in / late check-out is subject to
                availability.</li>
            <li>Valid government-issued photo ID (Aadhaar, Driving License, Voter ID, Passport) is mandatory at the time
                of check-in. PAN card is not a valid proof.</li>
            <li>Free cancellation up to 48 hours before check-in. Cancellations made within 48 hours will be subject to
                a hotel fee equal to one night's booking amount.</li>
            <li>Any extra services (laundry, food, activities, cab, ferry) availed during the stay are to be paid
                directly at the property.</li>
            <li>Unmarried couples are requested to carry valid ID proof. The property reserves the right of admission.
            </li>
            <li>Smoking and alcohol consumption are not permitted inside the rooms. Designated areas only.</li>
            <li>Pets are not allowed on the premises.</li>
            <li>In case of any damage to property, the guest will be liable to pay the repair/replacement charges.</li>
            <li>The property is not responsible for any loss of personal belongings. Please use the locker facility.
            </li>
            <li>All disputes are subject to the jurisdiction of Port Blair, Andaman &amp; Nicobar Islands only.</li>
        </ul>
    </div>

    {{-- COMPANY --}}
    <div class="company-section">
        <h4 class="section-title">Sea Pearl Homestay Details</h4>
        <table class="company-grid">
            <tr>
                <td>
                    <p><strong>Business Name:</strong> Sea Pearl Homestay</p>
                    <p><strong>Address:</strong><br>
                        Phonix Bay Road, Marine Hill,<br>
                        Sri Vijaya Puram,<br>
                        Andaman and Nicobar Islands 744101
                    </p>
                    <p><strong>Phone:</strong> +91-9933272874</p>
                    <p><strong>Email:</strong> seapearlhomestay059@gmail.com</p>
                </td>
                <td>
                    <p><strong>GSTIN:</strong> — (Not Registered)</p>
                    <p><strong>Service Category:</strong> Reservation services for accommodation</p>
                    <p><strong>Check-in:</strong> 12:00 PM</p>
                    <p><strong>Check-out:</strong> 10:00 AM</p>
                </td>
            </tr>
        </table>
    </div>

    {{-- IMPORTANT --}}
    <div class="important-block">
        <p>
            <strong>Important:</strong><br>
            Please do not reply to this email. It is an automated mailbox.
            For any assistance, please contact us at seapearlhomestay059@gmail.com or call +91-9933272874.
            Kindly carry a valid ID proof at the time of check-in.
        </p>
    </div>

    {{-- FOOTER --}}
    <div class="footer-note">
        <p class="thanks">Thank you for choosing Sea Pearl Homestay!</p>
        <p>We look forward to hosting you in the beautiful Andaman Islands.</p>
        <p class="brand">SEA PEARL HOMESTAY — YOUR HOME AWAY FROM HOME</p>
        <p>Phonix Bay Road, Marine Hill, Sri Vijaya Puram, Andaman and Nicobar Islands 744101</p>
        <p class="tiny">This is a computer-generated invoice. No signature required.</p>
    </div>

</body>

</html>
