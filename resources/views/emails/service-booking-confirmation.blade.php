<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Booking Received</title>
</head>

<body style="margin:0; padding:0; font-family: Arial, sans-serif; background:#f7f3ed; color:#333;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ed; padding: 30px 10px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#fff; border-radius:14px; overflow:hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">

                    {{-- HEADER --}}
                    <tr>
                        <td
                            style="background: linear-gradient(135deg, #b98432 0%, #d9a04a 100%); padding: 32px 40px; text-align: center;">
                            <h1 style="margin:0; font-size: 26px; color:#fff; font-weight:700;">SEA PEARL HOMESTAY</h1>
                            <p style="margin:6px 0 0; font-size: 13px; color: rgba(255,255,255,0.9);">Your Home Away
                                From Home in Andaman</p>
                        </td>
                    </tr>

                    {{-- SUCCESS --}}
                    <tr>
                        <td style="padding: 40px 40px 20px; text-align: center;">
                            <div style="font-size: 60px; color: #28a745; line-height: 1;">✓</div>
                            <h2 style="margin: 16px 0 8px; font-size: 22px; color:#1e1e2d;">Booking Received!</h2>
                            <p style="margin:0; font-size: 14px; color:#6c757d; line-height:1.6;">
                                Dear <strong>{{ $data['name'] }}</strong>,<br>
                                Thank you for your booking request. Our team will contact you shortly to confirm.
                            </p>
                        </td>
                    </tr>

                    {{-- DETAILS --}}
                    <tr>
                        <td style="padding: 20px 40px;">
                            <h3
                                style="margin: 0 0 14px; font-size: 15px; color:#b98432; text-transform: uppercase; letter-spacing: 0.5px;">
                                Booking Details
                            </h3>
                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="background:#fafbfc; border-radius: 10px;">
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 13px; color:#6c757d;">Service</td>
                                    <td
                                        style="padding: 12px 16px; font-size: 13px; color:#1e1e2d; text-align: right; font-weight: 600;">
                                        {{ $data['service_type'] }} — {{ $data['service_name'] }}
                                    </td>
                                </tr>
                                @if (!empty($data['trip_type']))
                                    <tr>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#6c757d; border-top: 1px solid #f1f3f5;">
                                            Trip Type
                                        </td>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#1e1e2d; text-align: right; font-weight: 600; border-top: 1px solid #f1f3f5;">
                                            {{ $data['trip_type'] }}
                                        </td>
                                    </tr>
                                @endif
                                @if (!empty($data['date']) && $data['date'] !== '—')
                                    <tr>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#6c757d; border-top: 1px solid #f1f3f5;">
                                            Date</td>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#1e1e2d; text-align: right; font-weight: 600; border-top: 1px solid #f1f3f5;">
                                            {{ $data['date'] }}
                                        </td>
                                    </tr>
                                @endif
                                @if (!empty($data['time']))
                                    <tr>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#6c757d; border-top: 1px solid #f1f3f5;">
                                            Time</td>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#1e1e2d; text-align: right; font-weight: 600; border-top: 1px solid #f1f3f5;">
                                            {{ $data['time'] }}
                                        </td>
                                    </tr>
                                @endif
                                @if (!empty($data['pickup']))
                                    <tr>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#6c757d; border-top: 1px solid #f1f3f5;">
                                            Location / Route</td>
                                        <td
                                            style="padding: 12px 16px; font-size: 13px; color:#1e1e2d; text-align: right; font-weight: 600; border-top: 1px solid #f1f3f5;">
                                            {{ $data['pickup'] }}
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    {{-- TRIP ITINERARY (Round Trip only) --}}
                    @if (!empty($data['trip_type']) && $data['trip_type'] === 'Round Trip' && !empty($data['legs']))
                        <tr>
                            <td style="padding: 0 40px 20px;">
                                <h3
                                    style="margin: 0 0 14px; font-size: 15px; color:#b98432; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Trip Itinerary
                                </h3>
                                <table width="100%" cellpadding="0" cellspacing="0"
                                    style="background:#fafbfc; border-radius: 10px;">
                                    @foreach ($data['legs'] as $i => $leg)
                                        <tr>
                                            <td style="padding: 14px 16px; font-size: 12px; color:#b98432; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; {{ $i > 0 ? 'border-top: 1px solid #f1f3f5;' : '' }}">
                                                Leg {{ $i + 1 }}
                                                @if ($i === 0)
                                                    — Departure
                                                @elseif ($i === count($data['legs']) - 1)
                                                    — Return
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0 16px 14px; font-size: 13px; color:#1e1e2d; {{ $i > 0 ? 'border-top: 1px solid #f1f3f5;' : '' }}">
                                                <strong>{{ $leg['from'] ?? '—' }}</strong> → <strong>{{ $leg['to'] ?? '—' }}</strong>
                                                @if (!empty($leg['date']))
                                                    <br><small style="color:#8a8a8a; font-weight:400;">{{ $leg['date'] }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                    @endif

                    {{-- SPECIAL REQUEST --}}
                    @if (!empty($data['message']))
                        <tr>
                            <td style="padding: 0 40px 20px;">
                                <table width="100%" cellpadding="0" cellspacing="0"
                                    style="background:#fafbfc; border-radius: 10px;">
                                    <tr>
                                        <td style="padding: 14px 16px; font-size: 13px; color:#6c757d;">
                                            <strong style="color:#1e1e2d;">Special Request:</strong><br>
                                            <span style="white-space: pre-wrap; display:block; margin-top:6px; color:#333; line-height:1.7;">{{ $data['message'] }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif

                    {{-- CTA --}}
                    <tr>
                        <td style="padding: 20px 40px 40px; text-align: center;">
                            <p style="margin: 0 0 16px; font-size: 13px; color:#6c757d;">
                                Need to update anything? Contact us:
                            </p>
                            <p style="margin: 6px 0 0; font-size: 13px; color:#1e1e2d;">
                                📞 +91-9933272874<br>
                                ✉️ seapearlhomestay059@gmail.com
                            </p>
                        </td>
                    </tr>

                    {{-- FOOTER --}}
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