 @extends('frontend.includes.layout')

 @section('css')
     <style>
         /* ================= HERO BANNER ================= */
         .sp-about-hero {
             position: relative;
             min-height: 480px;
             display: flex;
             align-items: center;
             background-size: cover;
             background-position: center;
             overflow: hidden;
         }

         .sp-about-hero::before {
             content: "";
             position: absolute;
             inset: 0;
             background: linear-gradient(90deg, rgba(15, 17, 20, .72) 0%, rgba(15, 17, 20, .3) 55%, rgba(15, 17, 20, 0) 85%);
         }

         .sp-about-hero__content {
             position: relative;
             z-index: 2;
             padding: 0 8%;
             max-width: 620px;
         }

         .sp-about-hero .sp-section-label {
             color: var(--gold);
         }

         .sp-about-hero h1 {
             color: #fff;
             font-family: var(--hotelux-font-two);
             font-size: 44px;
             font-weight: 600;
             line-height: 1.2;
             margin: 8px 0 16px;
         }

         .sp-about-hero p {
             color: #e7e4dd;
             font-family: var(--hotelux-font);
             font-size: 15px;
             line-height: 1.7;
             max-width: 460px;
             margin-bottom: 26px;
         }

         @media (max-width: 767px) {
             .sp-about-hero {
                 min-height: 400px;
             }

             .sp-about-hero h1 {
                 font-size: 30px;
             }
         }




         /* ================= OUR STORY ================= */

         .sp-our-story {
             background: var(--cream);
             overflow: hidden;
         }

         .sp-story-image {
             height: 100%;
             min-height: 430px;
             overflow: hidden;
         }

         .sp-story-image img {
             width: 100%;
             height: 100%;
             min-height: 430px;
             object-fit: cover;
             display: block;
             transition: .5s ease;
         }

         .sp-story-image:hover img {
             transform: scale(1.03);
         }

         .sp-story-content {
             height: 100%;
             padding: 65px 8%;
             display: flex;
             flex-direction: column;
             justify-content: center;
         }

         .sp-section-label {
             color: var(--gold);
             font-family: var(--hotelux-font);
             font-size: 12px;
             font-weight: 600;
             letter-spacing: 1.5px;
             text-transform: uppercase;
             margin-bottom: 10px;
         }

         .sp-story-content h2 {
             color: var(--text-dark);
             font-family: var(--hotelux-font-two);
             font-size: 38px;
             line-height: 1.15;
             font-weight: 500;
             margin: 0;
         }

         .sp-gold-line {
             width: 45px;
             height: 2px;
             background: var(--gold);
             margin: 20px 0 24px;
         }

         .sp-story-content p {
             max-width: 570px;
             color: var(--text-light);
             font-family: var(--hotelux-font);
             /*font-size: 14px;*/
             line-height: 1.8;
             margin-bottom: 15px;
             text-align: justify;
         }

         .sp-story-features {
             display: flex;
             align-items: center;
             gap: 14px;
             margin-top: 20px;
             flex-wrap: wrap;
         }

         .sp-story-feature {
             display: flex;
             align-items: center;
             gap: 8px;
         }

         .sp-feature-icon {
             color: var(--gold);
             font-size: 21px;
         }

         .sp-story-feature span {
             color: var(--text-dark);
             font-family: var(--hotelux-font);
             font-size: 13px;
             font-weight: 600;
         }

         .sp-feature-dot {
             color: var(--gold);
             font-size: 18px;
         }


         /* Tablet */

         @media (max-width: 991px) {

             .sp-story-image,
             .sp-story-image img {
                 min-height: 380px;
             }

             .sp-story-content {
                 padding: 50px 7%;
             }

             .sp-story-content h2 {
                 font-size: 32px;
             }
         }


         /* Mobile */

         @media (max-width: 767px) {

             .sp-story-image,
             .sp-story-image img {
                 height: 300px;
                 min-height: 300px;
             }

             .sp-story-content {
                 padding: 40px 25px;
             }

             .sp-story-content h2 {
                 font-size: 29px;
             }

             .sp-story-content p {
                 font-size: 13px;
                 line-height: 1.7;
             }

             .sp-feature-dot {
                 display: none;
             }
         }



         /* ==========================================
           WHY CHOOSE SEA PEARL
        ========================================== */

         .sp-why-choose {
             background: var(--white);
             padding: 75px 0 80px;
         }


         /* Heading */

         .sp-why-heading {
             margin-bottom: 38px;
         }

         .sp-why-heading .sp-section-label {
             margin-bottom: 9px;
         }

         .sp-why-heading h2 {
             margin: 0;

             color: var(--text-dark);
             font-family: var(--hotelux-font-two);
             font-size: 31px;
             line-height: 1.25;
             font-weight: 500;
         }


         /* Small Gold Line */




         /* ==========================================
           CARDS
        ========================================== */

         .sp-why-card {
             height: 100%;

             background: var(--white);

             border: 1px solid var(--gold);
             ;

             border-radius: 6px;

             padding: 28px 20px 25px;

             text-align: center;

             box-shadow: 0 5px 20px rgba(25, 22, 40, 0.05);

             transition: all .35s ease;
         }


         /* Hover */

         .sp-why-card:hover {
             transform: translateY(-6px);

             border-color: rgba(185, 132, 50, .25);

             box-shadow: 0 12px 30px rgba(25, 22, 40, 0.09);
         }


         /* ==========================================
           ICON
        ========================================== */

         .sp-why-icon {
             width: 58px;
             height: 58px;

             margin: 0 auto 15px;

             display: flex;
             align-items: center;
             justify-content: center;

             color: var(--gold);

             font-size: 34px;

             transition: .3s ease;
             border: 2px solid var(--gold);
             border-radius: 100%;
         }

         .sp-why-card:hover .sp-why-icon {
             transform: translateY(-3px);
         }


         /* ==========================================
           TITLE
        ========================================== */

         .sp-why-card h3 {
             margin: 0 0 10px;

             color: var(--text-dark);

             font-family: var(--hotelux-font-two);

             font-size: 17px;
             line-height: 1.3;

             font-weight: 500;
         }


         /* ==========================================
           DESCRIPTION
        ========================================== */

         .sp-why-card p {
             margin: 0;

             color: var(--text-light);

             font-family: var(--hotelux-font);

             font-size: 14px;
             line-height: 1.65;
         }


         /* ==========================================
           TABLET
        ========================================== */

         @media (max-width: 991px) {

             .sp-why-choose {
                 padding: 60px 0;
             }

             .sp-why-heading h2 {
                 font-size: 29px;
             }

             .sp-why-card {
                 padding: 25px 20px;
             }
         }


         /* ==========================================
           MOBILE
        ========================================== */

         @media (max-width: 767px) {

             .sp-why-choose {
                 padding: 50px 0 55px;
             }

             .sp-why-heading {
                 margin-bottom: 30px;
             }

             .sp-why-heading h2 {
                 font-size: 26px;
             }

             .sp-why-card {
                 padding: 25px 18px;
             }

             .sp-why-icon {
                 width: 52px;
                 height: 52px;
                 font-size: 30px;
             }
         }


         /* Small Mobile */

         @media (max-width: 480px) {

             .sp-why-heading h2 {
                 font-size: 24px;
             }

             .sp-why-card h3 {
                 font-size: 16px;
             }

             .sp-why-card p {
                 font-size: 12px;
             }
         }


         .sp-partners {
             background: var(--text-dark);
             padding: 70px 0 65px;
             position: relative;
             overflow: hidden;
         }

         .sp-partners .sp-section-label {
             color: var(--gold);
             text-align: center;
             display: block;
         }

         .sp-partners h2 {
             color: #fff;
             font-family: var(--hotelux-font-two);
             font-size: 32px;
             font-weight: 500;
             text-align: center;
             margin: 8px 0 10px;
         }

         .sp-partners h2 span {
             color: var(--gold);
         }

         .sp-partners__sub {
             font-family: var(--hotelux-font);
             font-size: 14px;
             color: #c9c4bb;
             text-align: center;
             max-width: 540px;
             margin: 0 auto 40px;
             line-height: 1.7;
         }

         .sp-partner-card {
             background: #fff;
             border-radius: 10px;
             padding: 24px 18px;
             display: flex;
             align-items: center;
             justify-content: center;
             height: 92px;
             margin: 0 10px;
             box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
         }

         .sp-partner-card img {
             max-height: 40px;
             max-width: 85%;
             object-fit: contain;
         }

         .sp-partners-nav {
             display: flex;
             justify-content: center;
             gap: 12px;
             margin-top: 28px;
         }

         .sp-partners-nav button {
             width: 38px;
             height: 38px;
             border-radius: 50%;
             border: 1px solid rgba(255, 255, 255, .3);
             background: transparent;
             color: #fff;
             display: flex;
             align-items: center;
             justify-content: center;
             cursor: pointer;
             transition: .3s;
         }

         .sp-partners-nav button:hover {
             background: var(--gold);
             border-color: var(--gold);
         }

         @media (max-width: 767px) {
             .sp-partners {
                 padding: 50px 0;
             }

             .sp-partners h2 {
                 font-size: 26px;
             }
         }
     </style>
 @endsection
 @section('content')
     <!-- ================= HERO BANNER ================= -->
     <section class="sp-about-hero"
         style="background-image: url('{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg') }}');">
         <div class="sp-about-hero__content">
             <span class="sp-section-label">About Sea Pearl Homestay</span>
             <h1>Your Home Away From Home in Andaman</h1>
             <p>A comfortable stay, warm hospitality and local travel assistance — everything you need for a memorable
                 Andaman experience.</p>
             <a href="{{ route('page.rooms') }}" class="thm-btn">Explore Our Stay</a>
         </div>
     </section>
     <!-- ================= END HERO BANNER ================= -->




     <!--Page Header Start-->
     <!--<section class="page-header">-->
     <!--    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">-->
     <!--    </div>-->
     <!--    <div class="container">-->
     <!--        <div class="page-header__inner">-->
     <!--            <h3>About</h3>-->
     <!--            <div class="thm-breadcrumb__inner">-->
     <!--                <ul class="thm-breadcrumb list-unstyled">-->
     <!--                    <li><a href="index.html">Home</a></li>-->
     <!--                    <li><span class="fas fa-angle-right"></span></li>-->
     <!--                    <li>About</li>-->
     <!--                </ul>-->
     <!--            </div>-->
     <!--        </div>-->
     <!--    </div>-->
     <!--</section>-->
     <!--Page Header End-->

     <!--About One Start -->
     <!--About Three Start -->
     <section class="about-three">
         <div class="about-three__bg-color"></div>
         <div class="container">
             <div class="row">
                 <div class="col-xl-6">
                     <div class="about-three__left">
                         <div class="section-title text-left sec-title-animation animation-style2">
                             <div class="section-title__tagline-box">
                                 <span class="section-title__tagline">ABOUT US</span>
                             </div>
                             <h2 class="section-title__title title-animation">Welcome To Our Sea Pearl Homestay In
                                 <span>The City.</span>
                             </h2>
                         </div>
                         <p class="about-three__text">Sea Pearl Homestay is counted amongst the leading travel agencies in
                             Port Blair. We are in the business of serving a good stay for the coming tourists to our
                             islands and get them a better time in these islands. We are offering a wide variety of travel
                             services to tourists all over the world.</p>

                         <p class="about-three__text">Sea Pearl Homestay is counted amongst the leading travel agencies in
                             Port Blair. We are in the business of serving a good stay for the coming tourists to our
                             islands and get them a better time in these islands. We are offering a wide variety of travel
                             services to tourists all over the world.</p>
                         <!--<ul class="about-three__points-box list-unstyled">-->
                         <!--    <li>-->
                         <!--        <div class="icon">-->
                         <!--            <span class="icon-24-7"></span>-->
                         <!--        </div>-->
                         <!--        <div class="content">-->
                         <!--            <h3>Sea Pearl Homestay & Hospitality That Never Sleeps  </h3>-->
                         <!--            <p>Enjoy the comfort of knowing our 24/7 front desk and concierge are always ready to assist—whether it’s midnight check‑ins, local guidance, or personalized travel arrangements.</p>-->
                         <!--        </div>-->
                         <!--    </li>-->
                         <!--    <li>-->
                         <!--        <div class="icon">-->
                         <!--            <span class="icon-relax"></span>-->
                         <!--        </div>-->
                         <!--        <div class="content">-->
                         <!--            <h3>Luxury Within Reach, Anytime</h3>-->
                         <!--            <p>At Sea Pearl Homestay, timeless hospitality meets modern convenience. Our concierge is your personal gateway to effortless stays, island tours, and insider recommendations.</p>-->
                         <!--        </div>-->
                         <!--    </li>-->
                         <!--</ul>-->

                     </div>
                 </div>
                 <div class="col-xl-6">
                     <div class="about-three__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                         <div class="about-three__img-box">
                             <div class="about-three__img">
                                 <img src="assets/images/resources/about1.png" alt="">
                             </div>
                             <div class="about-three__img-2">
                                 <img src="assets/images/resources/about2.png" alt="">
                             </div>
                             <div class="about-three__experience">
                                 <div class="about-three__experience-count-box">
                                     <h3 class="odometer" data-count="25">00</h3>
                                     <span>+</span>
                                 </div>
                                 <p class="about-three__experience-count-text">Years of<br> Experience</p>
                             </div>
                             <div class="about-two__shape-1 float-bob-y">
                                 <img src="assets/images/shapes/about-two-shape-1.png" alt="">
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <!--About Three End -->
     <!--About One End -->



     <!--Sliding Text Start-->
     <section class="sliding-text pt-0">
         <div class="sliding-text__inner">
             <div class="sliding-text__bg" style="background-image: url(assets/images/backgrounds/sliding-text-bg.jpg);">
             </div>
             <ul class="sliding-text__list marquee_mode-1 list-unstyled">
                 <li>
                     <div class="icon">
                         <span class="icon-star"></span>
                     </div>
                     <p>Double Deluxe Room</p>
                 </li>

                 <li>
                     <div class="icon">
                         <span class="icon-star"></span>
                     </div>
                     <p>Family Room</p>
                 </li>
                 <li>
                     <div class="icon">
                         <span class="icon-star"></span>
                     </div>
                     <p>Standard Room</p>
                 </li>
                 <li>
                     <div class="icon">
                         <span class="icon-star"></span>
                     </div>
                     <p>Double Deluxe Room</p>
                 </li>
                 <li>
                     <div class="icon">
                         <span class="icon-star"></span>
                     </div>
                     <p>Family Room</p>
                 </li>
                 <li>
                     <div class="icon">
                         <span class="icon-star"></span>
                     </div>
                     <p>Standard Room</p>
                 </li>
             </ul>
         </div>
     </section>
     <!--Sliding Text End-->

     <!--- OUR STORY SECTION START-->

     <section class="sp-our-story">
         <div class="container-fluid px-0">
             <div class="row g-0 align-items-stretch">

                 <!-- Image -->
                 <div class="col-lg-6">
                     <div class="sp-story-image">
                         <img src="assets/images/resources/about1.png" alt="">
                     </div>
                 </div>

                 <!-- Content -->
                 <div class="col-lg-6">
                     <div class="sp-story-content">

                         <span class="sp-section-label">
                             Our Story
                         </span>

                         <h2>
                             A Journey Built Around
                             <br>
                             Comfort, Care &amp; Andaman
                         </h2>

                         <div class="sp-gold-line"></div>

                         <p>
                             Sea Pearl Homestay started with a simple idea —
                             to create a home-like experience for travellers in
                             Andaman. What began as a passion for hospitality has
                             grown into a place where guests can relax, explore
                             and feel truly at home.
                         </p>

                         <p>
                             With a focus on comfort, personalised service and
                             local support, we aim to make your Andaman journey
                             easier, more enjoyable and unforgettable.

                         </p>
                         <p>Sea Pearl Homestay started with a simple idea — to create a home-like experience for travellers
                             in Andaman. What began as a passion for hospitality has grown into a place where guests can
                             relax, explore and feel truly at home.

                             With a focus on comfort, personalised service and local support, we aim to make your Andaman
                             journey easier, more enjoyable and unforgettable.</p>

                         <div class="sp-story-features">

                             <div class="sp-story-feature">
                                 <div class="sp-feature-icon">
                                     <i class="bi bi-flower1"></i>
                                 </div>
                                 <span>Comfort</span>
                             </div>

                             <div class="sp-feature-dot">•</div>

                             <div class="sp-story-feature">
                                 <div class="sp-feature-icon">
                                     <i class="bi bi-heart"></i>
                                 </div>
                                 <span>Hospitality</span>
                             </div>

                             <div class="sp-feature-dot">•</div>

                             <div class="sp-story-feature">
                                 <div class="sp-feature-icon">
                                     <i class="bi bi-geo-alt"></i>
                                 </div>
                                 <span>Local Support</span>
                             </div>

                         </div>

                     </div>
                 </div>

             </div>
         </div>
     </section>

     <!-- OUR STORY SECTION END-->

     <!-- ================= WHY CHOOSE US ================= -->
     <section class="sp-why-choose">
         <div class="container">

             <!-- Section Heading -->
             <div class="sp-why-heading text-center">

                 <span class="sp-section-label">
                     WHY CHOOSE SEA PEARL HOMESTAY
                 </span>

                 <h2>
                     More Than a Stay — We Make Your Journey Better
                 </h2>



             </div>


             <!-- Features -->
             <div class="row g-3 justify-content-center">

                 <!-- Card 1 -->
                 <div class="col-lg col-md-6">
                     <div class="sp-why-card">

                         <div class="sp-why-icon">
                             <i class="bi bi-house-heart"></i>
                         </div>

                         <h3>Comfortable Stay</h3>

                         <p>
                             Well-maintained rooms with modern amenities
                             designed for your comfort.
                         </p>

                     </div>
                 </div>


                 <!-- Card 2 -->
                 <div class="col-lg col-md-6">
                     <div class="sp-why-card">

                         <div class="sp-why-icon">
                             <i class="bi bi-people"></i>
                         </div>

                         <h3>Personalised Hospitality</h3>

                         <p>
                             Warm, friendly and personalised service
                             throughout your stay.
                         </p>

                     </div>
                 </div>


                 <!-- Card 3 -->
                 <div class="col-lg col-md-6">
                     <div class="sp-why-card">

                         <div class="sp-why-icon">
                             <i class="bi bi-car-front"></i>
                         </div>

                         <h3>Cab Assistance</h3>

                         <p>
                             Hassle-free cab services for airport transfers
                             and sightseeing.
                         </p>

                     </div>
                 </div>


                 <!-- Card 4 -->
                 <div class="col-lg col-md-6">
                     <div class="sp-why-card">

                         <div class="sp-why-icon">
                             <i class="bi bi-tsunami"></i>
                         </div>

                         <h3>Ferry Assistance</h3>

                         <p>
                             Easy ferry booking options for inter-island
                             travel with trusted operators.
                         </p>

                     </div>
                 </div>


                 <!-- Card 5 -->
                 <div class="col-lg col-md-6">
                     <div class="sp-why-card">

                         <div class="sp-why-icon">
                             <i class="bi bi-map"></i>
                         </div>

                         <h3>Local Guidance</h3>

                         <p>
                             Get the best local tips, itineraries and support
                             to explore Andaman better.
                         </p>

                     </div>
                 </div>

             </div>

         </div>
     </section>
     <!-- ================= END WHY CHOOSE US ================= -->


     <!-- ================= TRUSTED TRAVEL PARTNERS ================= -->
     <section class="sp-partners">
         <div class="container">

             <span class="sp-section-label">Our Travel Network</span>
             <h2>Our Trusted <span>Travel Partners</span></h2>
             <p class="sp-partners__sub">
                 We work with trusted travel partners to make your journey across the Andaman Islands easier.
             </p>

             <div class="sp-partners__carousel swiper-container">
                 <div class="swiper-wrapper">

                     <div class="swiper-slide">
                         <div class="sp-partner-card">
                             <img src="{{ asset('assets/images/partners/nautika.png') }}" alt="Nautika">
                         </div>
                     </div>

                     <div class="swiper-slide">
                         <div class="sp-partner-card">
                             <img src="{{ asset('assets/images/partners/makruzz.png') }}" alt="Makruzz">
                         </div>
                     </div>

                     <div class="swiper-slide">
                         <div class="sp-partner-card">
                             <img src="{{ asset('assets/images/partners/greenocean.png') }}" alt="Green Ocean">
                         </div>
                     </div>

                     <div class="swiper-slide">
                         <div class="sp-partner-card">
                             <img src="{{ asset('assets/images/partners/magistic.png') }}" alt="Magistic">
                         </div>
                     </div>

                 </div>
             </div>

             <div class="sp-partners-nav">
                 <button type="button" id="sp-partners-prev" aria-label="Previous">
                     <i class="fas fa-arrow-left"></i>
                 </button>
                 <button type="button" id="sp-partners-next" aria-label="Next">
                     <i class="fas fa-arrow-right"></i>
                 </button>
             </div>

         </div>
     </section>
     <!-- ================= END TRAVEL PARTNERS ================= -->


     <script>
         document.addEventListener('DOMContentLoaded', function() {
             if (typeof Swiper === 'undefined') {
                 console.error('Swiper library not found on page — partners carousel cannot init.');
                 return;
             }

             new Swiper('.sp-partners__carousel', {
                 slidesPerView: 4,
                 spaceBetween: 20,
                 loop: true,
                 autoplay: {
                     delay: 2500,
                     disableOnInteraction: false
                 },
                 navigation: {
                     nextEl: '#sp-partners-next',
                     prevEl: '#sp-partners-prev'
                 },
                 breakpoints: {
                     0: {
                         slidesPerView: 1
                     },
                     576: {
                         slidesPerView: 2
                     },
                     992: {
                         slidesPerView: 4
                     }
                 }
             });
         });
     </script>

     <!--Place One Start -->
     <section class="place-one pt-5">
         <div class="container">
             <div class="row">
                 <div class="col-xl-5">
                     <div class="place-one__left">
                         <div class="section-title text-left sec-title-animation animation-style2">
                             <div class="section-title__tagline-box">
                                 <span class="section-title__tagline">See Place</span>
                             </div>
                             <h2 class="section-title__title title-animation">Places Around The Hotel To Visit
                                 <span>This
                                     Summer</span>
                             </h2>
                         </div>
                         {{-- <div class="place-one__btn-box">
                             <a href="places.html" class="thm-btn">View More</a>
                         </div> --}}
                     </div>
                 </div>
                 <div class="col-xl-7">
                     <div class="place-one__right">
                         <div class="row">
                             <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                                 <div class="place-one__single">
                                     <div class="place-one__img-box">
                                         <div class="place-one__img">
                                             <img src="{{ asset('assets/images/resources/place-1-1.jpg') }}"
                                                 alt="">
                                             <div class="place-one__text">
                                                 <span>enjoy the place</span>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="200ms">
                                 <div class="place-one__single">
                                     <div class="place-one__img-box">
                                         <div class="place-one__img">
                                             <img src="{{ asset('assets/images/resources/place-1-2.jpg') }}"
                                                 alt="">
                                             <div class="place-one__text">
                                                 <span>enjoy the place</span>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="300ms">
                     <div class="place-one__single">
                         <div class="place-one__img-box">
                             <div class="place-one__img">
                                 <img src="{{ asset('assets/images/resources/place-1-3.jpg') }}" alt="">
                                 <div class="place-one__text">
                                     <span>enjoy the place</span>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="400ms">
                     <div class="place-one__single">
                         <div class="place-one__img-box">
                             <div class="place-one__img">
                                 <img src="{{ asset('assets/images/resources/place-1-4.jpg') }}" alt="">
                                 <div class="place-one__text">
                                     <span>enjoy the place</span>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <!--Place One End -->



     <!--Testimonial One Start-->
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
     <!--Testimonial One End-->
 @endsection
 @section('js')
 @endsection
