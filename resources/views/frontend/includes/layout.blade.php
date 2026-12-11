<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> Sea Pearl Homestay</title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('assets/images/favicons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('assets/images/favicons/favicon-16x16.png') }}" />
    <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}" />
    <meta name="description" content=" " />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @include('frontend.includes.css')

    <style>
        .main-menu__contact-list li .text p a:hover {
            color: #303434;
        }

        .footer-widget__logo img {
            height: 79px;
        }
    </style>
    @yield('css')

    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1678084753480903');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1678084753480903&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

    <script type="text/javascript">
        (function(c, l, a, r, i, t, y) {
            c[a] = c[a] || function() {
                (c[a].q = c[a].q || []).push(arguments)
            };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "xtxvt2hmy1");
    </script>
    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PK0NPPZKXK"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-PK0NPPZKXK');
</script>
    
</head>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!--Start Preloader-->
    <div id="preloader">
        <div class="preloader">
            <span></span>
            <span></span>
        </div>
    </div>
    <!--End Preloader-->

    <!-- Modal Structure -->
    <div id="payModal" class="pay-modal">
        <div class="pay-modal-content">
            <span class="close">&times;</span>
            <h3>Scan QR Code to Pay</h3>
            <img src="{{ asset('assets/images/qr code1.png') }}" alt="QR Code" class="qr-image">
        </div>
    </div>

    <!-- Start sidebar widget content -->
    <div class="xs-sidebar-group info-group info-sidebar">
        <div class="xs-overlay xs-bg-black"></div>
        <div class="xs-sidebar-widget">
            <div class="sidebar-widget-container">
                <div class="widget-heading">
                    <a href="#" class="close-side-widget">X</a>
                </div>
                <div class="sidebar-textwidget">
                    <div class="sidebar-info-contents">
                        <div class="content-inner">
                            <div class="logo">
                               
                            </div>
                            <div class="content-box">
                                <h4>About Us</h4>
                                <div class="inner-text">
                                    <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has
                                        roots in a piece of classical Latin literature from 45 BC, making it over
                                        2000 years old.
                                    </p>
                                </div>
                            </div>

                            <div class="form-inner">
                                <h4>Get a free quote</h4>
                                <form
                                    action="https://dreamlayout.mnsithub.com/html/hotelux/main-html/assets/inc/sendemail.php"
                                    method="POST" class="contact-form-validated">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email" required="">
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message" placeholder="Message..." required=""></textarea>
                                    </div>
                                    <div class="form-group message-btn">
                                        <button class="thm-btn" data-text="Submit Now" type="submit"
                                            data-loading-text="Please wait...">Submit Now
                                        </button>
                                    </div>
                                    <div class="result"></div>
                                </form>
                            </div>

                            <div class="sidebar-contact-info">
                                <h4>Contact Info</h4>
                                <ul class="list-unstyled">
                                    <li>
                                        <span class="icon-pin"></span> 88 broklyn street, New York
                                    </li>
                                    <li>
                                        <span class="icon-call"></span>
                                        <a href="tel:123456789">+1 555-9990-153</a>
                                    </li>
                                    <li>
                                        <span class="icon-mail"></span>
                                        <a href="mailto:info@example.com">info@example.com</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="thm-social-link1">
                                <ul class="social-box list-unstyled">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End sidebar widget content -->

    <div class="page-wrapper">

        <!----header----->
        @include('frontend.includes.header')
        <!----header end----->
        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div>
        </div>

        @yield('content')

        <!---==============footer start =================-->
        @include('frontend.includes.footer')
        <!---==============footer end =================-->

    </div><!-- /.page-wrapper -->

    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>
            <div class="logo-box">
                <a href="{{ route('page.main') }}"><img src="{{ asset('assets/images/resources/logosea.png') }}"
                        width="140" alt="" /></a>
            </div>
            <div class="mobile-nav__container"></div>
            <div class="main-menu__btn-box mt-4">
                <a href="" class="thm-btn" id="payBtn">Pay Now</a>
            </div>
            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:seapearlhomestay059@gmail.com">
                        seapearlhomestay059@gmail.com</a>
                </li>
                <li>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+91-9933272874">+91-9933272874</a>
                </li>
            </ul>
            <div class="mobile-nav__top"></div>
        </div>
    </div>

    <!-- Search Popup -->
    <div class="search-popup">
        <div class="color-layer"></div>
        <button class="close-search"><span class="far fa-times fa-fw"></span></button>
        <form method="post" action="https://dreamlayout.mnsithub.com/html/hotelux/main-html/blog.html">
            <div class="form-group">
                <input type="search" name="search-field" value="" placeholder="Search Here" required="">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- End Search Popup -->

    <!-- =============================================
         CAB BOOKING MODAL
    ============================================= -->
    <div class="modal fade" id="cabBookingModal" tabindex="-1" aria-labelledby="cabBookingModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content sea-pearl-modal">

                <button type="button" class="sea-pearl-close" data-bs-dismiss="modal" aria-label="Close">
                    &times;
                </button>

                <div class="sea-pearl-header text-center">
                    <h2 id="cabBookingModalLabel"><i class="fas fa-taxi" style="color: var(--sp-gold);"></i> BOOK
                        YOUR CAB</h2>
                    <p>Fill in your details below and we'll arrange your ride.</p>
                    <div class="sea-pearl-divider">
                        <span>◆</span>
                    </div>
                </div>

                <form id="cabBookingForm">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="cab_name">
                                <i class="fas fa-user sp-icon"></i>
                                Full Name
                            </label>
                            <input type="text" id="cab_name" name="name" class="form-control"
                                placeholder="Enter your full name" required>
                        </div>

                        <div class="col-md-6">
                            <label for="cab_phone">
                                <i class="fas fa-phone sp-icon"></i>
                                Phone Number
                            </label>
                            <input type="tel" id="cab_phone" name="phone" class="form-control"
                                placeholder="Enter your phone number" required>
                        </div>

                        <div class="col-md-6">
                            <label for="cab_email">
                                <i class="fas fa-envelope sp-icon"></i>
                                Email Address
                            </label>
                            <input type="email" id="cab_email" name="email" class="form-control"
                                placeholder="Enter your email address" required>
                        </div>

                        <div class="col-md-6">
                            <label for="cab_select">
                                <i class="fas fa-car sp-icon"></i>
                                Select a Cab
                            </label>
                            <select id="cab_select" name="cab" class="form-control" required>
                                <option value="">Select cab</option>
                                <option value="Hatchback">Hatchback</option>
                                <option value="AC Sedan">AC Sedan</option>
                                <option value="AC SUV">AC SUV</option>
                                <option value="AC Tempo Traveller">AC Tempo Traveller</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="cab_time">
                                <i class="fas fa-clock sp-icon"></i>
                                Preferred Pickup Time
                            </label>
                            <input type="time" id="cab_time" name="time" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="cab_date">
                                <i class="fas fa-calendar-alt sp-icon"></i>
                                Travel Date
                            </label>
                            <input type="date" id="cab_date" name="date" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label for="cab_pickup">
                                <i class="fas fa-map-marker-alt sp-icon"></i>
                                Pickup Point
                            </label>
                            <input type="text" id="cab_pickup" name="pickup" class="form-control"
                                placeholder="Enter pickup location" required>
                        </div>

                        <div class="col-12">
                            <label for="cab_message">
                                <i class="fas fa-comment sp-icon"></i>
                                Message / Special Request
                            </label>
                            <textarea id="cab_message" name="message" class="form-control sp-message" rows="4"
                                placeholder="Tell us anything you'd like us to know..."></textarea>
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="submit" class="sp-submit-btn">
                            BOOK NOW
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="sp-confirm-note">
                        <i class="fas fa-check-circle" style="color: var(--sp-gold); margin-right: 7px;"></i>
                        Our team will contact you shortly to confirm your booking.
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- =============================================
         FERRY BOOKING MODAL
    ============================================= -->
    <div class="modal fade" id="ferryBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content sea-pearl-ferry-modal">

                <button type="button" class="ferry-close" data-bs-dismiss="modal" aria-label="Close">
                    &times;
                </button>

                <div class="ferry-header text-center">
                    <h2>FERRY BOOKING</h2>
                    <p>Fill in your travel details and we'll take care of the rest.</p>
                    <div class="ferry-divider-line"></div>
                </div>

                <form id="ferryBookingForm">

                    {{-- CONTACT DETAILS --}}
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="sp-field-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Enter your full name" required>
                        </div>
                        <div class="col-md-4">
                            <label class="sp-field-label">Phone No.</label>
                            <input type="tel" name="phone" class="form-control"
                                placeholder="Enter your phone number" required>
                        </div>
                        <div class="col-md-4">
                            <label class="sp-field-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                placeholder="Enter your email address" required>
                        </div>
                    </div>

                    {{-- PAX / CHILD / FERRY --}}
                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="sp-field-label">Pax (Passengers)</label>
                            <div class="sp-counter-box">
                                <button type="button" class="sp-counter-btn" data-target="ferry_pax"
                                    data-step="-1">−</button>
                                <input type="number" id="ferry_pax" name="pax" value="1" min="1"
                                    readonly>
                                <button type="button" class="sp-counter-btn" data-target="ferry_pax"
                                    data-step="1">+</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="sp-field-label">Child</label>
                            <div class="sp-counter-box">
                                <button type="button" class="sp-counter-btn" data-target="ferry_child"
                                    data-step="-1">−</button>
                                <input type="number" id="ferry_child" name="child" value="0" min="0"
                                    readonly>
                                <button type="button" class="sp-counter-btn" data-target="ferry_child"
                                    data-step="1">+</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="sp-field-label">Select Ferry</label>
                            <select id="selectedFerry" name="ferry" class="form-select" required>
                                <option value="">Select Ferry</option>
                                <option value="Nautika">Nautika</option>
                                <option value="Makruzz">Makruzz</option>
                                <option value="Green Ocean">Green Ocean</option>
                                <option value="Magistic">Magistic</option>
                            </select>
                        </div>
                    </div>

                    {{-- TRIP TYPE PILLS --}}
                    <label class="sp-field-label text-center d-block mt-3">Trip Type</label>
                    <div class="sp-trip-toggle">
                        <button type="button" class="sp-trip-btn active" id="tab-oneway"
                            onclick="setTripType('oneway')">One-way</button>
                        <button type="button" class="sp-trip-btn" id="tab-roundtrip"
                            onclick="setTripType('roundtrip')">Round trip</button>
                    </div>
                    <input type="hidden" name="trip_type" id="trip_type_input" value="One Way">

                    {{-- ONE-WAY BLOCK --}}
                    <div id="oneway-block">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="sp-field-label">From</label>
                                <select name="from" class="form-select">
                                    <option value="">Select departure</option>
                                    <option value="Port Blair">Port Blair</option>
                                    <option value="Havelock">Havelock</option>
                                    <option value="Neil">Neil</option>
                                    <option value="Baratang">Baratang</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="sp-field-label">To</label>
                                <select name="to" class="form-select">
                                    <option value="">Select destination</option>
                                    <option value="Port Blair">Port Blair</option>
                                    <option value="Havelock">Havelock</option>
                                    <option value="Neil">Neil</option>
                                    <option value="Baratang">Baratang</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="sp-field-label">Travel Date</label>
                                <input type="date" name="travel_date" class="form-control">
                            </div>
                        </div>
                    </div>

                    {{-- ROUND TRIP BLOCK (DYNAMIC LEGS) --}}
                    <div id="roundtrip-block" style="display:none;">
                        <div id="roundtrip-legs"></div>
                    </div>
                    {{-- POINTS / ROUTE --}}
                    <div class="fb-points-box mt-3">
                        <label class="sp-field-label">Points / Route</label>
                        <div class="fb-points-options">
                            <label><input type="radio" name="route" value="Port Blair to Havelock"> Port Blair to
                                Havelock</label>
                            <label><input type="radio" name="route" value="Havelock to Neil"> Havelock to
                                Neil</label>
                            <label><input type="radio" name="route" value="Neil to Port Blair"> Neil to Port
                                Blair</label>
                            <label><input type="radio" name="route" value="Port Blair to Neil"> Port Blair to
                                Neil</label>
                            <label><input type="radio" name="route" value="Port Blair to Baratang"> Port Blair to
                                Baratang</label>
                        </div>
                    </div>

                    {{-- MESSAGE --}}
                    <div class="mt-3">
                        <label class="sp-field-label">Message / Special Request</label>
                        <textarea name="message" class="form-control" rows="3"
                            placeholder="Any special request or additional information..."></textarea>
                    </div>

                    <button type="submit" class="ferry-submit mt-4">
                        BOOK FERRY NOW
                        <i class="fas fa-arrow-right ms-2"></i>
                    </button>

                    <div class="ferry-confirm">
                        <i class="far fa-check-circle"></i>
                        Our team will contact you shortly to confirm your ferry booking.
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- =============================================
         CSS
    ============================================= -->
    <style>
        :root {
            --sp-gold: #bd8428;
            --sp-gold-light: #d09a48;
            --sp-navy: #18233b;
            --sp-text: #333333;
            --sp-border: #dddddd;
        }

        /* ============ CAB MODAL CSS ============ */
        #cabBookingModal select,
        #ferryBookingModal select {
            display: block !important;
            -webkit-appearance: menulist !important;
            -moz-appearance: menulist !important;
            appearance: menulist !important;
        }

        #cabBookingModal select+.nice-select,
        #cabBookingModal select~.nice-select,
        #ferryBookingModal select+.nice-select,
        #ferryBookingModal select~.nice-select {
            display: none !important;
        }

        .sea-pearl-modal {
            position: relative;
            border: none;
            border-radius: 18px;
            background: #ffffff;
            padding: 42px 40px 30px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .25);
        }

        #cabBookingModal,
        #ferryBookingModal {
            --bs-modal-bg: transparent;
        }

        .modal-backdrop.show {
            opacity: .65;
        }

        .sea-pearl-close {
            position: absolute;
            right: 20px;
            top: 18px;
            width: 42px;
            height: 42px;
            border: 1px solid #e2e2e2;
            background: #ffffff;
            border-radius: 50%;
            font-size: 28px;
            line-height: 36px;
            color: #222;
            cursor: pointer;
            transition: all .3s ease;
            z-index: 10;
        }

        .sea-pearl-close:hover {
            background: var(--sp-gold);
            border-color: var(--sp-gold);
            color: #ffffff;
        }

        .sea-pearl-header {
            padding: 0 35px 22px;
        }

        .sea-pearl-header h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 32px;
            font-weight: 500;
            letter-spacing: 3px;
            color: var(--sp-navy);
        }

        .sea-pearl-header h2 i {
            margin-right: 10px;
        }

        .sea-pearl-header p {
            margin: 8px 0 0;
            color: #777777;
            font-size: 15px;
        }

        .sea-pearl-divider {
            width: 230px;
            height: 1px;
            background: var(--sp-gold);
            margin: 20px auto 0;
            position: relative;
        }

        .sea-pearl-divider span {
            position: absolute;
            background: #ffffff;
            color: var(--sp-gold);
            padding: 0 12px;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            font-size: 13px;
        }

        .sea-pearl-modal label {
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
            font-weight: 600;
            color: #222222;
        }

        .sp-icon {
            color: var(--sp-gold);
            margin-right: 7px;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sea-pearl-modal .form-control,
        .sea-pearl-modal .form-select {
            height: 40px;
            border-radius: 9px;
            border: 1px solid var(--sp-border);
            padding: 0 16px;
            font-size: 15px;
            color: #333333;
            box-shadow: none;
            transition: all .25s ease;
        }

        .sea-pearl-modal .form-control::placeholder {
            color: #a0a0a0;
        }

        .sea-pearl-modal .form-control:focus,
        .sea-pearl-modal .form-select:focus {
            border-color: var(--sp-gold);
            box-shadow: 0 0 0 3px rgba(189, 132, 40, .10);
        }

        .sea-pearl-modal textarea.form-control {
            min-height: 80px;
            padding: 14px 16px;
            resize: vertical;
        }

        .sp-submit-btn {
            width: 100%;
            height: 56px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--sp-gold), var(--sp-gold-light));
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all .3s ease;
        }

        .sp-submit-btn i {
            margin-left: 10px;
            font-size: 18px;
        }

        .sp-submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(189, 132, 40, .25);
        }

        .sp-confirm-note {
            text-align: center;
            margin-top: 17px;
            font-size: 14px;
            color: #666666;
        }

        @media (max-width: 991.98px) {
            .sea-pearl-modal {
                padding: 38px 30px 28px;
            }

            .sea-pearl-header h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 575.98px) {
            .modal-dialog {
                margin: 12px;
            }

            .sea-pearl-modal {
                padding: 38px 20px 24px;
                border-radius: 14px;
            }

            .sea-pearl-header {
                padding: 0 20px 20px;
            }

            .sea-pearl-header h2 {
                font-size: 23px;
                letter-spacing: 2px;
                padding-right: 10px;
            }

            .sea-pearl-header p {
                font-size: 13px;
                line-height: 1.5;
            }

            .sea-pearl-divider {
                width: 170px;
            }

            .sea-pearl-close {
                right: 13px;
                top: 13px;
                width: 36px;
                height: 36px;
                font-size: 23px;
                line-height: 30px;
            }

            .sea-pearl-modal .form-control,
            .sea-pearl-modal .form-select {
                height: 50px;
            }

            .sea-pearl-modal label {
                font-size: 14px;
            }

            .sp-submit-btn {
                height: 52px;
            }

            .sp-confirm-note {
                font-size: 12px;
                line-height: 1.5;
            }
        }

        /* ============ FERRY MODAL NEW DESIGN ============ */
        .sea-pearl-ferry-modal {
            position: relative;
            border: none;
            border-radius: 18px;
            padding: 42px 48px 32px;
            background: #ffffff;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .28);
        }

        .ferry-icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6a5ae0, #8f7ff5);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            font-size: 24px;
        }

        .sea-pearl-ferry-modal .ferry-header h2 {
            font-family: Georgia, serif;
            font-size: 30px;
            color: #102445;
            letter-spacing: 3px;
            margin: 0;
        }

        .sea-pearl-ferry-modal .ferry-header p {
            margin: 8px 0 0;
            color: #747474;
            font-size: 14px;
        }

        .ferry-divider-line {
            width: 130px;
            height: 1px;
            background: #e4e6eb;
            margin: 18px auto 0;
            position: relative;
        }

        .ferry-divider-line::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #c58a24;
        }

        .sea-pearl-ferry-modal .sp-field-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #596174;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .sea-pearl-ferry-modal .form-control,
        .sea-pearl-ferry-modal .form-select {
            height: 48px;
            border: 1px solid #dfe2e7;
            border-radius: 7px;
            padding: 0 14px;
            font-size: 13.5px;
            color: #18233d;
            background: #fff;
            box-shadow: none;
        }

        .sea-pearl-ferry-modal .form-control:focus,
        .sea-pearl-ferry-modal .form-select:focus {
            border-color: #c58a24;
            box-shadow: 0 0 0 3px rgba(197, 138, 36, 0.10);
        }

        .sea-pearl-ferry-modal textarea.form-control {
            height: auto !important;
            min-height: 90px;
            padding: 12px 14px;
            resize: vertical;
        }

        /* ============ PAX / CHILD COUNTER (STRONG) ============ */
        .sp-counter-box {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 48px !important;
            border: 1px solid #dfe2e7 !important;
            border-radius: 7px !important;
            background: #fff !important;
            overflow: hidden !important;
            padding: 0 !important;
        }

        .sp-counter-box input {
            flex: 1 1 auto !important;
            height: 100% !important;
            min-width: 0 !important;
            border: 0 !important;
            outline: 0 !important;
            background: transparent !important;
            text-align: center !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #18233d !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-appearance: none;
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .sp-counter-box input::-webkit-outer-spin-button,
        .sp-counter-box input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .sp-counter-btn {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex: 0 0 42px !important;
            width: 42px !important;
            height: 100% !important;
            min-width: 42px !important;
            border: 0 !important;
            background: #fff !important;
            color: #c58a24 !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            cursor: pointer !important;
            transition: background 0.15s !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            outline: none !important;
        }

        .sp-counter-btn:hover {
            background: #fdf9f3 !important;
        }

        .sp-counter-btn:active {
            background: #f5e9d3 !important;
        }

        .sp-counter-box .sp-counter-btn:first-child {
            border-right: 1px solid #dfe2e7 !important;
        }

        .sp-counter-box .sp-counter-btn:last-child {
            border-left: 1px solid #dfe2e7 !important;
        }

        /* Trip type pills */
        .sp-trip-toggle {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-bottom: 22px;
            background: #faf7f1;
            border-radius: 30px;
            padding: 5px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .sp-trip-btn {
            border: 0;
            background: transparent;
            padding: 9px 26px;
            font-size: 13px;
            font-weight: 700;
            color: #70798b;
            border-radius: 24px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .sp-trip-btn.active {
            background: #c58a24;
            color: #fff;
        }

        /* Round trip — dynamic legs */
        .rt-leg {
            border: 1px solid #e4e6eb;
            border-radius: 10px;
            padding: 14px;
            background: #faf7f1;
            margin-bottom: 12px;
            position: relative;
        }

        .rt-leg-label {
            font-size: 11px;
            font-weight: 800;
            color: #b47718;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .rt-leg-label span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rt-remove-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 0;
            background: #fde8ea;
            color: #a3222f;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            transition: all 0.15s;
        }

        .rt-remove-btn:hover {
            background: #dc3545;
            color: #fff;
        }

        .rt-remove-btn[disabled] {
            opacity: 0.35;
            cursor: not-allowed;
        }

        .add-leg-btn {
            width: 100%;
            border: 1.5px dashed #c58a24;
            color: #c58a24;
            background: #fdf9f3;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            font-family: inherit;
        }

        .add-leg-btn:hover {
            background: #c58a24;
            color: #fff;
            border-color: #c58a24;
        }

        /* Points / Route box */
        .fb-points-box {
            background: #faf7f1;
            border: 1px solid #e4e6eb;
            border-radius: 8px;
            padding: 14px 18px;
        }

        .fb-points-options {
            display: flex;
            flex-wrap: wrap;
            gap: 14px 24px;
            margin-top: 8px;
        }

        .fb-points-options label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            color: #18233d;
            cursor: pointer;
        }

        .fb-points-options input[type="radio"] {
            accent-color: #c58a24;
        }

        /* Submit button */
        .ferry-submit {
            width: 100%;
            height: 56px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(135deg, #c58a24, #d09a48);
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.25s;
        }

        .ferry-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(197, 138, 36, 0.30);
        }

        .ferry-confirm {
            text-align: center;
            color: #777;
            font-size: 12.5px;
            margin-top: 16px;
        }

        /* Close button */
        .ferry-close {
            position: absolute;
            right: 18px;
            top: 18px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #dfe2e7;
            background: #fff;
            font-size: 26px;
            line-height: 36px;
            color: #18233d;
            cursor: pointer;
            transition: all 0.2s;
            z-index: 10;
        }

        .ferry-close:hover {
            background: #c58a24;
            border-color: #c58a24;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 767px) {
            .sea-pearl-ferry-modal {
                padding: 32px 20px 24px;
                border-radius: 14px;
            }

            .sea-pearl-ferry-modal .ferry-header h2 {
                font-size: 22px;
                letter-spacing: 2px;
            }
        }
    </style>

       <!-- =============================================
         JAVASCRIPT
    ============================================= -->
    <script>
        // =========================
        // HELPER: Get date string (YYYY-MM-DD)
        // =========================
        function getDateString(offsetDays = 0) {
            const d = new Date();
            d.setDate(d.getDate() + offsetDays);
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        document.addEventListener("DOMContentLoaded", function() {

            // =========================
            // SHOW POPUP
            // =========================
            window.showPopup = function(status, message) {
                const overlay = document.createElement('div');
                overlay.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                    background: rgba(0,0,0,0.6); z-index: 999999;
                    display: flex; align-items: center; justify-content: center;
                `;

                const box = document.createElement('div');
                box.style.cssText = `
                    background: #fff; padding: 40px 30px; border-radius: 10px;
                    max-width: 400px; width: 90%; text-align: center;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                    font-family: Arial, sans-serif;
                `;

                const icon = status === 'success' ? '✅' : '❌';
                const title = status === 'success' ? 'Success!' : 'Oops!';
                const color = status === 'success' ? '#28a745' : '#dc3545';

                box.innerHTML = `
                    <div style="font-size: 50px; margin-bottom: 15px;">${icon}</div>
                    <h3 style="color:${color}; margin-bottom: 10px;">${title}</h3>
                    <p style="color:#555; margin-bottom: 25px;">${message}</p>
                    <button id="popupCloseBtn" style="
                        background:${color}; color:#fff; border:none;
                        padding: 10px 30px; border-radius: 5px; cursor: pointer;
                        font-size: 15px;">OK</button>
                `;

                overlay.appendChild(box);
                document.body.appendChild(overlay);

                function closePopup() { overlay.remove(); }

                box.querySelector('#popupCloseBtn').addEventListener('click', closePopup);
                overlay.addEventListener('click', function(e) {
                    if (e.target === overlay) closePopup();
                });
            };

            // =========================
            // AUTO-SELECT CAB
            // =========================
            document.querySelectorAll('[data-bs-target="#cabBookingModal"]').forEach(function(link) {
                link.addEventListener('click', function() {
                    var serviceName = this.getAttribute('data-service');
                    if (serviceName) {
                        var select = document.getElementById('cab_select');
                        if (select) {
                            select.value = serviceName;
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                });
            });

            // =========================
            // AUTO-SELECT FERRY + AUTO-DATE
            // =========================
            const ferryModal = document.getElementById("ferryBookingModal");
            const ferrySelect = document.getElementById("selectedFerry");

            if (ferryModal) {
                ferryModal.addEventListener("show.bs.modal", function(event) {
                    // Auto-select ferry
                    const button = event.relatedTarget;
                    if (button && ferrySelect) {
                        const ferry = button.getAttribute("data-ferry") || button.getAttribute("data-service");
                        if (ferry) {
                            ferrySelect.value = ferry;
                            ferrySelect.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }

                    // Auto-set today's date on One-Way travel_date
                    const oneWayDate = ferryModal.querySelector('input[name="travel_date"]');
                    if (oneWayDate && !oneWayDate.value) {
                        oneWayDate.value = getDateString(0);
                    }

                    // Auto-set dates on Round Trip legs (only if empty)
                    const rtLegs = ferryModal.querySelectorAll('#roundtrip-legs .rt-leg');
                    rtLegs.forEach(function(leg, i) {
                        const dateInput = leg.querySelector('input[type="date"]');
                        if (dateInput && !dateInput.value) {
                            dateInput.value = getDateString(i);
                        }
                    });
                });
            }

            // =========================
            // PAX / CHILD COUNTERS
            // =========================
            document.querySelectorAll('.sp-counter-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const targetId = this.dataset.target;
                    const step = parseInt(this.dataset.step);
                    const input = document.getElementById(targetId);
                    if (!input) return;

                    let val = parseInt(input.value) || 0;
                    val += step;
                    if (val < 0) val = 0;
                    if (targetId === 'ferry_pax' && val < 1) val = 1;
                    input.value = val;
                });
            });

            // =========================
            // ROUND TRIP — 3 FIXED LEGS
            // =========================
            let legCounter = 0;
            const locationOptions = ['Port Blair', 'Havelock', 'Neil', 'Baratang'];

            function buildLocationOptions(selected) {
                return locationOptions.map(function(loc) {
                    const sel = (loc === selected) ? 'selected' : '';
                    return `<option value="${loc}" ${sel}>${loc}</option>`;
                }).join('');
            }

            window.addLeg = function(presetFrom, presetTo, presetDate) {
                legCounter++;
                const currentIndex = legCounter;

                const legLabel = currentIndex === 1
                    ? 'Leg 1 — Departure'
                    : (currentIndex === 2 ? 'Leg 2' : 'Leg ' + currentIndex + ' — Return');

                const showRemoveBtn = currentIndex > 1;

                const wrapper = document.getElementById('roundtrip-legs');
                if (!wrapper) return;

                const legHtml = `
                    <div class="rt-leg" data-leg="${currentIndex}">
                        <div class="rt-leg-label">
                            <span><i class="fas fa-circle" style="font-size:5px;"></i> ${legLabel}</span>
                            ${showRemoveBtn ? `
                                <button type="button" class="rt-remove-btn"
                                    onclick="removeLeg(${currentIndex})"
                                    title="Remove this leg">
                                    <i class="fas fa-trash"></i>
                                </button>
                            ` : ''}
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <select name="legs[${currentIndex}][from]" class="form-select">
                                    ${buildLocationOptions(presetFrom || 'Port Blair')}
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="legs[${currentIndex}][to]" class="form-select">
                                    ${buildLocationOptions(presetTo || 'Havelock')}
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="date" name="legs[${currentIndex}][date]"
                                    class="form-control"
                                    value="${presetDate || ''}">
                            </div>
                        </div>
                    </div>
                `;

                wrapper.insertAdjacentHTML('beforeend', legHtml);
            };

            window.removeLeg = function(index) {
                const leg = document.querySelector(`.rt-leg[data-leg="${index}"]`);
                if (leg) leg.remove();
                renumberLegs();
            };

            function renumberLegs() {
                const legs = document.querySelectorAll('.rt-leg');
                legs.forEach(function(leg, i) {
                    const newNum = i + 1;
                    leg.setAttribute('data-leg', newNum);

                    const label = leg.querySelector('.rt-leg-label span');
                    if (label) {
                        const legLabel = newNum === 1
                            ? 'Leg 1 — Departure'
                            : (newNum === 2 ? 'Leg 2' : 'Leg ' + newNum + ' — Return');
                        label.innerHTML = `<i class="fas fa-circle" style="font-size:5px;"></i> ${legLabel}`;
                    }

                    const selects = leg.querySelectorAll('select');
                    const dateInput = leg.querySelector('input[type="date"]');
                    if (selects[0]) selects[0].name = `legs[${newNum}][from]`;
                    if (selects[1]) selects[1].name = `legs[${newNum}][to]`;
                    if (dateInput) dateInput.name = `legs[${newNum}][date]`;

                    const removeBtn = leg.querySelector('.rt-remove-btn');
                    if (removeBtn) {
                        if (newNum <= 2) {
                            removeBtn.setAttribute('onclick', `removeLeg(${newNum})`);
                            removeBtn.style.display = '';
                        } else {
                            removeBtn.style.display = 'none';
                        }
                    }
                });
            }

            // =========================
            // RESET ROUND TRIP LEGS — WITH AUTO DATES
            // =========================
            window.resetRoundTripLegs = function() {
                const wrapper = document.getElementById('roundtrip-legs');
                if (!wrapper) return;
                wrapper.innerHTML = '';
                legCounter = 0;

                // 3 legs with auto-dates: today, tomorrow, day-after
                addLeg('Port Blair', 'Havelock', getDateString(0));
                addLeg('Havelock', 'Neil', getDateString(1));
                addLeg('Neil', 'Port Blair', getDateString(2));
            };

            // =========================
            // TRIP TYPE TOGGLE
            // =========================
            window.setTripType = function(type) {
                document.getElementById('tab-oneway').classList.toggle('active', type === 'oneway');
                document.getElementById('tab-roundtrip').classList.toggle('active', type === 'roundtrip');
                document.getElementById('oneway-block').style.display = type === 'oneway' ? 'block' : 'none';
                document.getElementById('roundtrip-block').style.display = type === 'roundtrip' ? 'block' : 'none';
                document.getElementById('trip_type_input').value = type === 'oneway' ? 'One Way' : 'Round Trip';

                if (type === 'oneway') {
                    // Auto-set today's date on One-Way
                    const oneWayDate = document.querySelector('input[name="travel_date"]');
                    if (oneWayDate && !oneWayDate.value) {
                        oneWayDate.value = getDateString(0);
                    }
                } else if (type === 'roundtrip') {
                    const wrapper = document.getElementById('roundtrip-legs');
                    if (wrapper && wrapper.children.length === 0) {
                        resetRoundTripLegs();
                    }
                }
            };

            // Pre-add 3 legs on page load (hidden)
            resetRoundTripLegs();

            // Pre-fill One-Way date on page load
            const oneWayDateInput = document.querySelector('input[name="travel_date"]');
            if (oneWayDateInput && !oneWayDateInput.value) {
                oneWayDateInput.value = getDateString(0);
            }

            // =========================
            // CAB FORM SUBMIT
            // =========================
            const cabForm = document.getElementById("cabBookingForm");

            if (cabForm) {
                cabForm.addEventListener("submit", function(e) {
                    e.preventDefault();

                    const cab = document.getElementById("cab_select").value;
                    if (!cab) {
                        alert("Please select a cab.");
                        return;
                    }

                    const submitBtn = cabForm.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Sending...';

                    const formData = new FormData(cabForm);

                    fetch("{{ route('send.cab') }}", {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                cabForm.reset();
                                showPopup('success', data.message);
                                const modal = bootstrap.Modal.getInstance(document.getElementById('cabBookingModal'));
                                if (modal) modal.hide();
                            } else {
                                showPopup('error', data.message || 'Something went wrong.');
                            }
                        })
                        .catch(err => {
                            console.error('Cab booking error:', err);
                            showPopup('error', 'Something went wrong. Please try again.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        });
                });
            }

            // =========================
            // FERRY FORM SUBMIT
            // =========================
            const ferryForm = document.getElementById("ferryBookingForm");

            if (ferryForm) {
                ferryForm.addEventListener("submit", function(e) {
                    e.preventDefault();

                    const tripType = document.getElementById('trip_type_input').value;
                    const formData = new FormData();

                    // Regular fields
                    ['name', 'phone', 'email', 'pax', 'child', 'ferry', 'trip_type',
                     'from', 'to', 'travel_date', 'message'].forEach(function(key) {
                        const input = ferryForm.querySelector(`[name="${key}"]`);
                        if (input) formData.append(key, input.value || '');
                    });

                    // Route radio
                    const routeChecked = ferryForm.querySelector('[name="route"]:checked');
                    if (routeChecked) formData.append('route', routeChecked.value);

                    // Round trip legs
                    if (tripType === 'Round Trip') {
                        const legs = document.querySelectorAll('.rt-leg');
                        let idx = 0;
                        legs.forEach(function(leg) {
                            const fromSelect = leg.querySelector('select[name$="[from]"]');
                            const toSelect = leg.querySelector('select[name$="[to]"]');
                            const dateInput = leg.querySelector('input[type="date"]');

                            formData.append(`legs[${idx}][from]`, fromSelect ? fromSelect.value : '');
                            formData.append(`legs[${idx}][to]`,   toSelect ? toSelect.value : '');
                            formData.append(`legs[${idx}][date]`, dateInput ? dateInput.value : '');
                            idx++;
                        });
                    }

                    const submitBtn = ferryForm.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Sending...';

                    fetch("{{ route('send.ferry') }}", {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                ferryForm.reset();
                                setTripType('oneway');
                                resetRoundTripLegs();
                                document.getElementById('ferry_pax').value = 1;
                                document.getElementById('ferry_child').value = 0;

                                showPopup('success', data.message);
                                const modal = bootstrap.Modal.getInstance(ferryModal);
                                if (modal) modal.hide();
                            } else {
                                showPopup('error', data.message || 'Something went wrong.');
                            }
                        })
                        .catch(err => {
                            console.error('Ferry booking error:', err);
                            showPopup('error', 'Something went wrong. Please try again.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        });
                });
            }

            // =========================
            // CONTACT FORM
            // =========================
            const contactForms = document.querySelectorAll('.contact-form-validated');

            contactForms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;

                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Sending...';

                    const formData = new FormData(form);

                    fetch("{{ route('send.contact') }}", {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                form.reset();
                            }
                            showPopup(data.status, data.message);
                        })
                        .catch(() => {
                            showPopup('error', 'Something went wrong. Please try again later.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        });

                    return false;
                }, true);
            });

        });
    </script>

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> Go Back Top</span>
    </a>

    @include('frontend.includes.js')

    @yield('js')

</body>

</html>
