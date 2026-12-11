@extends('frontend.includes.layout')

@section('content')
    <section style="padding: 80px 0; background: #fdf9f3;">
        <div class="container">
            <div
                style="max-width: 700px; margin: 0 auto; text-align: center; background: #fff; padding: 50px 40px; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,.08);">
                <div style="font-size: 70px; color: #28a745; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                @if ($booking->status === 'completed')
                    <h2 style="font-family: Georgia, serif; color: #1e1e2d; margin-bottom: 15px;">
                     Booking Completed!
                    </h2>
                    <p style="color: #28a745; font-weight: 600; margin-bottom: 15px;">
                        Your booking is complete. We'll see you soon!
                    </p>
                @elseif ($booking->status === 'confirmed')
                    <h2 style="font-family: Georgia, serif; color: #1e1e2d; margin-bottom: 15px;">
                        Booking Confirmed!
                    </h2>
                    <p style="color: #6c757d; margin-bottom: 15px;">
                        @if ($booking->amount_due > 0)
                            We've received your advance payment. Please pay the remaining amount at check-in.
                        @else
                            Your booking is confirmed. We'll see you soon!
                        @endif
                    </p>
                @else
                    <h2 style="font-family: Georgia, serif; color: #1e1e2d; margin-bottom: 15px;">
                        Booking Submitted!
                    </h2>
                    <p style="color: #6c757d; margin-bottom: 15px;">
                        We've received your request. Please pay at the hotel during check-in.
                    </p>
                @endif

                {{-- Booking Summary --}}
                <div
                    style="background: #fdf9f3; padding: 20px; border-radius: 10px; margin-bottom: 25px; text-align: left;">
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Booking Ref:</span>
                        <strong>{{ $booking->booking_ref }}</strong>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Room:</span>
                        <strong>{{ $booking->room->name }}</strong>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Check-in:</span>
                        <strong>{{ $booking->checkin->format('d M Y') }}</strong>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Check-out:</span>
                        <strong>{{ $booking->checkout->format('d M Y') }}</strong>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Guests:</span>
                        <strong>{{ $booking->adults }} Adults, {{ $booking->children }} Children</strong>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Total Amount:</span>
                        <strong style="color: #b98432;">₹{{ number_format($booking->total_amount, 2) }}</strong>
                    </div>
                    <div
                        style="display:flex; justify-content:space-between; padding: 8px 0; border-bottom: 1px dashed #e4e0da;">
                        <span style="color:#69707a;">Amount Paid:</span>
                        <strong style="color: #28a745;">₹{{ number_format($booking->amount_paid, 2) }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding: 8px 0;">
                        <span style="color:#69707a;">Amount Due:</span>
                        <strong
                            style="color: {{ $booking->amount_due > 0 ? '#dc3545' : '#28a745' }};">₹{{ number_format($booking->amount_due, 2) }}</strong>
                    </div>
                </div>

                {{-- Payment History --}}
                @php
                    $paymentHistory = is_array($booking->payment_history) ? $booking->payment_history : [];
                @endphp
                @if (count($paymentHistory) > 0)
                    <div style="text-align: left; margin-bottom: 25px;">
                        <h4
                            style="font-size: 14px; color: #102445; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 14px; font-weight: 700;">
                            Payment History ({{ count($paymentHistory) }}
                            {{ count($paymentHistory) === 1 ? 'entry' : 'entries' }})
                        </h4>
                        <div style="border: 1px solid #f1f3f5; border-radius: 10px; overflow: hidden;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                                <thead>
                                    <tr style="background: #fafafa;">
                                        <th align="left"
                                            style="padding: 10px 12px; font-size: 10px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 1px solid #eaeaea;">
                                            Date &amp; Time
                                        </th>
                                        <th align="left"
                                            style="padding: 10px 12px; font-size: 10px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 1px solid #eaeaea;">
                                            Method
                                        </th>
                                        <th align="right"
                                            style="padding: 10px 12px; font-size: 10px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 1px solid #eaeaea;">
                                            Amount
                                        </th>
                                        <th align="left"
                                            style="padding: 10px 12px; font-size: 10px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 1px solid #eaeaea;">
                                            Note
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($paymentHistory as $entry)
                                        <tr>
                                            <td
                                                style="padding: 11px 12px; font-size: 11.5px; color: #6c757d; border-bottom: 1px solid #f4f4f4;">
                                                {{ $entry['at'] ?? '—' }}
                                            </td>
                                            <td style="padding: 11px 12px; border-bottom: 1px solid #f4f4f4;">
                                                <span
                                                    style="display:inline-block; padding:3px 9px; border-radius:4px; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px;
                                                        @if (($entry['method'] ?? '') === 'razorpay') background:#e3edff; color:#0b4fc2;
                                                        @elseif (($entry['method'] ?? '') === 'cash') background:#d1f0d8; color:#156f2a;
                                                        @elseif (($entry['method'] ?? '') === 'bank_transfer') background:#fce4d6; color:#8a4a12;
                                                        @elseif (($entry['method'] ?? '') === 'cheque') background:#f0e1e1; color:#8a3535;
                                                        @else background:#e2e3e5; color:#383d41; @endif">
                                                    {{ $entry['method'] ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td align="right"
                                                style="padding: 11px 12px; font-size: 13px; font-weight: 700; color: #28a745; border-bottom: 1px solid #f4f4f4;">
                                                + ₹{{ number_format($entry['amount'] ?? 0, 2) }}
                                            </td>
                                            <td
                                                style="padding: 11px 12px; font-size: 11px; color: #495057; border-bottom: 1px solid #f4f4f4;">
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
                        </div>
                    </div>
                @endif

                <a href="{{ route('page.main') }}"
                    style="display: inline-block; padding: 12px 30px; background: #b98432; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    Back to Home
                </a>

                <p style="margin-top: 20px; font-size: 12px; color: #8a8a8a;">
                    Invoice has been sent to your email: <strong>{{ $booking->guest_email }}</strong>
                </p>
            </div>
        </div>
    </section>
@endsection
