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
        .sp-legal-updated {
            display: inline-block;
            background: #fdf9f3;
            color: #8a6d3b;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 24px;
        }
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
        <h1>Privacy Policy</h1>
        <p>Your privacy matters to us. This policy explains how we collect, use, and protect your information.</p>
    </section>

    <section class="sp-legal-content">
    
        <h2>1. Introduction</h2>
        <p>Sea Pearl Homestay ("we", "us", "our") is committed to protecting the privacy of our guests. This Privacy Policy explains what personal information we collect when you enquire about, book, or stay with us, how we use and protect it, and the choices and rights available to you. By making a booking or providing your information to us, you consent to the practices described in this policy.</p>

        <h2>2. Information We Collect</h2>
        <p>Depending on how you interact with us (enquiry, booking, check-in, or on-property services), we may collect:</p>
        <ul>
            <li><strong>Identity details:</strong> full name, date of birth, and government-issued photo ID (Aadhaar, Passport, Driving Licence, Voter ID, etc.), as required by local guest-registration regulations.</li>
            <li><strong>Contact details:</strong> phone number, email address, and postal address.</li>
            <li><strong>Booking details:</strong> check-in/check-out dates, number of guests, room preferences, and special requests.</li>
            <li><strong>Payment information:</strong> billing details and transaction records (card numbers are processed securely by our payment partners and are not stored by us).</li>
            <li><strong>Communication records:</strong> messages, calls, or emails exchanged with us regarding your enquiry or stay.</li>
            <li><strong>Stay-related information:</strong> vehicle details (if using parking), dietary preferences, and feedback or reviews you share with us.</li>
            <li><strong>Technical information:</strong> if you enquire or book via our website, we may collect basic device and usage data (IP address, browser type) through standard analytics tools.</li>
        </ul>

        <h2>3. How We Use Your Information</h2>
        <p>We use the information we collect to:</p>
        <ul>
            <li>Process and confirm your booking, and manage check-in/check-out.</li>
            <li>Comply with statutory guest-registration and local tourism-authority requirements.</li>
            <li>Communicate with you about your reservation, respond to enquiries, and provide requested services (transfers, meals, local recommendations, etc.).</li>
            <li>Process payments, refunds, and security deposits.</li>
            <li>Improve our property, services, and guest experience, including through feedback you provide.</li>
            <li>Send you booking confirmations, receipts, and — only with your consent — occasional offers or updates about Sea Pearl Homestay.</li>
            <li>Maintain the safety and security of our guests, staff, and property.</li>
            <li>Meet legal, tax, and regulatory obligations.</li>
        </ul>

        <h2>4. How We Share Your Information</h2>
        <p>We do not sell your personal information. We may share it only in the following circumstances:</p>
        <ul>
            <li>With trusted service providers who assist us (e.g., payment processors, booking platforms, transport/transfer partners) strictly for the purpose of fulfilling your stay.</li>
            <li>With local authorities or tourism/police departments where required for statutory guest-registration or in response to a lawful request.</li>
            <li>With professional advisors (e.g., accountants, legal counsel) where necessary for our legitimate business operations.</li>
            <li>In connection with a business transfer (e.g., sale or restructuring of the homestay), subject to confidentiality safeguards.</li>
            <li>Where you have given us explicit consent to share your information for a specific purpose.</li>
        </ul>

        <h2>5. Data Storage &amp; Security</h2>
        <ul>
            <li>Your information is stored securely, whether in physical registration records or digital booking systems, with access limited to authorised staff who need it to serve you.</li>
            <li>We use reasonable technical and organisational measures (secure systems, restricted access, staff confidentiality practices) to protect your data against unauthorised access, loss, or misuse.</li>
            <li>While we take guest privacy seriously, no method of storage or transmission is 100% secure, and we encourage guests to share sensitive information with us only through official channels (phone, email, or in person).</li>
        </ul>

        <h2>6. Data Retention</h2>
        <p>We retain personal information only for as long as necessary to fulfil the purposes outlined in this policy, including statutory record-keeping requirements (such as guest-registration logs, which local regulations may require us to retain for a defined period), accounting and tax obligations, and resolving any disputes. Once no longer required, information is securely deleted or anonymised.</p>

        <h2>7. Your Rights &amp; Choices</h2>
        <p>You have the right to:</p>
        <ul>
            <li>Request access to the personal information we hold about you.</li>
            <li>Ask us to correct any inaccurate or incomplete information.</li>
            <li>Request deletion of your information, subject to our legal and statutory record-keeping obligations.</li>
            <li>Withdraw consent for marketing communications at any time by contacting us or using the unsubscribe option in our emails.</li>
            <li>Ask questions or raise concerns about how your data is handled.</li>
        </ul>
        <p>To exercise any of these rights, simply reach out to us using the contact details below — we aim to respond within a reasonable timeframe.</p>

        <h2>8. Cookies &amp; Website Analytics</h2>
        <p>If you visit our website or booking page, we may use basic cookies or analytics tools to understand how visitors use the site and to improve your browsing experience. You can control or disable cookies through your browser settings; this may affect some website functionality.</p>

        <h2>9. Children's Privacy</h2>
        <p>We do not knowingly collect personal information directly from children. Identity and stay information for minors travelling with a guardian is collected as part of the booking guest list, provided and managed by the accompanying adult.</p>

        <h2>10. Third-Party Links</h2>
        <p>Our communications or website may occasionally include links to third-party sites (e.g., maps, payment gateways, review platforms). We are not responsible for the privacy practices of these third parties and encourage you to review their policies separately.</p>

        <h2>11. Changes to This Policy</h2>
        <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. The updated version will be posted with a revised "Last updated" date, and continued booking or use of our services after changes take effect constitutes acceptance of the revised policy.</p>

        <h2>12. Contact Us</h2>
        <p>If you have any questions, requests, or concerns about this Privacy Policy or how your information is handled, please contact us directly — we're happy to help and want you to feel completely comfortable staying with us.</p>
    </section>

    <div class="sp-legal-footer">
        <strong>Sea Pearl Homestay</strong> — your trust and comfort are our priority.
    </div>
@endsection