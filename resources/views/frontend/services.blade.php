 @extends('frontend.includes.layout')

 @section('css')
     <style>
         .services-one__text {
             font-size: 14px;
         }

         .sp-banner-slider {
             padding: 50px 0 60px;
             background: #ffffff;
         }

         .sp-banner-slider-swiper {
             border-radius: 12px;
             overflow: hidden;
             position: relative;
         }

         .sp-banner-slide-link {
             display: block;
             width: 100%;
             height: 100%;
         }

         .sp-banner-slide-link img {
             width: 100%;
             height: 100%;
             display: block;
             object-fit: cover;
             max-height: 420px;
         }

         .sp-banner-nav {
             display: flex;
             justify-content: center;
             gap: 14px;
             margin-top: 24px;
         }

         .sp-banner-nav button {
             width: 42px;
             height: 42px;
             border-radius: 50%;
             border: 1px solid var(--gold);
             background: #fff;
             color: var(--gold-dark);
             display: flex;
             align-items: center;
             justify-content: center;
             cursor: pointer;
             transition: .3s;
             font-size: 15px;
         }

         .sp-banner-nav button:hover {
             background: var(--gold);
             color: #fff;
         }

         @media (max-width: 767px) {
             .sp-banner-slide-link img {
                 max-height: 220px;
             }
         }
     </style>
 @endsection
 @section('content')
     <!--Page Header Start-->
     <section class="page-header">
         <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
         </div>
         <div class="container">
             <div class="page-header__inner">
                 <h3>Service</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="{{ route('page.main') }}">Home</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>Service</li>
                     </ul>
                 </div>
             </div>
         </div>
     </section>
     <!--Page Header End-->
     <!--Services Page Start-->
     <section class="services-page pb-0">
         <div class="container">
             <div class="section-title text-center sec-title-animation animation-style1">
                 <div class="section-title__tagline-box">
                     <span class="section-title__tagline">
                         Cab Services</span>
                 </div>
                 <h2 class="section-title__title title-animation">Comfortable Rides, <span> Wherever You Go</span>
                 </h2>
                 <p>Reliable and comfortable cars for airport transfers, local travel and island sightseeing.</p>
             </div>
             <div class="row">
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/swift.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-taxi"></span>
                             </div>
                             <h3 class="services-one__title">Hatchback
                             </h3>
                             <p class="services-one__text">Comfortable and budget-friendly cars for city rides, airport
                                 transfers and local sightseeing.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn" data-bs-toggle="modal" data-bs-target="#cabBookingModal"
                                     data-service="Hatchback">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/sedon.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-taxi"></span>
                             </div>
                             <h3 class="services-one__title">AC Sedan
                             </h3>
                             <p class="services-one__text">Enjoy a smooth and comfortable journey with our air-conditioned
                                 sedans for families and couples.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn" data-bs-toggle="modal" data-bs-target="#cabBookingModal"
                                     data-service="AC Sedan">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/suv.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-taxi"></span>
                             </div>
                             <h3 class="services-one__title">AC SUV
                             </h3>
                             <p class="services-one__text">Spacious and comfortable SUVs, ideal for families, groups and
                                 long-distance island tours.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn" data-bs-toggle="modal" data-bs-target="#cabBookingModal"
                                     data-service="AC SUV">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/tampo.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-taxi"></span>
                             </div>
                             <h3 class="services-one__title">AC Tempo Traveller
                             </h3>
                             <p class="services-one__text">Travel together with ease in our spacious AC Tempo Travellers,
                                 perfect for groups and sightseeing.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn" data-bs-toggle="modal" data-bs-target="#cabBookingModal"
                                     data-service="AC Tempo Traveller">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->

             </div>
         </div>
     </section>
     <!--Services Page End-->
     <section class="services-page"
         style="    background: radial-gradient(circle at 10% 10%, rgba(194, 148, 76, .12), transparent 24%), radial-gradient(circle at 90% 85%, rgba(194, 148, 76, .10), transparent 22%), var(--cream);">
         <div class="container">
             <div class="section-title text-center sec-title-animation animation-style1">
                 <div class="section-title__tagline-box">
                     <span class="section-title__tagline">Ferry & Boat Booking</span>
                 </div>
                 <h2 class="section-title__title title-animation">Seamless Island Travel by <span> Sea</span>
                 </h2>
                 <p>Book ferries and boats easily for a smooth and comfortable journey across the beautiful Andaman Islands.
                 </p>
             </div>
             <div class="row">

                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/nautika.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-house"></span>
                             </div>
                             <h3 class="services-one__title">Nautika
                             </h3>
                             <p class="services-one__text">Fast and comfortable ferry services connecting the islands with
                                 safety and reliability.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn" data-bs-toggle="modal"
                                     data-bs-target="#ferryBookingModal" data-ferry="Nautika">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/makruzz.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-taxi"></span>
                             </div>
                             <h3 class="services-one__title">Makruzz
                             </h3>
                             <p class="services-one__text"> Premium ferry service offering a smooth, comfortable and
                                 memorable sea journey.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/green.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-icon-15154409"></span>
                             </div>
                             <h3 class="services-one__title">Green Ocean
                             </h3>
                             <p class="services-one__text">Reliable and convenient ferry services for a safe and pleasant
                                 island transfer.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
                 <!--Services One Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="services-one__single">
                         <div class="services-one__img-box">
                             <div class="services-one__img">
                                 <img src="assets/images/services/magistic.png" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <span class="icon-icon-15154409"></span>
                             </div>
                             <h3 class="services-one__title">Magistic
                             </h3>
                             <p class="services-one__text">Premium ferry services offering a smooth, comfortable and
                                 memorable sea journey.</p>
                             <div class="services-one__btn-box">
                                 <a href="#" class="thm-btn">Book Now</a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Services One Single End-->
             </div>
         </div>
     </section>


     <!-- ================= BOTTOM BANNER SLIDER ================= -->
     <section class="sp-banner-slider">
         <div class="container">

             <!-- NOTE: class name "sp-banner-slider-swiper" jaan-bujh kar rakha hai,
                 "swiper-container" NAHI rakha, taaki theme ka existing JS ise
                 dobara initialize na kare (double-init hi slide na hone ka
                 sabse common reason hota hai) -->
             <div class="sp-banner-slider-swiper">
                 <div class="swiper-wrapper">

                     <div class="swiper-slide">
                         <a href="https://wa.me/919933272874" target="_blank" class="sp-banner-slide-link">
                             <img src="{{ asset('assets/images/offer/offer.png') }}" alt="Offer Banner 1">
                         </a>
                     </div>

                     <div class="swiper-slide">
                         <a href="{{ route('page.rooms') }}" class="sp-banner-slide-link">
                             <img src="{{ asset('assets/images/offer/offer2.png') }}" alt="Offer Banner 2">
                         </a>
                     </div>

                     <div class="swiper-slide">
                         <a href="{{ route('page.about') }}" class="sp-banner-slide-link">
                             <img src="{{ asset('assets/images/offer/offer2.png') }}" alt="Offer Banner 3">
                         </a>
                     </div>

                 </div>
             </div>

             <div class="sp-banner-nav">
                 <button type="button" id="sp-banner-prev" aria-label="Previous">
                     <i class="fas fa-arrow-left"></i>
                 </button>
                 <button type="button" id="sp-banner-next" aria-label="Next">
                     <i class="fas fa-arrow-right"></i>
                 </button>
             </div>

         </div>
     </section>
     <!-- ================= END BOTTOM BANNER SLIDER ================= -->
 @endsection
 @section('js')
     <script>
         (function() {
             function initSpBannerSlider() {
                 if (typeof Swiper === 'undefined') {
                     // Swiper library abhi tak load nahi hua, thoda ruk ke fir try karo
                     return setTimeout(initSpBannerSlider, 300);
                 }

                 var el = document.querySelector('.sp-banner-slider-swiper');
                 if (!el) return;

                 // agar pehle se initialize ho chuka hai to dobara mat karo
                 if (el.classList.contains('swiper-container-initialized') || el.swiper) {
                     return;
                 }

                 el.classList.add('swiper-container-initialized');

                 new Swiper('.sp-banner-slider-swiper', {
                     slidesPerView: 1,
                     loop: true,
                     effect: 'fade',
                     fadeEffect: {
                         crossFade: true
                     },
                     autoplay: {
                         delay: 3000,
                         disableOnInteraction: false
                     },
                     navigation: {
                         nextEl: '#sp-banner-next',
                         prevEl: '#sp-banner-prev'
                     }
                 });
             }

             if (document.readyState === 'loading') {
                 document.addEventListener('DOMContentLoaded', initSpBannerSlider);
             } else {
                 initSpBannerSlider();
             }

             // Fallback: window load ke baad bhi ek baar check kar lo
             window.addEventListener('load', initSpBannerSlider);
         })();
     </script>
 @endsection
