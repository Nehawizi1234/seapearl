<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Complete Your Payment</title>
</head>

<body style="margin:0; padding:0; font-family: Arial, sans-serif; background:#f7f3ed;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#fff; border-radius:14px; overflow:hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #b98432 0%, #d9a04a 100%); padding: 32px 40px; text-align: center;">
                            <h1 style="margin:0; font-size: 24px; color:#fff; font-weight:700;">SEA PEARL HOMESTAY</h1>
                            <p style="margin:6px 0 0; font-size: 13px; color: rgba(255,255,255,0.9);">Complete Your
                                Payment</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 40px 20px;">
                            <p style="font-size:15px; color:#1e1e2d; line-height:1.7;">
                                Dear <strong>{{ $booking->guest_name }}</strong>,
                            </p>
                            <p style="font-size:14px; color:#495057; line-height:1.7;">
                                Your booking <strong>{{ $booking->booking_ref }}</strong> is confirmed.
                                Please complete the remaining payment to avoid any inconvenience.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 40px 20px;">
                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="background:#fafbfc; border-radius:10px; padding:20px;">
                                <tr>
                                    <td style="padding:8px 16px; font-size:13px; color:#6c757d;">Total Amount</td>
                                    <td
                                        style="padding:8px 16px; font-size:14px; color:#1e1e2d; text-align:right; font-weight:700;">
                                        ₹{{ number_format($booking->total_amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="padding:8px 16px; font-size:13px; color:#6c757d; border-top:1px solid #f1f3f5;">
                                        Already Paid</td>
                                    <td
                                        style="padding:8px 16px; font-size:14px; color:#28a745; text-align:right; font-weight:700; border-top:1px solid #f1f3f5;">
                                        ₹{{ number_format($booking->amount_paid, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="padding:12px 16px; font-size:14px; color:#1e1e2d; border-top:2px solid #b98432; font-weight:700;">
                                        Amount Due</td>
                                    <td
                                        style="padding:12px 16px; font-size:18px; color:#b98432; text-align:right; font-weight:700; border-top:2px solid #b98432;">
                                        ₹{{ number_format($booking->amount_due, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                                        <tr>
                        <td style="padding: 20px 40px 40px; text-align: center;">
                            <a href="{{ $paymentUrl }}"
                                style="display:inline-block; background:#b98432; color:#fff; padding:14px 40px; border-radius:8px; text-decoration:none; font-size:15px; font-weight:700;">
                                Pay Now ₹{{ number_format($booking->amount_due, 0) }}
                            </a>
                            <p style="margin:16px 0 0; font-size:12px; color:#8a8a8a;">
                                Or copy link: <br>
                                <a href="{{ $paymentUrl }}"
                                    style="color:#b98432; word-break:break-all;">{{ $paymentUrl }}</a>
                            </p>

                            {{-- Site URL --}}
                            <div style="margin-top: 24px; padding-top: 20px; border-top: 1px dashed #e1e4e8;">
                                <p style="margin:0 0 6px; font-size: 12px; color: #6c757d;">
                                    Need to view or manage your booking?
                                </p>
                                <a href="{{ config('app.url') }}"
                                    style="color: #b98432; font-size: 13px; font-weight: 700; text-decoration: none;">
                                    Visit {{ config('app.url') }}
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="background: #1e1e2d; padding: 20px 40px; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #8a8a8a;">
                                © {{ date('Y') }} Sea Pearl Homestay. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
