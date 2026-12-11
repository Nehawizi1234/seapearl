@extends('backend.includes.layout')

@section('css')
    <style>
        .detail-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #eaeaea;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid #f1f3f5;
        }

        .detail-header h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #1e1e2d;
        }

        .detail-ref {
            font-size: 13px;
            color: #8a8a8a;
            margin-top: 4px;
        }

        .detail-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px dashed #f1f3f5;
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-row .label {
            color: #6c757d;
            font-weight: 600;
        }

        .detail-row .value {
            width: 60%;
            color: #1e1e2d;
            font-weight: 500;
            text-align: right;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #b98432;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {
            content: "";
            width: 3px;
            height: 16px;
            background: #b98432;
            border-radius: 2px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1f0d8;
            color: #156f2a;
        }

        .status-checked_in {
            background: #cfe2ff;
            color: #084298;
        }

        .status-checked_out {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #842029;
        }

        .status-refunded {
            background: #e7d4f7;
            color: #5a2d8c;
        }

        .status-completed {
            background: #b98432;
            color: #fff;
        }

        .action-btn {
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            border: 0;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-confirm-big {
            background: #28a745;
            color: #fff;
        }

        .btn-confirm-big:hover {
            background: #1e7e34;
        }

        .btn-cancel-big {
            background: #dc3545;
            color: #fff;
        }

        .btn-cancel-big:hover {
            background: #a71d2a;
        }

        .btn-refund-big {
            background: #6c757d;
            color: #fff;
        }

        .btn-refund-big:hover {
            background: #5a6268;
        }

        .btn-complete-big {
            background: #b98432;
            color: #fff;
        }

        .btn-complete-big:hover {
            background: #9b6820;
        }

        /* Update Payment Form */
        .payment-update-form {
            background: #f0f9ff;
            border: 1px solid #cfe2ff;
            border-radius: 10px;
            padding: 16px;
            margin-top: 14px;
        }

        .payment-update-form label {
            font-size: 12px;
            font-weight: 600;
            color: #084298;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: block;
            margin-bottom: 6px;
        }

        .payment-update-form input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cfe2ff;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #084298;
            background: #fff;
            margin-bottom: 8px;
        }

        .payment-update-form input:focus {
            border-color: #17a2b8;
            outline: none;
            box-shadow: 0 0 0 3px rgba(23, 162, 184, .1);
        }

        .payment-update-form .btn-update {
            width: 100%;
            background: #17a2b8;
            color: #fff;
            padding: 10px;
            border-radius: 8px;
            border: 0;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }

        .payment-update-form .btn-update:hover {
            background: #138496;
            transform: translateY(-1px);
        }

        .payment-update-form .hint {
            font-size: 11.5px;
            color: #6c757d;
            margin-top: 6px;
            line-height: 1.5;
        }

        .method-select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cfe2ff;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #084298;
            background: #fff;
            margin-bottom: 8px;
        }

        .method-select:focus {
            border-color: #17a2b8;
            outline: none;
            box-shadow: 0 0 0 3px rgba(23, 162, 184, .1);
        }

        /* ============================================
                           PAYMENT HISTORY TABLE
                           ============================================ */
        .payment-history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 12.5px;
        }

        .payment-history-table thead th {
            background: #fafafa;
            color: #495057;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 10px 12px;
            border-bottom: 1px solid #eaeaea;
            text-align: left;
        }

        .payment-history-table tbody td {
            padding: 12px;
            border-bottom: 1px solid #f4f4f4;
            color: #1e1e2d;
            vertical-align: top;
        }

        .payment-history-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .payment-history-table .badge-method {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .payment-history-table .badge-razorpay {
            background: #e3edff;
            color: #0b4fc2;
        }

        .payment-history-table .badge-cash { background: #d1f0d8; color: #156f2a; }
.payment-history-table .badge-upi { background: #e3edff; color: #0b4fc2; }
.payment-history-table .badge-bank_transfer { background: #fce4d6; color: #8a4a12; }

        .payment-history-table .badge-webhook {
            background: #e3edff;
            color: #0b4fc2;
        }

        .payment-history-table .badge-manual {
            background: #fce4d6;
            color: #8a4a12;
        }

        .payment-history-table .txn-id {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: #495057;
            margin-top: 3px;
            word-break: break-all;
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 3px;
            display: inline-block;
        }

        /* Razorpay box */
        .razorpay-box {
            background: #f0f7ff;
            border: 1px solid #cfe2ff;
            border-radius: 8px;
            padding: 14px;
            margin-top: 12px;
        }

        .razorpay-box .rzp-title {
            font-size: 11px;
            font-weight: 700;
            color: #084298;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .razorpay-box .rzp-id {
            font-size: 11.5px;
            color: #495057;
            word-break: break-all;
            margin: 4px 0;
            font-family: 'Courier New', monospace;
        }

        .razorpay-box .rzp-id strong {
            color: #1e1e2d;
            font-family: Arial, sans-serif;
        }

        /* Generate payment link box */
        .payment-link-box {
            background: #fff8e6;
            border: 1px solid #ffe9a8;
            border-radius: 10px;
            padding: 16px;
            margin-top: 14px;
        }

        .payment-link-box .pl-title {
            font-size: 12px;
            font-weight: 700;
            color: #8a4a12;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .payment-link-box .pl-desc {
            font-size: 12px;
            color: #6c757d;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .btn-generate-link {
            width: 100%;
            background: #ff9800;
            color: #fff;
            padding: 11px;
            border-radius: 8px;
            border: 0;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-generate-link:hover {
            background: #e08800;
            transform: translateY(-1px);
        }

        .btn-generate-link:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .last-link-box {
            font-size: 11px;
            margin-bottom: 10px;
            padding: 10px;
            background: #fff;
            border-radius: 6px;
            word-break: break-all;
            border: 1px dashed #ffe9a8;
        }

        .last-link-box a {
            color: #0b4fc2;
            text-decoration: none;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-xl-12">
                <a href="{{ route('backend.bookings.index') }}" class="btn btn-warning">
                    <i class="fas fa-arrow-left"></i> Back to Bookings
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- LEFT: Booking Info -->
            <div class="col-lg-8">
                <div class="detail-card">
                    <div class="detail-header">
                        <div>
                            <h4>{{ $booking->booking_ref }}</h4>
                            <div class="detail-ref">
                                Created: {{ $booking->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ str_replace('_', ' ', $booking->status) }}
                        </span>
                    </div>

                    {{-- Guest Info --}}
                    <div class="section-title">Guest Information</div>
                    <div class="detail-row">
                        <div class="label">Name</div>
                        <div class="value">{{ $booking->guest_name }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Email</div>
                        <div class="value">{{ $booking->guest_email }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Phone</div>
                        <div class="value">{{ $booking->guest_phone }}</div>
                    </div>
                    @if ($booking->guest_address)
                        <div class="detail-row">
                            <div class="label">Address</div>
                            <div class="value">{{ $booking->guest_address }}</div>
                        </div>
                    @endif
                    @if ($booking->guest_city)
                        <div class="detail-row">
                            <div class="label">City / State</div>
                            <div class="value">{{ $booking->guest_city }}, {{ $booking->guest_state }} -
                                {{ $booking->guest_pincode }}</div>
                        </div>
                    @endif

                    <div class="section-title mt-4">Stay Details</div>
                    <div class="detail-row">
                        <div class="label">Room Type</div>
                        <div class="value">{{ $booking->room->name ?? '—' }}</div>
                    </div>
                    @if ($booking->ratePlan)
                        <div class="detail-row">
                            <div class="label">Rate Plan</div>
                            <div class="value">{{ $booking->ratePlan->name }}</div>
                        </div>
                    @endif
                    <div class="detail-row">
                        <div class="label">Check-in</div>
                        <div class="value">{{ $booking->checkin->format('d M Y (D)') }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Check-out</div>
                        <div class="value">{{ $booking->checkout->format('d M Y (D)') }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Nights</div>
                        <div class="value">{{ $booking->nights }} Night(s)</div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Guests</div>
                        <div class="value">
                            {{ $booking->adults }} Adults
                            @if ($booking->children > 0)
                                , {{ $booking->children }} Children
                            @endif
                            • {{ $booking->rooms_count }} Room(s)
                        </div>
                    </div>

                    @if ($booking->special_request)
                        <div class="section-title mt-4">Special Request</div>
                        <div
                            style="padding: 12px; background: #fdf9f3; border-radius: 8px; font-size: 14px; color: #343a40;">
                            {{ $booking->special_request }}
                        </div>
                    @endif
                </div>

                {{-- ============================================
                     PAYMENT HISTORY (LEFT COLUMN, BELOW BOOKING INFO)
                     ============================================ --}}
                @php
                    $paymentHistory = is_array($booking->payment_history) ? $booking->payment_history : [];
                @endphp
                @if (count($paymentHistory) > 0)
                    <div class="detail-card">
                        <div class="section-title" style="margin-bottom: 12px;">
                            <i class="fas fa-history" style="color: #b98432;"></i>
                            Payment History ({{ count($paymentHistory) }} entries)
                        </div>
                        <table class="payment-history-table">
                            <thead>
                                <tr>
                                    <th style="width:130px;">Date &amp; Time</th>
                                    <th style="width:100px;">Method</th>
                                    <th style="width:90px;">Type</th>
                                    <th style="width:110px; text-align:right;">Amount</th>
                                    <th>Note / Transaction ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($paymentHistory as $entry)
                                    <tr>
                                        <td style="font-size:11.5px; color:#6c757d;">
                                            {{ $entry['at'] ?? '—' }}
                                        </td>
                                        <td>
                                            <span class="badge-method badge-{{ $entry['method'] ?? 'adjustment' }}">
                                                {{ $entry['method'] ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td style="font-size:11.5px;">{{ ucfirst($entry['type'] ?? '—') }}</td>
                                        <td style="text-align:right; font-weight:700; color:#28a745; font-size:13px;">
                                            + ₹{{ number_format($entry['amount'] ?? 0, 2) }}
                                        </td>
                                        <td style="font-size:11.5px; color:#495057;">
                                            {{ $entry['note'] ?? '' }}
                                            @if (!empty($entry['txn_id']))
                                                <div class="txn-id">{{ $entry['txn_id'] }}</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- RIGHT: Payment + Actions -->
            <div class="col-lg-4">
                <div class="detail-card">
                    <div class="section-title">Payment Summary</div>
                    <div class="detail-row">
                        <div class="label">Room Charges</div>
                        <div class="value">₹{{ number_format($booking->room_charges, 2) }}</div>
                    </div>
                    @if ($booking->extra_adult_charges > 0)
                        <div class="detail-row">
                            <div class="label">Extra Adult</div>
                            <div class="value">₹{{ number_format($booking->extra_adult_charges, 2) }}</div>
                        </div>
                    @endif
                    @if ($booking->coupon_discount > 0)
                        <div class="detail-row">
                            <div class="label">Coupon ({{ $booking->coupon_code }})</div>
                            <div class="value" style="color: #28a745;">
                                - ₹{{ number_format($booking->coupon_discount, 2) }}
                            </div>
                        </div>
                    @endif
                    <div class="detail-row">
                        <div class="label">Taxes</div>
                        <div class="value">₹{{ number_format($booking->taxes, 2) }}</div>
                    </div>
                    <div class="detail-row"
                        style="background: #fdf9f3; padding: 12px; border-radius: 6px; margin-top: 8px;">
                        <div class="label" style="font-weight: 700; color: #b98432;">TOTAL</div>
                        <div class="value" style="font-weight: 700; color: #b98432; font-size: 16px;">
                            ₹{{ number_format($booking->total_amount, 2) }}
                        </div>
                    </div>

                    <div class="detail-row mt-3">
                        <div class="label">Amount Paid</div>
                        <div class="value" style="color: #28a745; font-weight: 700;">
                            ₹{{ number_format($booking->amount_paid, 2) }}
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Amount Due</div>
                        <div class="value" style="color: #dc3545; font-weight: 700;">
                            ₹{{ number_format($booking->amount_due, 2) }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="label">Payment Method</div>
                        <div class="value">{{ strtoupper($booking->payment_method) }}</div>
                    </div>

                    @if ($booking->payment_type)
                        <div class="detail-row">
                            <div class="label">Payment Type</div>
                            <div class="value">{{ strtoupper($booking->payment_type) }}</div>
                        </div>
                    @endif

                    @if ($booking->utr_number)
                        <div class="detail-row">
                            <div class="label">UTR / Transaction ID</div>
                            <div class="value" style="font-size: 12px; word-break: break-all;">
                                {{ $booking->utr_number }}
                            </div>
                        </div>
                    @endif

                    {{-- Razorpay Details --}}
                    @if ($booking->razorpay_payment_id || $booking->razorpay_order_id)
                        <div class="razorpay-box">
                            <div class="rzp-title">
                                <i class="fas fa-bolt"></i> Razorpay Transaction
                            </div>
                            @if ($booking->razorpay_order_id)
                                <div class="rzp-id"><strong>Order ID:</strong> {{ $booking->razorpay_order_id }}</div>
                            @endif
                            @if ($booking->razorpay_payment_id)
                                <div class="rzp-id"><strong>Payment ID:</strong> {{ $booking->razorpay_payment_id }}</div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="detail-card">
                    <div class="section-title">Actions</div>

                    {{-- GENERATE PAYMENT LINK --}}
                    @if ($booking->amount_due > 0 && in_array($booking->status, ['pending', 'confirmed']))
                        <div class="payment-link-box">
                            <div class="pl-title">
                                <i class="fas fa-link"></i> Generate Payment Link
                            </div>
                            <div class="pl-desc">
                                Send a secure Razorpay payment link to the guest for the remaining amount of
                                <strong style="color:#b98432;">₹{{ number_format($booking->amount_due, 0) }}</strong>.
                            </div>

                            @if ($booking->payment_link_url)
                                <div class="last-link-box">
                                    <strong>Last link sent:</strong><br>
                                    <a href="{{ $booking->payment_link_url }}"
                                        target="_blank">{{ $booking->payment_link_url }}</a>
                                </div>
                            @endif

                            <form action="{{ route('backend.bookings.generate-payment-link', $booking) }}"
                                method="POST">
                                @csrf
                                <button type="submit" class="btn-generate-link"
                                    onclick="return confirm('Generate payment link for ₹{{ number_format($booking->amount_due, 0) }} and send to guest?')">
                                    <i class="fas fa-paper-plane"></i>
                                    {{ $booking->payment_link_url ? 'Regenerate & Resend Link' : 'Generate & Send Link' }}
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- STATUS ACTIONS --}}
                    @if ($booking->status === 'pending')
                        <form action="{{ route('backend.bookings.confirm', $booking) }}" method="POST"
                            class="mb-2 mt-3">
                            @csrf
                            <button class="action-btn btn-confirm-big w-100"
                                onclick="return confirm('Confirm this booking? Room will be blocked for these dates.')">
                                <i class="fas fa-check-circle me-2"></i> Confirm Booking
                            </button>
                        </form>

                        <form action="{{ route('backend.bookings.mark-completed', $booking) }}" method="POST"
                            class="mb-2">
                            @csrf
                            <button class="action-btn btn-complete-big w-100"
                                onclick="return confirm('Mark as COMPLETED? This means full payment has been received.')">
                                <i class="fas fa-check-double me-2"></i> Mark as Completed
                            </button>
                        </form>

                        <form action="{{ route('backend.bookings.cancel', $booking) }}" method="POST">
                            @csrf
                            <button class="action-btn btn-cancel-big w-100"
                                onclick="return confirm('Cancel this booking? This will free up the room.')">
                                <i class="fas fa-times-circle me-2"></i> Cancel Booking
                            </button>
                        </form>
                    @elseif ($booking->status === 'confirmed')
                        <form action="{{ route('backend.bookings.mark-completed', $booking) }}" method="POST"
                            class="mb-2 mt-3">
                            @csrf
                            <button class="action-btn btn-complete-big w-100"
                                onclick="return confirm('Mark as COMPLETED? This means full payment has been received.')">
                                <i class="fas fa-check-double me-2"></i> Mark as Completed
                            </button>
                        </form>

                        <form action="{{ route('backend.bookings.cancel', $booking) }}" method="POST">
                            @csrf
                            <button class="action-btn btn-cancel-big w-100"
                                onclick="return confirm('Cancel this confirmed booking?')">
                                <i class="fas fa-times-circle me-2"></i> Cancel Booking
                            </button>
                        </form>

                        <div class="mt-3"
                            style="font-size: 12px; color: #156f2a; padding: 10px; background: #d1f0d8; border-radius: 6px;">
                            <i class="fas fa-check-circle"></i>
                            <strong>Confirmed</strong> on {{ $booking->confirmed_at?->format('d M Y, h:i A') }}
                        </div>
                    @elseif ($booking->status === 'checked_in')
                        <form action="{{ route('backend.bookings.mark-completed', $booking) }}" method="POST"
                            class="mb-2 mt-3">
                            @csrf
                            <button class="action-btn btn-complete-big w-100"
                                onclick="return confirm('Mark as COMPLETED? Full payment received?')">
                                <i class="fas fa-check-double me-2"></i> Mark as Completed
                            </button>
                        </form>

                        <div
                            style="font-size: 13px; color: #084298; padding: 10px; background: #cfe2ff; border-radius: 6px;">
                            <i class="fas fa-sign-in-alt"></i>
                            Guest checked in on {{ $booking->checked_in_at?->format('d M Y, h:i A') }}
                        </div>
                    @elseif ($booking->status === 'completed')
                        <div
                            style="font-size: 13px; color: #fff; padding: 14px; background: #b98432; border-radius: 8px; margin-top: 12px;">
                            <i class="fas fa-check-double"></i>
                            <strong>Completed</strong>
                            <div style="font-size: 12px; margin-top: 4px; opacity: 0.9;">
                                Full payment received: ₹{{ number_format($booking->amount_paid, 0) }}
                            </div>
                            @if ($booking->completed_at)
                                <div style="font-size: 11px; margin-top: 4px; opacity: 0.8;">
                                    {{ $booking->completed_at->format('d M Y, h:i A') }}
                                </div>
                            @endif
                        </div>
                    @elseif ($booking->status === 'checked_out')
                        <div
                            style="font-size: 13px; color: #383d41; padding: 10px; background: #e2e3e5; border-radius: 6px; margin-top: 12px;">
                            <i class="fas fa-sign-out-alt"></i>
                            Guest checked out on {{ $booking->checked_out_at?->format('d M Y, h:i A') }}
                        </div>
                    @elseif ($booking->status === 'cancelled')
                        <div
                            style="font-size: 13px; color: #842029; padding: 10px; background: #f8d7da; border-radius: 6px; margin-top: 12px; margin-bottom: 12px;">
                            <i class="fas fa-ban"></i>
                            Cancelled on {{ $booking->cancelled_at?->format('d M Y, h:i A') }}
                        </div>

                        {{-- ✅ REFUND FORM --}}
                        @if ($booking->amount_paid > 0)
                            <div class="payment-update-form"
                                style="background: #f5e6ff; border-color: #e0c8f0; margin-top: 12px;">
                                <form action="{{ route('backend.bookings.refund', $booking) }}" method="POST">
                                    @csrf

                                    <label for="refund_amount" style="color: #5d2f91;">
                                        <i class="fas fa-undo"></i> Refund Amount (₹)
                                    </label>
                                    <input type="number" id="refund_amount" name="refund_amount"
                                        value="{{ $booking->amount_paid }}" min="0"
                                        max="{{ $booking->amount_paid }}" step="1" required
                                        style="border-color: #e0c8f0;">

                                    <label for="refund_note" style="color: #5d2f91;">
                                        <i class="fas fa-comment"></i> Refund Note (optional)
                                    </label>
                                    <input type="text" id="refund_note" name="refund_note"
                                        placeholder="e.g. Refunded via UPI / Razorpay" style="border-color: #e0c8f0;">

                                    <div class="hint" style="color: #5d2f91;">
                                        ⚠️ <strong>Important:</strong> Mark as refunded ONLY after you have actually
                                        refunded the amount
                                        (via Razorpay dashboard, UPI, bank transfer, or cash).
                                    </div>

                                    <button type="submit" class="action-btn w-100"
                                        style="background: #5d2f91; color: #fff; margin-top: 10px;"
                                        onclick="return confirm('Have you actually refunded ₹' + document.getElementById('refund_amount').value + ' to the guest? This only records the refund in our system.')">
                                        <i class="fas fa-undo me-2"></i> Mark as Refunded
                                    </button>
                                </form>
                            </div>
                        @else
                            <div
                                style="font-size: 12px; color: #8a8a8a; padding: 10px; background: #fdf9f3; border-radius: 6px; margin-top: 8px;">
                                <i class="fas fa-info-circle" style="color: #b98432;"></i>
                                No payment was received — nothing to refund.
                            </div>
                        @endif
                    @elseif ($booking->status === 'refunded')
                        <div
                            style="font-size: 13px; color: #5a2d8c; padding: 10px; background: #e7d4f7; border-radius: 6px; margin-top: 12px;">
                            <i class="fas fa-undo"></i>
                            Refunded ₹{{ number_format($booking->refund_amount, 2) }}
                            on {{ $booking->refunded_at?->format('d M Y, h:i A') }}
                        </div>
                    @endif

                   @if (in_array($booking->status, ['pending', 'confirmed']))
    <div class="payment-update-form">
        <form action="{{ route('backend.bookings.update-payment', $booking) }}" method="POST" id="addPaymentForm">
            @csrf

            <label for="method">
                <i class="fas fa-wallet"></i> Payment Method
            </label>
            <select id="method" name="method" class="method-select" required>
                <option value="cash" selected>Cash at Hotel</option>
                <option value="upi">UPI</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>

            <label for="add_amount">
                <i class="fas fa-plus-circle"></i> Add Payment Amount
            </label>
            <input type="number" id="add_amount" name="add_amount" min="1" step="1"
                required placeholder="e.g. 150 (amount you received now)">

            <label for="note">
                <i class="fas fa-comment"></i> Note (optional)
            </label>
            <input type="text" id="note" name="note"
                placeholder="e.g. Cash given at check-in">

            <div class="hint">
                Current Paid: <strong style="color:#28a745;">₹{{ number_format($booking->amount_paid, 0) }}</strong> —
                Current Due: <strong style="color:#dc3545;">₹{{ number_format($booking->amount_due, 0) }}</strong>
                <br>
                After adding this payment, the new paid and due amounts will be updated accordingly.
            </div>

            <button type="submit" class="btn-update" id="addPaymentBtn">
                <i class="fas fa-plus-circle me-2"></i> Add Payment
            </button>
        </form>
    </div>
@endif
                    {{-- Documents / Invoice --}}
                    <div class="section-title mt-4">Documents</div>

                    @if (in_array($booking->status, ['confirmed', 'checked_in', 'checked_out', 'completed']) || $booking->amount_paid > 0)
                        <a href="{{ route('backend.bookings.invoice', $booking) }}" class="action-btn w-100 mb-2"
                            style="background: #b98432; color: #fff; text-decoration: none; display: block; text-align: center; padding: 12px; border-radius: 8px;">
                            <i class="fas fa-file-pdf me-2"></i> Download Invoice (PDF)
                        </a>
                        <a href="{{ route('backend.bookings.invoice-preview', $booking) }}" target="_blank"
                            class="action-btn w-100"
                            style="background: #f0f0f0; color: #343a40; text-decoration: none; display: block; text-align: center; padding: 12px; border-radius: 8px;">
                            <i class="fas fa-eye me-2"></i> Preview Invoice
                        </a>
                    @else
                        <div
                            style="font-size: 12px; color: #8a8a8a; padding: 10px; background: #fdf9f3; border-radius: 6px;">
                            <i class="fas fa-info-circle" style="color: #b98432;"></i>
                            Invoice available after booking is confirmed.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('addPaymentForm');
            const btn = document.getElementById('addPaymentBtn');

            if (!form || !btn) return;

            let submitting = false;   // ✅ Double-click prevent

            form.addEventListener('submit', function(e) {
                e.preventDefault();   // Stop default submit

                if (submitting) return;   // Already processing

                // Get values
                const method = document.getElementById('method').value;
                const amount = parseFloat(document.getElementById('add_amount').value || '0');
                const note = document.getElementById('note').value || '';
                const currentPaid = {{ (float) $booking->amount_paid }};
                const totalAmount = {{ (float) $booking->total_amount }};
                const newPaid = Math.min(currentPaid + amount, totalAmount);
                const newDue = Math.max(0, totalAmount - newPaid);

                if (!amount || amount < 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid Amount',
                        text: 'Please enter a valid amount (min ₹1).',
                        confirmButtonColor: '#b98432',
                    });
                    return;
                }

                // ✅ SweetAlert confirmation
                Swal.fire({
                    icon: 'question',
                    title: 'Confirm Payment',
                    html: `
                        <div style="text-align:left; font-size:14px; line-height:1.7;">
                            <p style="margin:0 0 8px;"><strong>Method:</strong> <span style="text-transform:uppercase; color:#0b4fc2;">${method.replace('_', ' ')}</span></p>
                            <p style="margin:0 0 8px;"><strong>Adding:</strong> <span style="color:#28a745; font-weight:700;">₹${amount.toLocaleString('en-IN')}</span></p>
                            ${note ? `<p style="margin:0 0 8px;"><strong>Note:</strong> ${note}</p>` : ''}
                            <hr style="margin:10px 0; border:0; border-top:1px dashed #ddd;">
                            <p style="margin:0 0 4px;"><strong>Current Paid:</strong> ₹${currentPaid.toLocaleString('en-IN')} → <span style="color:#28a745;">₹${newPaid.toLocaleString('en-IN')}</span></p>
                            <p style="margin:0;"><strong>Current Due:</strong> ₹${(totalAmount - currentPaid).toLocaleString('en-IN')} → <span style="color:#dc3545;">₹${newDue.toLocaleString('en-IN')}</span></p>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Add Payment',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        // ✅ Lock to prevent double submit
                        submitting = true;
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Adding...';

                        // Now submit form natively
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
