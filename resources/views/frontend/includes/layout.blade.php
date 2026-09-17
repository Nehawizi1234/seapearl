<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> Sea Pearl Homestay</title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('assets/images/favicons/favicon-16x16.png') }}" />
    <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}" />
    <meta name="description" content=" " />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-KHZ8C3M46Q"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
<script>



  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-KHZ8C3M46Q');
</script>
    
    
    @include('frontend.includes.css')
    
    <style>
    .main-menu__contact-list li .text p a:hover{
        color:#303434;
    }
    .footer-widget__logo img{
           height: 79px;
    }

    </style>
    @yield('css')
    
    
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1678084753480903');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1678084753480903&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "xtxvt2hmy1");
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

    {{-- <div class="chat-icon"><button type="button" class="chat-toggler"><i class="fa fa-comment"></i></button></div> --}}
    <!--Chat Popup-->
    {{-- <div id="chat-popup" class="chat-popup">
        <div class="popup-inner">
            <div class="close-chat"><i class="fa fa-times"></i></div>
            <div class="chat-form">
                <p>Please fill out the form below and we will get back to you as soon as possible.</p>
                <form action="https://dreamlayout.mnsithub.com/html/hotelux/main-html/assets/inc/sendemail.php"
                    method="POST" class="contact-form-validated">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Text" required></textarea>
                    </div>
                    <div class="form-group message-btn">
                        <button type="submit" class="thm-btn"> Submit Now</button>
                    </div>
                    <div class="result"></div>
                </form>
            </div>
        </div>
    </div> --}}


 
    <!-- Modal Structure -->
    <!-- Popup Modal -->
    <div id="payModal" class="pay-modal">
        <div class="pay-modal-content">
            <span class="close">&times;</span>
            <h3>Scan QR Code to Pay</h3>

            <!-- Your Image -->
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
                                <a href="index.html"><img src="{{ asset('assets/images/resources/logo-3.png') }}"
                                        alt="" /></a>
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
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->

        @yield('content')

        <!---==============footer start =================-->
        @include('frontend.includes.footer')
        <!---==============footer end =================-->



    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>
            <div class="logo-box">
                <a href="{{route('page.main')}}"><img
                        src="{{ asset('assets/images/resources/logosea.png')}}" width="140" alt="" /></a>

            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->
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
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
              <!--<div class="mobile-nav__social">-->
              <!--      <a href="#" class="fab fa-twitter"></a>-->
              <!--      <a href="#" class="fab fa-facebook-square"></a>-->
              <!--      <a href="#" class="fab fa-pinterest-p"></a>-->
              <!--      <a href="#" class="fab fa-instagram"></a>-->
              <!--  </div>-->
            </div><!-- /.mobile-nav__top -->

        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->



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
<div class="modal fade"
     id="cabBookingModal"
     tabindex="-1"
     aria-labelledby="cabBookingModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content sea-pearl-modal">

            <!-- Close -->
            <button type="button"
                    class="sea-pearl-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                &times;
            </button>

            <!-- Header -->
            <div class="sea-pearl-header text-center">
                <h2 id="cabBookingModalLabel"><i class="fas fa-taxi" style="color: var(--sp-gold);"></i> BOOK YOUR CAB</h2>
                <p>Fill in your details below and we'll arrange your ride.</p>
                <div class="sea-pearl-divider">
                    <span>◆</span>
                </div>
            </div>

            <!-- Form -->
            <form id="cabBookingForm">

                <div class="row g-3">

                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label for="cab_name">
                            <i class="fas fa-user sp-icon"></i>
                            Full Name
                        </label>
                        <input type="text"
                               id="cab_name"
                               name="name"
                               class="form-control"
                               placeholder="Enter your full name"
                               required>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="cab_phone">
                            <i class="fas fa-phone sp-icon"></i>
                            Phone Number
                        </label>
                        <input type="tel"
                               id="cab_phone"
                               name="phone"
                               class="form-control"
                               placeholder="Enter your phone number"
                               required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="cab_email">
                            <i class="fas fa-envelope sp-icon"></i>
                            Email Address
                        </label>
                        <input type="email"
                               id="cab_email"
                               name="email"
                               class="form-control"
                               placeholder="Enter your email address"
                               required>
                    </div>
<div class="col-md-6">
    <label for="cab_select">
        <i class="fas fa-car sp-icon"></i>
        Select a Cab
    </label>
    <select id="cab_select"
            name="cab"
            class="form-control"  <!-- Changed from form-select to form-control -->
            required>
        <option value="">Select cab</option>
        <option value="Hatchback">Hatchback</option>
        <option value="AC Sedan">AC Sedan</option>
        <option value="AC SUV">AC SUV</option>
        <option value="AC Tempo Traveller">AC Tempo Traveller</option>
    </select>
</div>
                    <!-- Time -->
                    <div class="col-md-6">
                        <label for="cab_time">
                            <i class="fas fa-clock sp-icon"></i>
                            Preferred Pickup Time
                        </label>
                        <input type="time"
                               id="cab_time"
                               name="time"
                               class="form-control"
                               required>
                    </div>

                    <!-- Date -->
                    <div class="col-md-6">
                        <label for="cab_date">
                            <i class="fas fa-calendar-alt sp-icon"></i>
                            Travel Date
                        </label>
                        <input type="date"
                               id="cab_date"
                               name="date"
                               class="form-control"
                               required>
                    </div>

                    <!-- Pickup Point -->
                    <div class="col-12">
                        <label for="cab_pickup">
                            <i class="fas fa-map-marker-alt sp-icon"></i>
                            Pickup Point
                        </label>
                        <input type="text"
                               id="cab_pickup"
                               name="pickup"
                               class="form-control"
                               placeholder="Enter pickup location"
                               required>
                    </div>

                    <!-- Message -->
                    <div class="col-12">
                        <label for="cab_message">
                            <i class="fas fa-comment sp-icon"></i>
                            Message / Special Request
                        </label>
                        <textarea id="cab_message"
                                  name="message"
                                  class="form-control sp-message"
                                  rows="4"
                                  placeholder="Tell us anything you'd like us to know..."></textarea>
                    </div>

                </div>

                <!-- Submit -->
                <div class="mt-4">
                    <button type="submit"
                            class="sp-submit-btn">
                        BOOK NOW
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                <!-- Bottom Note -->
                <div class="sp-confirm-note">
                    <i class="fas fa-check-circle" style="color: var(--sp-gold); margin-right: 7px;"></i>
                    Our team will contact you shortly to confirm your booking.
                </div>

            </form>

        </div>
    </div>
</div>


<!-- =============================================
     FERRY BOOKING MODAL (NEW DESIGN)
============================================= -->
<div class="modal fade"
     id="ferryBookingModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-xl">

        <div class="modal-content ferry-modal">

            <!-- Close -->
            <button type="button"
                    class="ferry-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                &times;
            </button>


            <!-- HEADER -->

            <div class="ferry-header text-center">

                <div class="ferry-title-row">

                    <span class="ferry-boat-icon">♒</span>

                    <h2>FERRY BOOKING</h2>

                </div>

                <p>
                    Fill in your travel details and we'll take care of the rest.
                </p>

                <div class="ferry-divider">
                    <span>◆</span>
                </div>

            </div>


            <!-- FORM -->

            <form id="ferryBookingForm">

                <div class="row g-4">


                    <!-- NAME -->

                    <div class="col-md-4">

                        <label>Full Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter your full name"
                               required>

                    </div>


                    <!-- PHONE -->

                    <div class="col-md-4">

                        <label>Phone No.</label>

                        <input type="tel"
                               name="phone"
                               class="form-control"
                               placeholder="Enter your phone number"
                               required>

                    </div>


                    <!-- EMAIL -->

                    <div class="col-md-4">

                        <label>Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter your email address"
                               required>

                    </div>



                    <!-- PAX -->

                    <div class="col-md-4">

                        <label>Pax (Passengers)</label>

                        <div class="number-control">

                            <button type="button"
                                    class="number-btn"
                                    data-target="pax"
                                    data-action="minus">
                                −
                            </button>

                            <input type="number"
                                   id="pax"
                                   name="pax"
                                   value="1"
                                   min="1"
                                   readonly>

                            <button type="button"
                                    class="number-btn"
                                    data-target="pax"
                                    data-action="plus">
                                +
                            </button>

                        </div>

                    </div>



                    <!-- CHILD -->

                    <div class="col-md-4">

                        <label>Child</label>

                        <div class="number-control">

                            <button type="button"
                                    class="number-btn"
                                    data-target="child"
                                    data-action="minus">
                                −
                            </button>

                            <input type="number"
                                   id="child"
                                   name="child"
                                   value="0"
                                   min="0"
                                   readonly>

                            <button type="button"
                                    class="number-btn"
                                    data-target="child"
                                    data-action="plus">
                                +
                            </button>

                        </div>

                    </div>



                    <!-- SELECT FERRY -->

                    <div class="col-md-4">

                        <label>Select Ferry</label>

                        <select id="selectedFerry"
                                name="ferry"
                                class="form-select"
                                required>

                            <option value="">
                                Select Ferry
                            </option>

                            <option value="Nautika">
                                Nautika
                            </option>

                            <option value="Makruzz">
                                Makruzz
                            </option>

                            <option value="Green Ocean">
                                Green Ocean
                            </option>

                            <option value="Magistic">
                                Magistic
                            </option>

                        </select>

                    </div>



                    <!-- TRIP TYPE -->

                    <div class="col-md-4">

                        <label>Trip Type</label>

                        <select id="tripType"
                                name="trip_type"
                                class="form-select"
                                required>

                            <option value="One Way">
                                One Way
                            </option>

                            <option value="Round Trip">
                                Round Trip
                            </option>

                        </select>

                    </div>



                    <!-- TRAVEL DATE -->

                    <div class="col-md-4">

                        <label>Travel Date</label>

                        <input type="date"
                               name="travel_date"
                               class="form-control"
                               required>

                    </div>



                    <!-- RETURN DATE -->

                    <div class="col-md-4"
                         id="returnDateWrapper"
                         style="display:none;">

                        <label>Return Date</label>

                        <input type="date"
                               id="returnDate"
                               name="return_date"
                               class="form-control">

                    </div>



                    <!-- FROM -->

                    <div class="col-md-6">

                        <label>From</label>

                        <select id="fromLocation"
                                name="from"
                                class="form-select"
                                required>

                            <option value="">
                                Select departure
                            </option>

                            <option value="Port Blair">
                                Port Blair
                            </option>

                            <option value="Havelock">
                                Havelock
                            </option>

                            <option value="Neil">
                                Neil
                            </option>

                            <option value="Baratang">
                                Baratang
                            </option>

                        </select>

                    </div>



                    <!-- TO -->

                    <div class="col-md-6">

                        <label>To</label>

                        <select id="toLocation"
                                name="to"
                                class="form-select"
                                required>

                            <option value="">
                                Select destination
                            </option>

                            <option value="Port Blair">
                                Port Blair
                            </option>

                            <option value="Havelock">
                                Havelock
                            </option>

                            <option value="Neil">
                                Neil
                            </option>

                            <option value="Baratang">
                                Baratang
                            </option>

                        </select>

                    </div>



                    <!-- ROUTE -->

                    <div class="col-12">

                        <div class="route-box">

                            <label class="route-title">
                                Points / Route
                            </label>


                            <div class="route-options">

                                <label class="route-option">

                                    <input type="radio"
                                           name="route"
                                           value="Port Blair to Havelock">

                                    <span>
                                        Port Blair to Havelock
                                    </span>

                                </label>


                                <label class="route-option">

                                    <input type="radio"
                                           name="route"
                                           value="Havelock to Neil">

                                    <span>
                                        Havelock to Neil
                                    </span>

                                </label>


                                <label class="route-option">

                                    <input type="radio"
                                           name="route"
                                           value="Neil to Port Blair">

                                    <span>
                                        Neil to Port Blair
                                    </span>

                                </label>


                                <label class="route-option">

                                    <input type="radio"
                                           name="route"
                                           value="Port Blair to Neil">

                                    <span>
                                        Port Blair to Neil
                                    </span>

                                </label>


                                <label class="route-option">

                                    <input type="radio"
                                           name="route"
                                           value="Port Blair to Baratang">

                                    <span>
                                        Port Blair to Baratang
                                    </span>

                                </label>

                            </div>

                        </div>

                    </div>



                    <!-- MESSAGE -->

                    <div class="col-12">

                        <label>
                            Message / Special Request
                        </label>

                        <textarea name="message"
                                  class="form-control ferry-message"
                                  rows="4"
                                  placeholder="Any special request or additional information..."></textarea>

                    </div>

                </div>


                <!-- SUBMIT -->

                <button type="submit"
                        class="ferry-submit">

                    BOOK FERRY NOW

                    <span>→</span>

                </button>


                <div class="ferry-confirm">

                    ♢ &nbsp;

                    Our team will contact you shortly to confirm your ferry booking.

                </div>

            </form>

        </div>

    </div>

</div>

<!-- =============================================
     CSS - SAME DESIGN AS PROVIDED
============================================= -->
<style>

:root {
    --sp-gold: #bd8428;
    --sp-gold-light: #d09a48;
    --sp-navy: #18233b;
    --sp-text: #333333;
    --sp-border: #dddddd;
}

/* =========================
   REMOVE CUSTOM NICE-SELECT DROPDOWN
   (Neha: sirf native/original select dikhana hai, nice-select ka
   custom fake-dropdown hide kar diya, taaki auto-select (data-service /
   data-ferry) seedha real <select> ko target kare — cab aur ferry
   dono modals ke saare selects ke liye)
========================= */

#cabBookingModal select,
#ferryBookingModal select {
    display: block !important;
    -webkit-appearance: menulist !important;
    -moz-appearance: menulist !important;
    appearance: menulist !important;
}

#cabBookingModal select + .nice-select,
#cabBookingModal select ~ .nice-select,
#ferryBookingModal select + .nice-select,
#ferryBookingModal select ~ .nice-select {
    display: none !important;
}

/* =========================
   MODAL
========================= */

.sea-pearl-modal {
    position: relative;
    border: none;
    border-radius: 18px;
    background: #ffffff;
    padding: 42px 40px 30px;
    box-shadow: 0 25px 80px rgba(0,0,0,.25);
}

#cabBookingModal,
#ferryBookingModal {
    --bs-modal-bg: transparent;
}

.modal-backdrop.show {
    opacity: .65;
}

/* =========================
   CLOSE BUTTON
========================= */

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

/* =========================
   HEADER
========================= */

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

/* Divider */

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

/* =========================
   LABELS
========================= */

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

/* =========================
   INPUTS
========================= */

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

/* Override nice-select from theme */
.sea-pearl-modal .nice-select.form-select {
    height: 40px;
    border-radius: 9px;
    border: 1px solid var(--sp-border);
    padding: 0 16px;
    font-size: 15px;
    color: #333333;
    box-shadow: none;
    transition: all .25s ease;
    background: #ffffff;
    display: block;
    width: 100%;
    line-height: 40px;
}

.sea-pearl-modal .nice-select .current {
    font-size: 15px;
    color: #333333;
}

.sea-pearl-modal .nice-select .list {
    border-radius: 9px;
    border: 1px solid var(--sp-border);
    width: 100%;
}

.sea-pearl-modal .nice-select .option {
    padding: 0 16px;
    font-size: 15px;
    min-height: 40px;
    line-height: 40px;
}

.sea-pearl-modal .nice-select .option:hover,
.sea-pearl-modal .nice-select .option.focus,
.sea-pearl-modal .nice-select .option.selected.focus {
    background: var(--sp-gold);
    color: #ffffff;
}

.sea-pearl-modal .form-control::placeholder {
    color: #a0a0a0;
}

.sea-pearl-modal .form-control:focus,
.sea-pearl-modal .form-select:focus {
    border-color: var(--sp-gold);
    box-shadow: 0 0 0 3px rgba(189,132,40,.10);
}

/* Message */

.sea-pearl-modal textarea.form-control {
    min-height: 80px;
    padding: 14px 16px;
    resize: vertical;
}

/* =========================
   SUBMIT BUTTON
========================= */

.sp-submit-btn {
    width: 100%;
    height: 56px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(
        135deg,
        var(--sp-gold),
        var(--sp-gold-light)
    );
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
    box-shadow: 0 8px 20px rgba(189,132,40,.25);
}

/* =========================
   CONFIRM NOTE
========================= */

.sp-confirm-note {
    text-align: center;
    margin-top: 17px;
    font-size: 14px;
    color: #666666;
}

/* =========================
   TABLET
========================= */

@media (max-width: 991.98px) {
    .sea-pearl-modal {
        padding: 38px 30px 28px;
    }
    .sea-pearl-header h2 {
        font-size: 28px;
    }
}

/* =========================
   MOBILE
========================= */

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

</style>


<!-- =============================================
     FERRY MODAL CSS (NEW DESIGN)
============================================= -->
<style>

/* COLORS */

:root {

    --sea-navy: #18233b;

    --sea-gold: #bd8428;

    --sea-gold-light: #d19a48;

}


/* MODAL */

.ferry-modal {

    position: relative;

    border: none;

    border-radius: 18px;

    padding: 42px 48px 30px;

    background: #ffffff;

    box-shadow:
        0 25px 80px rgba(0,0,0,.28);

}


/* CLOSE */

.ferry-close {

    position: absolute;

    right: 18px;

    top: 18px;

    width: 44px;

    height: 44px;

    border-radius: 50%;

    border: 1px solid #dedede;

    background: #fff;

    font-size: 30px;

    line-height: 35px;

    color: #222;

    cursor: pointer;

    z-index: 10;

    transition: .3s;

}

.ferry-close:hover {

    background: var(--sea-gold);

    border-color: var(--sea-gold);

    color: #fff;

}


/* HEADER */

.ferry-header {

    margin-bottom: 25px;

}

.ferry-title-row {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 18px;

}

.ferry-title-row h2 {

    margin: 0;

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    color: var(--sea-navy);

    font-size: 34px;

    font-weight: 500;

    letter-spacing: 3px;

}

.ferry-boat-icon {

    font-size: 38px;

    color: var(--sea-gold);

}

.ferry-header p {

    margin: 9px 0 0;

    color: #747474;

    font-size: 15px;

}

.ferry-divider {

    width: 215px;

    height: 1px;

    background: var(--sea-gold);

    margin: 20px auto 0;

    position: relative;

}

.ferry-divider span {

    position: absolute;

    left: 50%;

    top: 50%;

    transform: translate(-50%, -50%);

    background: #fff;

    color: var(--sea-gold);

    padding: 0 12px;

    font-size: 12px;

}


/* LABEL */

.ferry-modal label {

    display: block;

    margin-bottom: 8px;

    font-size: 14px;

    font-weight: 600;

    color: #242424;

}


/* INPUTS */

.ferry-modal .form-control,

.ferry-modal .form-select {

    height: 53px;

    border: 1px solid #dcdcdc;

    border-radius: 8px;

    padding: 0 15px;

    font-size: 14px;

    color: #333;

    background-color: #fff;

    box-shadow: none;

    transition: .25s;

}

.ferry-modal .form-control::placeholder {

    color: #a0a0a0;

}

.ferry-modal .form-control:focus,

.ferry-modal .form-select:focus {

    border-color: var(--sea-gold);

    box-shadow:
        0 0 0 3px rgba(189,132,40,.10);

}


/* NUMBER CONTROL */

.number-control {

    height: 53px;

    border: 1px solid #dcdcdc;

    border-radius: 8px;

    display: flex;

    align-items: center;

    overflow: hidden;

    background: #fff;

}

.number-control input {

    width: 100%;

    height: 100%;

    border: none;

    outline: none;

    text-align: center;

    font-size: 16px;

    color: #333;

}

.number-btn {

    width: 54px;

    height: 100%;

    border: none;

    background: #fff;

    font-size: 23px;

    color: var(--sea-gold);

    cursor: pointer;

    transition: .2s;

}

.number-btn:hover {

    background: #faf4e9;

}


/* ROUTE BOX */

.route-box {

    padding: 14px 18px;

    border-radius: 8px;

    border: 1px solid #ead9bb;

    background: #fffaf1;

}

.route-title {

    margin-bottom: 12px !important;

    color: #242424;

}


/* ROUTE OPTIONS */

.route-options {

    display: flex;

    flex-wrap: wrap;

    gap: 18px 28px;

}

.route-option {

    display: flex !important;

    align-items: center;

    gap: 8px;

    margin: 0 !important;

    font-weight: 400 !important;

    font-size: 13px !important;

    cursor: pointer;

}

.route-option input {

    width: 17px;

    height: 17px;

    accent-color: var(--sea-gold);

}


/* MESSAGE */

.ferry-message {

    height: auto !important;

    min-height: 105px;

    padding: 13px 15px !important;

    resize: vertical;

}


/* SUBMIT */

.ferry-submit {

    width: 100%;

    height: 55px;

    margin-top: 25px;

    border: none;

    border-radius: 8px;

    background:
        linear-gradient(
            135deg,
            var(--sea-gold),
            var(--sea-gold-light)
        );

    color: #fff;

    font-size: 14px;

    font-weight: 700;

    letter-spacing: 1px;

    cursor: pointer;

    transition: .3s;

}

.ferry-submit span {

    font-size: 20px;

    margin-left: 12px;

}

.ferry-submit:hover {

    transform: translateY(-1px);

    box-shadow:
        0 8px 22px rgba(189,132,40,.28);

}


/* CONFIRM */

.ferry-confirm {

    text-align: center;

    color: #777;

    font-size: 12px;

    margin-top: 14px;

}


/* TABLET */

@media (max-width: 991.98px) {

    .ferry-modal {

        padding: 38px 30px 28px;

    }

    .ferry-title-row h2 {

        font-size: 29px;

    }

}


/* MOBILE */

@media (max-width: 575.98px) {

    .ferry-modal .modal-dialog {

        margin: 10px;

    }

    .ferry-modal {

        padding: 35px 18px 24px;

        border-radius: 14px;

    }

    .ferry-title-row {

        gap: 9px;

    }

    .ferry-title-row h2 {

        font-size: 22px;

        letter-spacing: 1.5px;

    }

    .ferry-boat-icon {

        font-size: 27px;

    }

    .ferry-header p {

        font-size: 12px;

        line-height: 1.5;

    }

    .ferry-close {

        width: 36px;

        height: 36px;

        font-size: 24px;

        line-height: 29px;

        top: 11px;

        right: 11px;

    }

    .ferry-modal .form-control,

    .ferry-modal .form-select,

    .number-control {

        height: 49px;

    }

    .route-options {

        flex-direction: column;

        gap: 11px;

    }

    .ferry-submit {

        height: 52px;

    }

}

</style>


<!-- =============================================
     JAVASCRIPT
============================================= -->

<script>
document.addEventListener("DOMContentLoaded", function () {

    // =========================
    // FUNCTION TO UPDATE CAB SELECT (native, no nice-select)
    // =========================
    function updateNativeSelect(selectId, serviceName) {
        var select = document.getElementById(selectId);
        if (!select) return;

        select.value = serviceName;

        var event = new Event('change', { bubbles: true });
        select.dispatchEvent(event);
    }

    // =========================
    // AUTO-SELECT CAB USING DATA-SERVICE
    // =========================
    document.querySelectorAll('[data-bs-target="#cabBookingModal"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            var serviceName = this.getAttribute('data-service');

            if (serviceName) {
                updateNativeSelect('cab_select', serviceName);
            }
        });
    });

    // =========================
    // CAB FORM SUBMIT
    // =========================
    const cabForm = document.getElementById("cabBookingForm");
    
    if (cabForm) {
        cabForm.addEventListener("submit", function (e) {
            e.preventDefault();
            
            const name = document.getElementById("cab_name").value;
            const cab = document.getElementById("cab_select").value;
            
            if (!cab) {
                alert("Please select a cab.");
                return;
            }
            
            alert(
                "Thank you " + name +
                "! Your Cab booking for " + cab +
                " has been received."
            );
            
            this.reset();
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('cabBookingModal'));
            if (modal) modal.hide();
        });
    }

    // =========================
    // FERRY MODAL - AUTO SELECT + PAX/CHILD + TRIP TYPE + FROM/TO + SUBMIT
    // =========================
    (function () {

        const ferryModal = document.getElementById("ferryBookingModal");
        const ferrySelect = document.getElementById("selectedFerry");

        // AUTO-SELECT FERRY (works with data-ferry OR data-service on the trigger button)
        if (ferryModal && ferrySelect) {
            ferryModal.addEventListener("show.bs.modal", function (event) {
                const button = event.relatedTarget;
                if (!button) return;

                const ferry = button.getAttribute("data-ferry") || button.getAttribute("data-service");

                if (ferry) {
                    ferrySelect.value = ferry;
                    var event2 = new Event('change', { bubbles: true });
                    ferrySelect.dispatchEvent(event2);
                }
            });
        }

        // PAX / CHILD +/- BUTTONS
        document.querySelectorAll(".number-btn").forEach(function (button) {
            button.addEventListener("click", function () {
                const target = document.getElementById(this.dataset.target);
                if (!target) return;

                let value = parseInt(target.value) || 0;

                if (this.dataset.action === "plus") {
                    value++;
                } else {
                    value--;
                }

                const min = parseInt(target.min) || 0;
                if (value < min) {
                    value = min;
                }

                target.value = value;
            });
        });

        // ROUND TRIP TOGGLE
        const tripType = document.getElementById("tripType");
        const returnWrapper = document.getElementById("returnDateWrapper");
        const returnDate = document.getElementById("returnDate");

        if (tripType) {
            tripType.addEventListener("change", function () {
                if (this.value === "Round Trip") {
                    returnWrapper.style.display = "block";
                    returnDate.required = true;
                } else {
                    returnWrapper.style.display = "none";
                    returnDate.required = false;
                    returnDate.value = "";
                }
            });
        }

        // FROM / TO EXCLUSIVITY
        const fromLocation = document.getElementById("fromLocation");
        const toLocation = document.getElementById("toLocation");

        if (fromLocation && toLocation) {
            fromLocation.addEventListener("change", function () {
                [...toLocation.options].forEach(function (option) {
                    option.disabled = option.value === fromLocation.value && option.value !== "";
                });

                if (toLocation.value === fromLocation.value) {
                    toLocation.value = "";
                }
            });
        }

        // FERRY FORM SUBMIT
        const ferryForm = document.getElementById("ferryBookingForm");

        if (ferryForm) {
            ferryForm.addEventListener("submit", function (e) {
                e.preventDefault();

                alert("Your ferry booking request has been received.");

                this.reset();

                if (returnWrapper) {
                    returnWrapper.style.display = "none";
                }

                const modal = bootstrap.Modal.getInstance(ferryModal);
                if (modal) modal.hide();
            });
        }

    })();

});
</script>

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> Go Back Top</span>
    </a>

    @include('frontend.includes.js')
     <script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.contact-form-validated');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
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

function showPopup(status, message) {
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

    function closePopup() {
        overlay.remove();
    }

    box.querySelector('#popupCloseBtn').addEventListener('click', closePopup);
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closePopup();
    });
}
</script>

    @yield('js')

</body>



</html>