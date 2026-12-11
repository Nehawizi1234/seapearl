@extends('frontend.includes.layout')

@section('css')
    <style>
        .sp-legal-hero {
            background: linear-gradient(135deg, #191628, #191628);
            padding: 100px 20px 60px;
            text-align: center;
            color: #fff;
        }
        .sp-legal-hero h1 {
            font-family: Georgia, serif;
            font-size: 48px;
            margin: 0 0 10px;
            font-weight: 500;
            color:#fff;
        }
        .sp-legal-hero p { color: rgba(255,255,255,0.8); font-size: 15px; }
        .sp-legal-content {
            max-width: 900px;
            margin: 0 auto;
            padding: 60px 20px;
            background: #fff;
        }
        .sp-legal-content h2 {
            font-family: Georgia, serif;
            color: #102445;
            font-size: 24px;
            margin: 32px 0 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f1f3f5;
        }
        .sp-legal-content h2:first-child { margin-top: 0; }
        .sp-legal-content p { color: #495057; line-height: 1.9; margin-bottom: 14px; font-size: 14.5px; }
        .sp-legal-content ul { color: #495057; line-height: 1.9; font-size: 14.5px; padding-left: 24px; }
        .sp-legal-content li { margin-bottom: 8px; }
        .sp-legal-content strong { color: #102445; }
        .sp-legal-footer {
            background: #fdf9f3;
            border-top: 1px solid #e9e4da;
            padding: 24px 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        @media only screen and (max-width: 767px) {
        .sp-legal-hero h1{
        font-size: 24px;
            }
        }   
    </style>
@endsection

@section('content')
    <section class="sp-legal-hero">
        <h1>Terms &amp; Conditions</h1>
        <p>Please read these Terms carefully before booking your stay.</p>
    </section>

    <section class="sp-legal-content">
        <h2>1. Introduction</h2>
        <p>These Terms &amp; Conditions ("Terms") govern all bookings and stays made with Sea Pearl Homestay ("we", "us", "our", "the Property"). By submitting a booking request, making a payment, or checking in, the guest ("you", "the Guest") agrees to be bound by these Terms in full. If you do not agree with any part of these Terms, please do not proceed with a booking.</p>

        <h2>2. Booking &amp; Reservation</h2>
        <ul>
            <li>A booking is confirmed only after receipt of the required advance payment or deposit and written confirmation (email/SMS/WhatsApp) from Sea Pearl Homestay.</li>
            <li>The person making the booking must be at least 18 years of age and is responsible for the conduct of all guests in the group.</li>
            <li>Valid government-issued photo identification (Aadhaar, Passport, Driving Licence, Voter ID, etc.) is required for all guests at check-in, in compliance with local guest-registration regulations.</li>
            <li>Room/property allocation is subject to availability at the time of confirmation; specific room requests are noted but not guaranteed unless confirmed in writing.</li>
            <li>We reserve the right to decline or cancel a booking at our discretion, including for incomplete information, suspected fraud, or inability to verify identity.</li>
        </ul>

        <h2>3. Payment Terms</h2>
        <ul>
            <li>A non-refundable advance/booking deposit (as specified at the time of booking) is required to confirm a reservation.</li>
            <li>The balance amount is payable at check-in unless otherwise agreed in writing.</li>
            <li>We accept payment via bank transfer, UPI, and major debit/credit cards; card payments may attract a processing surcharge.</li>
            <li>A refundable security deposit may be collected at check-in to cover incidental damages, excess cleaning, or unpaid charges, and will be refunded within 7 business days of check-out, less any deductions.</li>
            <li>Prices are quoted per room/property per night unless stated otherwise and are subject to applicable taxes (GST/local tourism levies).</li>
        </ul>

        <h2>4. Cancellation &amp; Refund Policy</h2>
        <p>We follow a flexible, guest-friendly cancellation policy:</p>
        <ul>
            <li><strong>Free cancellation up to 7 days before check-in:</strong> full refund of amount paid, minus payment gateway charges (if any).</li>
            <li><strong>Cancellation 3–6 days before check-in:</strong> 50% of the total booking value is refunded.</li>
            <li><strong>Cancellation within 72 hours of check-in, or no-show:</strong> the advance deposit is forfeited; remaining paid amount (if any) is refunded.</li>
            <li>Date changes/rescheduling are permitted free of charge once, subject to availability, if requested at least 72 hours before original check-in.</li>
            <li>In the rare event Sea Pearl Homestay must cancel a confirmed booking (e.g., unforeseen property issues), guests will receive a full refund or, where possible, be offered comparable alternative accommodation.</li>
            <li>Refunds are processed to the original payment method within 7–10 business days.</li>
        </ul>

        <h2>5. Check-In &amp; Check-Out</h2>
        <ul>
            <li><strong>Check-in:</strong> 2:00 PM onwards</li>
            <li><strong>Check-out:</strong> 11:00 AM</li>
        </ul>
        <p>Early check-in and late check-out are subject to availability and may incur an additional charge; please request in advance. Guests arriving outside standard hours must inform us beforehand to arrange access.</p>

        <h2>6. Guest Conduct &amp; House Rules</h2>
        <ul>
            <li>Maximum occupancy per room/property as specified in the booking must be strictly observed; additional guests may be charged extra or refused entry.</li>
            <li>Visitors not registered as guests are not permitted overnight without prior approval.</li>
            <li>Smoking is not permitted indoors; a dedicated outdoor area (if available) may be used.</li>
            <li>Pets are welcome only if pre-approved at the time of booking; additional cleaning charges may apply.</li>
            <li>Quiet hours are observed between 10:00 PM and 7:00 AM out of respect for neighbours and other guests.</li>
            <li>Illegal activities, use of prohibited substances, and any behaviour that endangers the safety of others are strictly prohibited and will result in immediate termination of stay without refund.</li>
            <li>Guests are expected to treat the property, staff, and other guests with courtesy and respect.</li>
        </ul>

        <h2>7. Damages &amp; Liability of Guests</h2>
        <ul>
            <li>Guests are responsible for any loss, breakage, or damage to the property, furnishings, or equipment caused during their stay, beyond normal wear and tear.</li>
            <li>The cost of repair or replacement will be deducted from the security deposit; any shortfall will be charged separately.</li>
            <li>Guests must report any pre-existing damage or issues within 2 hours of check-in to avoid being held liable.</li>
        </ul>

        <h2>8. Property Owner's Liability</h2>
        <ul>
            <li>Sea Pearl Homestay takes reasonable care to maintain a safe and clean environment but is not liable for loss, theft, or damage to guests' personal belongings.</li>
            <li>We are not liable for indirect loss, inconvenience, or expenses arising from circumstances beyond our reasonable control (see Force Majeure below).</li>
            <li>Guests are advised to obtain their own travel insurance for comprehensive coverage.</li>
        </ul>

        <h2>9. Force Majeure</h2>
        <p>Sea Pearl Homestay shall not be held responsible for cancellations, delays, or service interruptions caused by events beyond our reasonable control, including but not limited to natural disasters, extreme weather, government restrictions, pandemics, power or water outages, or civil unrest. In such cases, we will make reasonable efforts to offer rescheduling, credit, or partial refunds where feasible.</p>

        <h2>10. Amenities &amp; Services</h2>
        <p>Amenities (Wi-Fi, meals, housekeeping, airport/ferry transfers, etc.) are provided as described in your booking confirmation and are subject to local availability and conditions (particularly relevant for island/coastal locations). We will notify guests promptly of any temporary unavailability and offer reasonable alternatives where possible.</p>

        <h2>11. Privacy</h2>
        <p>Personal information and identification documents collected at booking and check-in are used solely for reservation management, statutory guest-registration compliance, and improving guest experience. We do not sell or share guest data with third parties except as required by law.</p>

        <h2>12. Amendments to Terms</h2>
        <p>Sea Pearl Homestay reserves the right to update or amend these Terms &amp; Conditions at any time. The version applicable to your stay is the one published at the time your booking was confirmed.</p>

        <h2>13. Governing Law &amp; Dispute Resolution</h2>
        <p>These Terms are governed by the laws of India. Any disputes arising from a booking or stay will first be addressed through good-faith discussion; unresolved matters shall be subject to the jurisdiction of the courts having authority over the location of the Property.</p>

        <h2>14. Contact Us</h2>
        <p>For questions, special requests, or assistance with your booking, please reach out to us directly — we're happy to help make your stay as flexible and comfortable as possible.</p>
    </section>

    <div class="sp-legal-footer">
        <strong>Sea Pearl Homestay</strong> — thank you for choosing us. We look forward to hosting you.
    </div>
@endsection