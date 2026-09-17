 @extends('frontend.includes.layout')

 @section('css')
     <style>
         .about-one__points-box {
             align-items: start !important;
         }

         .gallery-two__image img {
             height: 300px !important;
             object-fit: cover;
         }

         .icon-bed {
             font-size: 22px;

         }

         .about-one__main-tab-img img {
             height: 200px;
         }

         .about-one__img img {
             width: 500px;
             height: 500px;
         }

         .room-details__price {
             font-size: 35px;
             font-weight: 600;
             line-height: 35px;
             font-style: italic;
             color: var(--hotelux-base);
         }

         .room-details__price {
             font-size: 15px;
         }

         .counter-one__count-list li {
             position: relative;
             text-align: center;
             flex: 0 0 33% !important;
             max-width: 40%;
             width: 100%;
         }

         @media only screen and (max-width: 767px) {
             .counter-one__count-list li {
                 max-width: 100%;
             }
         }

         :root {
             --gold: #b98432;
             --gold-dark: #9b6820;
             --cream: #f7f3ed;
             --text-dark: #252a32;
             --text-light: #69707a;
             --white: #ffffff;
         }

         .rooms-section {
             position: relative;
             padding: 80px 0 70px;
             background:
                 radial-gradient(circle at 10% 10%, rgba(194, 148, 76, .12), transparent 24%),
                 radial-gradient(circle at 90% 85%, rgba(194, 148, 76, .10), transparent 22%),
                 var(--cream);
             overflow: hidden;
         }

         .rooms-section::before {
             content: "";
             position: absolute;
             width: 380px;
             height: 380px;
             border: 1px solid rgba(185, 132, 50, .12);
             border-radius: 50%;
             left: -180px;
             bottom: -220px;
         }

         /* Heading */

         .section-eyebrow {
             display: flex;
             align-items: center;
             gap: 14px;
             color: var(--gold-dark);
             font-size: 13px;
             font-weight: 700;
             letter-spacing: 1.5px;
             text-transform: uppercase;
             margin-bottom: 8px;
         }

         .section-eyebrow::after {
             content: "✦";
             font-size: 22px;
             color: var(--gold);
         }

         .section-line {
             width: 135px;
             height: 1px;
             background: rgba(185, 132, 50, .55);
         }

         .rooms-title {
             font-family: Georgia, serif;
             font-size: clamp(40px, 5vw, 36px);
             font-weight: 500;
             color: var(--text-dark);
             margin-bottom: 14px;
             line-height: 1.1;
         }

         .rooms-title span {
             color: var(--gold);
         }

         .rooms-subtitle {
             font-size: 18px;
             line-height: 1.7;
             color: var(--text-light);
             max-width: 650px;
             margin-bottom: 0;
         }

         /* View All Button */

         .view-all-btn {
             min-width: 265px;
             border: 0;
             padding: 18px 28px;
             border-radius: 50px;
             background: linear-gradient(135deg, var(--gold-dark), #c99235);
             color: #fff;
             text-decoration: none;
             font-weight: 600;
             font-size: 17px;
             display: inline-flex;
             justify-content: center;
             align-items: center;
             gap: 12px;
             transition: .3s ease;
         }

         .view-all-btn:hover {
             transform: translateY(-3px);
             color: #fff;
             box-shadow: 0 18px 35px rgba(155, 104, 32, .25);
         }

         /* Room Card */

         .room-card {
             height: 100%;
             border: 0;
             border-radius: 20px;
             background: #fff;
             overflow: hidden;
             box-shadow: 0 15px 40px rgba(30, 35, 40, .08);
             transition: all .35s ease;
         }

         .room-card:hover {
             transform: translateY(-8px);
             box-shadow: 0 25px 55px rgba(30, 35, 40, .14);
         }

         .room-image {
             position: relative;
             height: 310px;
             overflow: hidden;
         }

         .room-image>img {
             width: 100%;
             height: 100%;
             object-fit: cover;
             transition: transform .5s ease;
         }

         .room-card:hover .room-image>img {
             transform: scale(1.06);
         }

         .room-image::after {
             content: "";
             position: absolute;
             inset: 0;
             background: linear-gradient(180deg,
                     rgba(0, 0, 0, .12) 0%,
                     transparent 35%,
                     rgba(0, 0, 0, .20) 100%);
             pointer-events: none;
         }

         /* Offer Badge */

         .offer-badge {
             position: absolute;
             top: 18px;
             left: 18px;
             z-index: 3;
             padding: 10px 18px;
             border-radius: 8px;
             background: linear-gradient(135deg, var(--gold-dark), #c9953f);
             color: #fff;
             font-weight: 600;
             font-size: 13px;
             letter-spacing: .3px;
             box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
         }

         /* Side Amenities */

         .room-quick-features {
             position: absolute;
             z-index: 3;
             right: 18px;
             bottom: 15px;
             display: flex;
             flex-direction: column;
             gap: 10px;
         }

         .quick-icon {
             width: 48px;
             height: 48px;
             border-radius: 8px;
             background: rgba(255, 255, 255, .94);
             color: var(--text-dark);
             display: flex;
             align-items: center;
             justify-content: center;
             font-size: 21px;
             box-shadow: 0 5px 15px rgba(0, 0, 0, .12);
         }

         /* Price */

         .price-box {
             position: absolute;
             z-index: 4;
             left: 18px;
             bottom: 14px;
             min-width: 100px;
             padding: 14px 16px 13px;
             border-radius: 12px;
             background: rgba(255, 255, 255, .95);
             box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
         }

         .old-price {
             display: block;
             color: #6d737a;
             font-size: 15px;
             text-decoration: line-through;
             margin-bottom: 1px;
         }

         .new-price {
             display: block;
             color: var(--gold-dark);
             font-size: 16px;
             font-weight: 700;
             line-height: 1.1;
         }

         .price-night {
             color: var(--text-dark);
             font-size: 14px;
             font-weight: 600;
         }

         /* Card Body */

         .room-card-body {
             padding: 28px 24px 22px;
         }

         .room-heading-wrap {
             display: flex;
             gap: 18px;
             align-items: flex-start;
         }

         .room-main-icon {
             min-width: 50px;
             width: 50px;
             height: 50px;
             border: 1px solid rgba(185, 132, 50, .45);
             border-radius: 50%;
             color: var(--gold-dark);
             display: flex;
             justify-content: center;
             align-items: center;
             font-size: 29px;
         }

         .room-name {
             font-family: Georgia, serif;
             color: var(--text-dark);
             font-size: 20px;
             margin: 0 0 8px;
             line-height: 1.2;
         }

         .room-description {
             color: var(--text-light);
             font-size: 15px;
             line-height: 1.7;
             margin-bottom: 0;
         }

         .room-meta {
             margin: 15px 0 16px;
             padding-top: 15px;
             border-top: 1px solid #e8e3dc;
         }

         .meta-item {
             display: flex;
             align-items: center;
             gap: 10px;
             color: #505862;
             font-size: 15px;
             padding: 0 12px;
             white-space: nowrap;
         }

         .meta-item:first-child {
             padding-left: 0;
         }

         .meta-item+.meta-item {
             border-left: 1px solid #ddd7cf;
         }

         .meta-item i {
             color: var(--text-dark);
             font-size: 21px;
         }

         /* Details Button */

         .details-btn {
             width: 100%;
             min-height: 47px;
             border: 1px solid var(--gold);
             border-radius: 8px;
             background: #fff;
             color: var(--gold-dark);
             font-size: 17px;
             font-weight: 600;
             text-decoration: none;
             display: flex;
             align-items: center;
             justify-content: center;
             position: relative;
             overflow: hidden;
             transition: .3s;
         }

         .details-btn span {
             position: absolute;
             right: 0;
             top: 0;
             width: 62px;
             height: 100%;
             background: linear-gradient(135deg, var(--gold-dark), #c99235);
             color: #fff;
             display: flex;
             align-items: center;
             justify-content: center;
             font-size: 25px;
             transition: .3s;
         }

         .details-btn:hover {
             background: #fbf8f3;
             color: var(--gold-dark);
         }

         .details-btn:hover span {
             width: 75px;
         }


         /* =========================================================
           places gellary
        ========================================================= */

         .place-gallery__item {
             width: 100%;
             overflow: hidden;
             position: relative;
         }

         .place-gallery__item img {
             width: 100%;
             height: 100%;
             display: block;
             object-fit: cover;
             transition: transform 0.5s ease;
         }

         .place-gallery__item:hover img {
             transform: scale(1.04);
         }

         /* Top Images */
         .place-gallery__item {
             height: 165px;
         }

         /* Large Images */
         .place-gallery__large {
             height: 280px;
         }

         /* Small Images */
         .place-gallery__small {
             height: 220px;
         }

         /* Wide Images */
         .place-gallery__wide {
             height: 260px;
         }


         /* Mobile */
         @media (max-width: 991px) {

             .place-gallery__item {
                 height: 230px;
             }

             .place-gallery__large {
                 height: 260px;
             }

             .place-gallery__small {
                 height: 230px;
             }

             .place-gallery__wide {
                 height: 250px;
             }
         }

         @media (max-width: 575px) {

             .place-gallery__item,
             .place-gallery__large,
             .place-gallery__small,
             .place-gallery__wide {
                 height: 240px;
             }

         }

         /* Responsive */

         @media (max-width: 991.98px) {
             .rooms-section {
                 padding: 60px 0;
             }

             .view-all-btn {
                 min-width: 220px;
             }

             .room-image {
                 height: 350px;
             }
         }

         @media (max-width: 767.98px) {
             .rooms-title {
                 font-size: 44px;
             }

             .rooms-subtitle {
                 font-size: 16px;
             }

             .view-all-btn {
                 width: 100%;
             }

             .room-image {
                 height: 300px;
             }

             .room-name {
                 font-size: 26px;
             }

             .meta-item {
                 font-size: 13px;
                 padding: 0 8px;
             }

             .meta-item i {
                 font-size: 17px;
             }
         }

         @media (max-width: 400px) {
             .room-meta {
                 flex-wrap: wrap;
                 gap: 14px;
             }

             .meta-item+.meta-item {
                 border-left: 0;
             }
         }
     </style>
 @endsection
 @section('content')
     <!--Main Slider Start-->

     <!--Main Slider Start-->
     <section class="main-slider">
         <div class="swiper-container thm-swiper__slider"
             data-swiper-options='{"slidesPerView": 1, "loop": true,
                "effect": "fade",
                "pagination": {
                "el": "#main-slider-pagination",
                "type": "bullets",
                "clickable": true
                },
                "navigation": {
                "nextEl": "#main-slider__swiper-button-next",
                "prevEl": "#main-slider__swiper-button-prev"
                },
                "autoplay": {
                    "delay": 8000
                } 
            }'>
             <div class="swiper-wrapper">

                 <div class="swiper-slide">
                     <div class="main-slider__bg-box">
                         <div class="main-slider__bg"
                             style="background-image: url('{{ asset('assets/images/resources/_DSC0697.JPG') }}');"></div>
                     </div>
                    
                     <div class="container">
                         <div class="row">
                             <div class="col-xl-12">
                                 <div class="main-slider__content">
                                     <h4 class="main-slider__sub-title">Welcome to Sea Pearl</h4>
                                     <h2 class="main-slider__title">Experience <span>unforgettable</span> <br>
                                         <span>luxury</span> at our <br><span>Andaman resort</span>
                                     </h2>
                                     <p class="main-slider__text">Discover pristine beaches, crystal-clear waters, and<br>
                                         exquisite hospitality for a memorable Andaman holiday.</p>
                                     <div class="main-slider__btn-and-review-box">
                                         <div class="main-slider__btn-box">
                                             <a href="{{ route('page.about') }}" class="thm-btn">Discover More</a>
                                         </div>
                                         <div class="main-slider__review-box">
                                             <div class="main-slider__review">
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                             </div>
                                             <div class="main-slider__review-text-box">
                                                 <div class="main-slider__review-count">
                                                     <h3 class="odometer" data-count="2500">00</h3>
                                                     <span>k+</span>
                                                 </div>
                                                 <p class="main-slider__review-text">Reviews</p>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="main-slider__video-link">
                                         <a href="assets/images/backgrounds/WhatsApp Video 2025-12-12 at 1.02.30 PM.mp4"
                                             class="video-popup">
                                             <div class="main-slider__video-icon">
                                                 <span class="fa fa-play"></span>
                                                 <i class="ripple"></i>
                                             </div>
                                         </a>
                                         <h4 class="main-slider__video-title">Watch Video</h4>
                                     </div>
                                    
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="swiper-slide">
                     <div class="main-slider__bg-box">
                         <div class="main-slider__bg"
                             style="background-image: url('{{ asset('assets/images/fwdstandardroom/_DSC0812.jpg') }}');">
                         </div>
                     </div>
                   
                     <div class="container">
                         <div class="row">
                             <div class="col-xl-12">
                                 <div class="main-slider__content">
                                     <h4 class="main-slider__sub-title">Stay in Style</h4>
                                     <h2 class="main-slider__title">Elegant rooms, <span>world</span> <br>
                                         <span>class
                                             service,</span> and <br>
                                         unforgettable views
                                     </h2>
                                     <p class="main-slider__text">Relax in modern rooms, enjoy breathtaking vistas,<br> and
                                         make your Andaman stay extraordinary.</p>
                                     <div class="main-slider__btn-and-review-box">
                                         <div class="main-slider__btn-box">
                                             <a href="{{ route('page.about') }}" class="thm-btn">Discover More</a>
                                         </div>
                                         <div class="main-slider__review-box">
                                             <div class="main-slider__review">
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                             </div>
                                             <div class="main-slider__review-text-box">
                                                 <div class="main-slider__review-count">
                                                     <h3 class="odometer" data-count="2500">00</h3>
                                                     <span>k+</span>
                                                 </div>
                                                 <p class="main-slider__review-text">Reviews</p>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="main-slider__video-link">
                                         <a href="assets/images/backgrounds/WhatsApp Video 2025-12-12 at 1.02.30 PM.mp4"
                                             class="video-popup">
                                             <div class="main-slider__video-icon">
                                                 <span class="fa fa-play"></span>
                                                 <i class="ripple"></i>
                                             </div>
                                         </a>
                                         <h4 class="main-slider__video-title">Watch Video</h4>
                                     </div>
                                   
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="swiper-slide">
                     <div class="main-slider__bg-box">
                         <div class="main-slider__bg"
                             style="background-image: url('{{ asset('assets/images/fwddeluxedoubleroom/_DSC0794.jpg') }}');">
                         </div>
                     </div>
                     <div class="main-slider__shape-1"></div>
                     <div class="main-slider__shape-2"></div>
                     <div class="container">
                         <div class="row">
                             <div class="col-xl-12">
                                 <div class="main-slider__content">
                                     <h4 class="main-slider__sub-title">A Getaway You Deserve</h4>
                                     <h2 class="main-slider__title">Relax, recharge, and <br> enjoy <span>nature's
                                             beauty</span>
                                         <br> in comfort
                                     </h2>
                                     <p class="main-slider__text">Explore unspoiled beaches, tropical landscapes,<br> and
                                         peaceful retreats at Sea Pearl Homestay.</p>
                                     <div class="main-slider__btn-and-review-box">
                                         <div class="main-slider__btn-box">
                                             <a href="{{ route('page.about') }}" class="thm-btn">Discover More</a>
                                         </div>
                                         <div class="main-slider__review-box">
                                             <div class="main-slider__review">
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                                 <span class="fas fa-star"></span>
                                             </div>
                                             <div class="main-slider__review-text-box">
                                                 <div class="main-slider__review-count">
                                                     <h3 class="odometer" data-count="2500">00</h3>
                                                     <span>k+</span>
                                                 </div>
                                                 <p class="main-slider__review-text">Reviews</p>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="main-slider__video-link">
                                         <a href="assets/images/backgrounds/WhatsApp Video 2025-12-12 at 1.02.30 PM.mp4"
                                             class="video-popup">
                                             <div class="main-slider__video-icon">
                                                 <span class="fa fa-play"></span>
                                                 <i class="ripple"></i>
                                             </div>
                                         </a>
                                         <h4 class="main-slider__video-title">Watch Video</h4>
                                     </div>
                                   
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>




             </div>

             <div class="swiper-pagination" id="main-slider-pagination"></div>

         </div>
     </section>
        <!--Main Slider End-->
     <section class="about-one">
         <div class="container">
             <div class="row">
                 <div class="col-xl-6">
                     <div class="about-one__left">

                     </div>
                 </div>
                 <div class="col-xl-6">
                     <div class="about-one__right">
                         <div class="section-title text-left sec-title-animation animation-style2">
                             <div class="section-title__tagline-box">
                                 <span class="section-title__tagline">About Us</span>
                             </div>
                             <h2 class="section-title__title title-animation">Welcome To Our Sea Pearl Homestay In
                                 <span>The City.</span>
                             </h2>
                         </div>
                         <p class="about-one__text">Sea Pearl Homestay is counted amongst the leading travel agencies in
                             Port Blair. We are in the business of serving a good stay for the coming tourists to our
                             islands and get them a better time in these islands. We are offering a wide variety of travel
                             services to tourists all over the world.</p>
                         <div class="about-one__points-box">
                             <ul class="about-one__points-list list-unstyled">
                                 <li>
                                     <div class="icon">
                                         <span class="icon-star"></span>
                                     </div>
                                     <p>350 Best Rooms 5 Star</p>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="icon-thin"></span>
                                     </div>
                                     <p>Double Whirlpool Jacuzzi Tub</p>
                                 </li>
                             </ul>
                             <ul class="about-one__points-list list-unstyled">
                                 <li>
                                     <div class="icon">
                                         <span class="icon-coffee-cup"></span>
                                     </div>
                                     <p>Breakfast each morning</p>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="icon-cheers"></span>
                                     </div>
                                     <p>Wet Bar with Refrigerator</p>
                                 </li>
                             </ul>
                         </div>
                         <div class="about-one__main-tab-box tabs-box">
                             <ul class="tab-buttons list-unstyled">
                                 <li data-tab="#kingroom" class="tab-btn active-btn">
                                     <div class="about-one__main-tab-img">
                                         <div class="about-one__main-tab-tag">
                                             <span>
                                                 Outer View</span>
                                         </div>
                                         <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-1.jpg') }}"
                                             alt="">
                                     </div>
                                 </li>
                                 <li data-tab="#suitsroom" class="tab-btn">
                                     <div class="about-one__main-tab-img">
                                         <div class="about-one__main-tab-tag">
                                             <span>
                                                 Dining Lobby</span>
                                         </div>
                                         <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-2.jpg') }}"
                                             alt="">
                                     </div>
                                 </li>
                                 <li data-tab="#lakeview" class="tab-btn">
                                     <div class="about-one__main-tab-img">
                                         <div class="about-one__main-tab-tag">
                                             <span>Dining Lobby</span>
                                         </div>
                                         <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-3.jpg') }}"
                                             alt="">
                                     </div>
                                 </li>
                                 <li data-tab="#cityview" class="tab-btn">
                                     <div class="about-one__main-tab-img">
                                         <div class="about-one__main-tab-tag">
                                             <span>
                                                 Reception</span>
                                         </div>
                                         <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-4.jpg') }}"
                                             alt="">
                                     </div>
                                 </li>
                                 <li data-tab="#familyroom" class="tab-btn">
                                     <div class="about-one__main-tab-img">
                                         <div class="about-one__main-tab-tag">
                                             <span>
                                                 Reception</span>
                                         </div>
                                         <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-5.jpg') }}"
                                             alt="">
                                     </div>
                                 </li>
                             </ul>
                             <div class="tabs-content">
                                 <div class="tab active-tab" id="kingroom">
                                     <div class="about-one__img-box">
                                         <div class="about-one__img">
                                             <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-1.jpg') }}"
                                                 alt="">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tab" id="suitsroom">
                                     <div class="about-one__img-box">
                                         <div class="about-one__img">
                                             <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-2.jpg') }}"
                                                 alt="">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tab" id="lakeview">
                                     <div class="about-one__img-box">
                                         <div class="about-one__img">
                                             <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-3.jpg') }}"
                                                 alt="">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tab" id="cityview">
                                     <div class="about-one__img-box">
                                         <div class="about-one__img">
                                             <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-4.jpg') }}"
                                                 alt="">
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tab" id="familyroom">
                                     <div class="about-one__img-box">
                                         <div class="about-one__img">
                                             <img src="{{ asset('assets/images/resources/about-one-king-room-img-1-5.jpg') }}"
                                                 alt="">
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <!--About Two End -->
     <!--Offer Two Start -->
     <section class="offer-two">
         <!--<div class="offer-two__bg-color"></div>-->

         <div class="container">
             <div class="section-title text-center sec-title-animation animation-style1">
                 <div class="section-title__tagline-box">
                     <span class="section-title__tagline">Exclusive Offers</span>
                 </div>

                 <h2 class="section-title__title title-animation">
                     Special Deals Just for <span>You</span>
                 </h2>
             </div>

             <div class="row g-4">

                 <!-- Offer 1 -->
                 <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                     <div class="offer-two__single1 offer-image-card">
                         <img src="assets/images/offer/offer1.png" alt="Special Offer" class="img-fluid w-100">
                     </div>
                 </div>

                 <!-- Offer 2 -->
                 <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                     <div class="offer-two__single1 offer-image-card">
                         <img src="assets/images/offer/offer1.png" alt="Special Offer" class="img-fluid w-100">
                     </div>
                 </div>

                 <!-- Offer 3 -->
                 <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                     <div class="offer-two__single1 offer-image-card">
                         <img src="assets/images/offer/offer1.png" alt="Special Offer" class="img-fluid w-100">
                     </div>
                 </div>

             </div>
         </div>
     </section>
    
     <!-- ROOMS SECTION START -->
     <section class="rooms-section mb-5">

         <div class="container px-lg-5 px-3">

             <!-- Heading -->
             <div class="row align-items-center mb-5">

                 <div class="col-lg-8">
                     <div class="section-eyebrow">
                         SEA PEARL HOME STAY
                         <span class="section-line"></span>
                     </div>

                     <h2 class="rooms-title">
                         Our Rooms & <span>Suites</span>
                     </h2>

                     <p class="rooms-subtitle">
                         Comfortable stays with modern amenities and warm hospitality.<br>
                         Choose the perfect room for your stay.
                     </p>
                 </div>

                 <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                     <a href="{{ route('page.rooms') }}" class="view-all-btn">
                         <i class="bi bi-grid"></i>
                         View All Rooms
                     </a>
                 </div>

             </div>


             <!-- Room Cards -->
             <div class="row g-4">

                 <!-- ROOM 1: Deluxe Family Room -->
                 <div class="col-lg-4 col-md-6">
                     <div class="room-card">

                         <div class="room-image">
                             <img src="{{ asset('assets/images/resources/_DSC0697.JPG') }}" alt="Deluxe Family Room">

                             <div class="offer-badge">20% OFF</div>

                             <div class="room-quick-features">
                                 <div class="quick-icon">
                                     <i class="bi bi-wifi"></i>
                                 </div>
                                 <div class="quick-icon">
                                     <i class="bi bi-tv"></i>
                                 </div>
                                 <div class="quick-icon">
                                     <i class="bi bi-cup-hot"></i>
                                 </div>
                             </div>

                             <div class="price-box">
                                 <span class="old-price">₹3125</span>
                                 <span class="new-price">₹2500</span>
                                 <span class="price-night">/ night</span>
                             </div>
                         </div>

                         <div class="room-card-body">

                             <div class="room-heading-wrap">
                                 <div class="room-main-icon">
                                     <i class="bi bi-people"></i>
                                 </div>

                                 <div>
                                     <h3 class="room-name">Deluxe Family Room</h3>
                                     <p class="room-description">
                                         Spacious room perfect for families and a comfortable stay.
                                     </p>
                                 </div>
                             </div>

                             <div class="room-meta d-flex justify-content-between">
                                 <div class="meta-item">
                                     <i class="bi bi-aspect-ratio"></i>
                                     <span>35 Sq.M</span>
                                 </div>

                                 <div class="meta-item">
                                     <i class="bi bi-person"></i>
                                     <span>3 Adults</span>
                                 </div>
                                 <div class="meta-item">
                                     <span class="icon-bed"></span>
                                     <span>1 King Bed</span>
                                 </div>
                             </div>

                             <a href="{{ route('page.roomdetails', 'family-room') }}?room=Deluxe Family Room"
                                 class="details-btn">
                                 View Details
                                 <span><i class="bi bi-arrow-right"></i></span>
                             </a>

                         </div>

                     </div>
                 </div>


                 <!-- ROOM 2: Deluxe Double Room -->
                 <div class="col-lg-4 col-md-6">
                     <div class="room-card">

                         <div class="room-image">
                             <img src="{{ asset('assets/images/fwddeluxedoubleroom/_DSC0794.jpg') }}"
                                 alt="Deluxe Double Room">

                             <div class="offer-badge">20% OFF</div>

                             <div class="room-quick-features">
                                 <div class="quick-icon">
                                     <i class="bi bi-wifi"></i>
                                 </div>
                                 <div class="quick-icon">
                                     <i class="bi bi-tv"></i>
                                 </div>
                                 <div class="quick-icon">
                                     <i class="bi bi-cup-hot"></i>
                                 </div>
                             </div>

                             <div class="price-box">
                                 <span class="old-price">₹2000</span>
                                 <span class="new-price">₹1600</span>
                                 <span class="price-night">/ night</span>
                             </div>
                         </div>

                         <div class="room-card-body">

                             <div class="room-heading-wrap">
                                 <div class="room-main-icon">
                                     <i class="bi bi-people"></i>
                                 </div>

                                 <div>
                                     <h3 class="room-name">Deluxe Double Room</h3>
                                     <p class="room-description">
                                         Ideal for couples or two guests seeking extra comfort.
                                     </p>
                                 </div>
                             </div>

                             <div class="room-meta d-flex justify-content-between">
                                 <div class="meta-item">
                                     <i class="bi bi-aspect-ratio"></i>
                                     <span>35 Sq.M</span>
                                 </div>

                                 <div class="meta-item">
                                     <i class="bi bi-person"></i>
                                     <span>3 Adults</span>
                                 </div>
                                 <div class="meta-item">
                                     <span class="icon-bed"></span>
                                     <span>1 King Bed</span>
                                 </div>
                             </div>

                             <a href="{{ route('page.roomdetails', 'deluxe-double-room') }}?room=Deluxe Double Room"
                                 class="details-btn">
                                 View Details
                                 <span><i class="bi bi-arrow-right"></i></span>
                             </a>

                         </div>

                     </div>
                 </div>


                 <!-- ROOM 3: Standard Room -->
                 <div class="col-lg-4 col-md-6">
                     <div class="room-card">

                         <div class="room-image">
                             <img src="{{ asset('assets/images/fwdstandardroom/_DSC0812.jpg') }}" alt="Standard Room">

                             <div class="offer-badge">17% OFF</div>

                             <div class="room-quick-features">
                                 <div class="quick-icon">
                                     <i class="bi bi-wifi"></i>
                                 </div>
                                 <div class="quick-icon">
                                     <i class="bi bi-tv"></i>
                                 </div>
                                 <div class="quick-icon">
                                     <i class="bi bi-cup-hot"></i>
                                 </div>
                             </div>

                             <div class="price-box">
                                 <span class="old-price">₹1800</span>
                                 <span class="new-price">₹1500</span>
                                 <span class="price-night">/ night</span>
                             </div>
                         </div>

                         <div class="room-card-body">

                             <div class="room-heading-wrap">
                                 <div class="room-main-icon">
                                     <i class="bi bi-people"></i>
                                 </div>

                                 <div>
                                     <h3 class="room-name">Standard Room</h3>
                                     <p class="room-description">
                                         A cozy and comfortable room for a relaxing stay.
                                     </p>
                                 </div>
                             </div>

                             <div class="room-meta d-flex justify-content-between">
                                 <div class="meta-item">
                                     <i class="bi bi-aspect-ratio"></i>
                                     <span>33 Sq.M</span>
                                 </div>

                                 <div class="meta-item">
                                     <i class="bi bi-person"></i>
                                     <span>3 Adults</span>
                                 </div>
                                 <div class="meta-item">
                                     <span class="icon-bed"></span>
                                     <span>1 King Bed</span>
                                 </div>
                             </div>

                             <a href="{{ route('page.roomdetails', 'standar-room') }}?room=Standard Room"
                                 class="details-btn">
                                 View Details
                                 <span><i class="bi bi-arrow-right"></i></span>
                             </a>

                         </div>

                     </div>
                 </div>

             </div>

         </div>

     </section>
     <!-- ROOMS SECTION END -->
   
     <!--Services One Start -->
     <section class="services-one">
         <div class="services-one__bg-color wow fadeInUp" data-wow-delay="300ms"></div>
         <div class="container">

             <div class="our-rooms__top">
                 <div class="our-rooms__top-left">
                     <div class="section-title text-left sec-title-animation animation-style2">
                         <div class="section-title__tagline-box">
                             <span class="section-title__tagline">Activities</span>
                         </div>
                         <h2 class="section-title__title title-animation">Our <span>Activities</span>
                         </h2>
                     </div>
                 </div>
                 <div class="our-rooms__top-right">
                     <div class="our-rooms__btn-box">
                         <a href="{{ route('page.activity') }}" class="thm-btn">View All Activity</a>
                     </div>
                 </div>
             </div>
             <div class="services-one__carousel swiper-container">
                 <div class="swiper-wrapper">
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">

                             <div class="services-one__img-box" style="position: relative;">

                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                    background: linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     SCUBA DIVING
                                 </div>

                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/scuba-diving (1).jpg') }}" alt=""
                                         style="width:100%; border-radius:10px;">
                                 </div>

                             </div>

                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-ship" style="font-size:20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Boat Dive</h3>

                                 <p class="services-one__text">
                                     Untouched corals filled with colorful fish.
                                 </p>
                                 <h3 class="room-details__price"> <span>₹,5500 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Boat%20Dive" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>

                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                   background: linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     SCUBA DIVING
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/underwater-portrait-scuba-diver-exploring-sea-world.png') }}"
                                         alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-water" style="font-size:20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Shore Dive</h3>
                                 <p class="services-one__text">
                                     Alive corals create a stunning underwater scene.
                                 </p>

                                 <h3 class="room-details__price"> <span>₹,3500 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Shore%20Dive" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                    background: linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/semi.png') }}" alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-anchor" style="font-size:20px; color:#B98432;"></i>
                                 </div>

                                 <h3 class="services-one__title">Semi Submarine</h3>
                                 <p class="services-one__text">
                                     Explore pristine waters and stunning mangroves.
                                 </p>

                                 <h3 class="room-details__price"> <span>₹,3500 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Semi%20Submarine" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                   background: linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/scuba-diving3.jpg') }}" alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-shoe-prints" style="font-size: 20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Sea Walk</h3>
                                 <p class="services-one__text">
                                     Experience the uniqueness of Andaman Sea Walk
                                 </p>

                                 <h3 class="room-details__price"> <span>₹,3800 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Sea%20Walk" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                    background: linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/closeup-man-parachuting-near-ground-with-red-parachute-daylight.png') }}"
                                         alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-wind" style="font-size: 20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Parasailing</h3>
                                 <p class="services-one__text">
                                     Soar high above the sea with breathtaking views.
                                 </p>

                                 <h3 class="room-details__price"> <span>₹,3500 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Parasailing" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                   background:linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/snorkeling-123882.jpg') }}"
                                         alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-motorcycle" style="font-size:20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Sea Scooter</h3>
                                 <p class="services-one__text">
                                     Trek through scenic trails and embrace nature.
                                 </p>

                                 <h3 class="room-details__price"> <span>₹,4500 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Sea%20Scooter" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!-- ðŸ”¥ Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                  background:linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/jet-skiing-123888.png') }}"
                                         alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-water" style="font-size:20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Jet Ski</h3>
                                 <p class="services-one__text">
                                     Waves and sea create a grand experience.
                                 </p>

                                 <h3 class="room-details__price"> <span>₹,800 </span>/Person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Jet%20Ski" class="thm-btn"
                                         target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">
                                 <!--Heading overlay -->
                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                   background:linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/trekking.jpg') }}" alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-umbrella-beach" style="font-size:20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Rides Banana, Sofa, Bumper</h3>
                                 <p class="services-one__text">
                                     Trek through scenic trails and embrace nature.
                                 </p>

                                 <h3 class="room-details__price"> <span>Any Ride: </span>(price not given)</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Rides%20(Banana, Sofa, Bumper etc.)"
                                         class="thm-btn" target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                     <!--Services One Single Start-->
                     <div class="swiper-slide">
                         <div class="services-one__single" style="position: relative;">
                             <div class="services-one__img-box" style="position: relative;">

                                 <div class="services-heading-overlay"
                                     style="
                position: absolute;
                top: 15px;
                left: 15px;
                   background:linear-gradient(135deg, var(--gold-dark), #c9953f80);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                     ELEPHANT BEACH ACTIVITIES
                                 </div>
                                 <div class="services-one__img">
                                     <img src="{{ asset('assets/images/services/dolphin-glass-bottom-bota-123883.jpg') }}"
                                         alt="">
                                 </div>
                             </div>
                             <div class="services-one__content">
                                 <div class="services-one__icon">
                                     <i class="fas fa-fish" style="font-size:20px; color:#B98432;"></i>
                                 </div>
                                 <h3 class="services-one__title">Dolphin Glass Boat</h3>
                                 <p class="services-one__text">
                                     Explore Andamanâ€™s underwater beauty, dry feet.
                                 </p>

                                 <h3 class="room-details__price"> <span>Price: </span>3500/person</h3>

                                 <div class="services-one__btn-box">
                                     <a href="https://wa.me/+919933272874?text=book%20Dolphin%20Glass%20 Boat"
                                         class="thm-btn" target="_blank">
                                         Book Now
                                     </a>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!--Services One Single End-->
                 </div>
             </div>
         </div>
     </section>
     <!--Services One End -->



        <!--Offer Section Start-->

     <section class="gallery-two">
         <div class="gallery-two__shape-1"></div>
         <div class="container">
             <div class="section-title text-center sec-title-animation animation-style1">
                 <div class="section-title__tagline-box">
                     <span class="section-title__tagline">Special Offers</span>
                 </div>
                 <h2 class="section-title__title title-animation">Deals crafted for every<br>season
                     <span>book & save</span>
                 </h2>
             </div>
             <ul class="gallery-filter style1 post-filter has-dynamic-filters-counter list-unstyled">
                 <li class="active" onclick="offerFilterSwitch(this,'summer')"><span class="filter-text">Summer
                         Special</span></li>
                 <li onclick="offerFilterSwitch(this,'festive')"><span class="filter-text">Festive Offer</span></li>
                 <li onclick="offerFilterSwitch(this,'honeymoon')"><span class="filter-text">Honeymoon Package</span></li>
                 <li onclick="offerFilterSwitch(this,'earlybird')"><span class="filter-text last-pd-none">Early Bird
                         Deal</span></li>
             </ul>
             <div class="row filter-layout">
                 <!--Offer Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6 filter-item summer">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg') }}"
                                 alt="Summer Special Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6 filter-item summer">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg') }}"
                                 alt="Summer Special Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6 filter-item summer">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg') }}"
                                 alt="Summer Special Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6 filter-item summer">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg') }}"
                                 alt="Summer Special Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->

                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item festive">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/ceb3d254d19cb2b879fe9d98b06ddc3e.png') }}"
                                 alt="Festive Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item festive">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg') }}"
                                 alt="Festive Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item festive">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg') }}"
                                 alt="Festive Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item festive">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg') }}"
                                 alt="Festive Offer">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->

                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item honeymoon">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg') }}"
                                 alt="Honeymoon Package">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item honeymoon">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg') }}"
                                 alt="Honeymoon Package">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item honeymoon">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/ceb3d254d19cb2b879fe9d98b06ddc3e.png') }}"
                                 alt="Honeymoon Package">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item honeymoon">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg') }}"
                                 alt="Honeymoon Package">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->

                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item earlybird">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg') }}"
                                 alt="Early Bird Deal">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item earlybird">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg') }}"
                                 alt="Early Bird Deal">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item earlybird">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg') }}"
                                 alt="Early Bird Deal">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
                 <!--Offer Single Start-->
                 <div style="display:none;" class="col-xl-3 col-lg-6 col-md-6 filter-item earlybird">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg') }}"
                                 alt="Early Bird Deal">
                         </div>
                     </div>
                 </div>
                 <!--Offer Single End-->
             </div>
         </div>
     </section>

     <script>
         function offerFilterSwitch(el, tab) {
             var items = document.querySelectorAll('.filter-item');
             items.forEach(function(item) {
                 item.style.display = item.classList.contains(tab) ? '' : 'none';
             });
             var tabs = el.parentElement.querySelectorAll('li');
             tabs.forEach(function(t) {
                 t.classList.remove('active');
             });
             el.classList.add('active');
         }
     </script>
     <!--Gallery Two End-->

    
     <!--Testimonial One End-->
     <section class="testimonial-one">
         <div class="container">
             <div class="testimonial-one__wrap">

                 {{-- <div class="testimonial-one__carousel swiper-container"> --}}
                 <script src="https://elfsightcdn.com/platform.js" async></script>
                 <div class="elfsight-app-26889aa7-9325-4967-8938-ca641386c036" data-elfsight-app-lazy></div>
                 {{-- </div> --}}

             </div>
         </div>
     </section>


    

     <!--Blog Page Start-->
     <section class="blog-page blog-page-three">
         <div class="container">
             <div class="our-rooms__top">
                 <div class="our-rooms__top-left">
                     <div class="section-title text-left sec-title-animation animation-style2">
                         <div class="section-title__tagline-box">
                             <span class="section-title__tagline">Blogs</span>
                         </div>
                         <h2 class="section-title__title title-animation">Our <span>Blogs</span>
                         </h2>
                     </div>
                 </div>
                 <div class="our-rooms__top-right">
                     <div class="our-rooms__btn-box">
                         <a href="{{ route('page.activity') }}" class="thm-btn">View All Activity</a>
                     </div>
                 </div>
             </div>

             <div class="row">
                 <!--Blog Three Single Start-->
                 <div class="col-xl-4 col-lg-4 col-md-6">
                     <div class="blog-three__single">
                         <div class="blog-three__img-box">
                             <div class="blog-three__img">
                                 <img src="assets/images/blog/blog-3-1.jpg" alt="">
                             </div>
                             <div class="blog-three__date">
                                 <p>15 <span>Jun</span></p>
                             </div>
                         </div>
                         <div class="blog-three__content">
                             <ul class="blog-three__list list-unstyled">
                                 <li>
                                     <div class="icon">
                                         <span class="icon-user"></span>
                                     </div>
                                     <p>adam Smith</p>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="far fa-comments"></span>
                                     </div>
                                     <p>01 comment</p>
                                 </li>
                             </ul>
                             <h3 class="blog-three__title"><a href="blog-details.html">relaxing & travel in our
                                     hotel</a></h3>
                             <div class="blog-three__read-more">
                                 <a href="{{ route('page.blogDetails') }}">read more<span
                                         class="icon-right-arrow"></span></a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Blog Three Single End-->
                 <div class="col-xl-4 col-lg-4 col-md-6">
                     <div class="blog-three__single">
                         <div class="blog-three__img-box">
                             <div class="blog-three__img">
                                 <img src="assets/images/blog/blog-3-2.jpg" alt="">
                             </div>
                             <div class="blog-three__date">
                                 <p>22 <span>Feb</span></p>
                             </div>
                         </div>
                         <div class="blog-three__content">
                             <ul class="blog-three__list list-unstyled">
                                 <li>
                                     <div class="icon">
                                         <span class="icon-user"></span>
                                     </div>
                                     <p>adam Smith</p>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="far fa-comments"></span>
                                     </div>
                                     <p>01 comment</p>
                                 </li>
                             </ul>
                             <h3 class="blog-three__title"><a href="blog-details.html">Enjoy your holidays</a></h3>
                             <div class="blog-three__read-more">
                                 <a href="{{ route('page.blogDetails') }}">read more<span
                                         class="icon-right-arrow"></span></a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Blog Three Single End-->
                 <div class="col-xl-4 col-lg-4 col-md-6">
                     <div class="blog-three__single">
                         <div class="blog-three__img-box">
                             <div class="blog-three__img">
                                 <img src="assets/images/blog/blog-3-3.jpg" alt="">
                             </div>
                             <div class="blog-three__date">
                                 <p>05 <span>Mar</span></p>
                             </div>
                         </div>
                         <div class="blog-three__content">
                             <ul class="blog-three__list list-unstyled">
                                 <li>
                                     <div class="icon">
                                         <span class="icon-user"></span>
                                     </div>
                                     <p>adam Smith</p>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="far fa-comments"></span>
                                     </div>
                                     <p>01 comment</p>
                                 </li>
                             </ul>
                             <h3 class="blog-three__title"><a href="blog-details.html">Beautiful appointed suites</a>
                             </h3>
                             <div class="blog-three__read-more">
                                 <a href="{{ route('page.blogDetails') }}">read more<span
                                         class="icon-right-arrow"></span></a>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!--Blog Three Single End-->
             </div>
         </div>
     </section>
 @endsection
 @section('js')
 @endsection
