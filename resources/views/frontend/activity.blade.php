 @extends('frontend.includes.layout')

 @section('css')
     <style>

     </style>
 @endsection
 @section('content')
     <!--Page Header Start-->
     <section class="page-header">
         <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
         </div>
         <div class="container">
             <div class="page-header__inner">
                 <h3>Activity</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="{{ route('page.main') }}">Home</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>Activity</li>
                     </ul>
                 </div>
             </div>
         </div>
     </section>
     <!--Page Header End-->
<section class="services-one" style="padding-top:50px;">
         <div class="wow fadeInUp" data-wow-delay="300ms"></div>
         <div class="container">
             <div class="section-title text-center sec-title-animation animation-style1">
                 <div class="section-title__tagline-box">
                     <span class="section-title__tagline">Activities</span>
                 </div>
                 <h2 class="section-title__title title-animation">Our <span>Activities</span></h2>
             </div>

             <div class="row">

                
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">

                         <div class="services-one__img-box" style="position: relative;">

                            
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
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
                                 <i class="fas fa-ship" style="font-size:28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Boat Dive</h3>

                             <p class="services-one__text">
                                 Untouched corals filled with colorful fish.
                             </p>
                             <h3 class="room-details__price"> <span>Price: </span>5500/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Boat%20Dive"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>

                     </div>

                 </div>

               
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                           
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                 SCUBA DIVING
                             </div>
                             <div class="services-one__img">
                                 <img src="{{ asset('assets/images/services/underwater-portrait-scuba-diver-exploring-sea-world.png') }}" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <i class="fas fa-water" style="font-size:28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Shore Dive</h3>
                             <p class="services-one__text">
                                 Alive corals create a stunning underwater scene.
                             </p>

                             <h3 class="room-details__price"> <span>Price: </span>3500/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Shore%20Dive"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>
                     </div>
                 </div>

                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                              
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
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
                                 <i class="fas fa-anchor" style="font-size:28px; color:#b19e87;"></i>
                             </div>

                             <h3 class="services-one__title">Semi Submarine</h3>
                             <p class="services-one__text">
                                 Explore pristine waters and stunning mangroves.
                             </p>

                             <h3 class="room-details__price"> <span>Price: </span>3500/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Semi%20Submarine"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>
                     </div>
                 </div>

                
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                             
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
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
                                 <i class="fas fa-shoe-prints" style="font-size: 28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Sea Walk</h3>
                             <p class="services-one__text">
                                 Experience the uniqueness of Andaman Sea Walk
                             </p>

                             <h3 class="room-details__price"> <span>Price: </span>3800/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Sea%20Walk"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>
                     </div>
                 </div>

              
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                          
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                 ELEPHANT BEACH ACTIVITIES
                             </div>
                             <div class="services-one__img">
                                 <img src="{{ asset('assets/images/services/closeup-man-parachuting-near-ground-with-red-parachute-daylight.png') }}" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <i class="fas fa-wind" style="font-size: 28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Parasailing</h3>
                             <p class="services-one__text">
                                 Soar high above the sea with breathtaking views.
                             </p>

                             <h3 class="room-details__price"> <span>Price: </span>3500/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Parasailing"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>
                     </div>
                 </div>

              
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                       
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                 ELEPHANT BEACH ACTIVITIES
                             </div>
                             <div class="services-one__img">
                                 <img src="{{ asset('assets/images/services/snorkeling-123882.jpg') }}" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <i class="fas fa-motorcycle" style="font-size:28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Sea Scooter</h3>
                             <p class="services-one__text">
                                 Trek through scenic trails and embrace nature.
                             </p>

                             <h3 class="room-details__price"> <span>Price: </span>4500/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Sea%20Scooter"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>
                     </div>
                 </div>
              
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                            
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
                color: #fff;
                padding: 6px 12px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 5px;
                z-index: 10;">
                                 ELEPHANT BEACH ACTIVITIES
                             </div>
                             <div class="services-one__img">
                                 <img src="{{ asset('assets/images/services/jet-skiing-123888.png') }}" alt="">
                             </div>
                         </div>
                         <div class="services-one__content">
                             <div class="services-one__icon">
                                 <i class="fas fa-water" style="font-size:28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Jet Ski</h3>
                             <p class="services-one__text">
                                 Waves and sea create a grand experience.
                             </p>

                             <h3 class="room-details__price"> <span>Price: </span> 800/Person</h3>

                             <div class="services-one__btn-box">
                                 <a href="https://wa.me/+919933272874?text=book%20Jet%20Ski"
                                     class="thm-btn" target="_blank">
                                     Book Now
                                 </a>
                             </div>

                         </div>
                     </div>
                 </div>
               
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                            
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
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
                                 <i class="fas fa-umbrella-beach" style="font-size:28px; color:#b19e87;"></i>
                             </div>
                             <h3 class="services-one__title">Rides (Banana, Sofa, Bumper etc.)</h3>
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
              
                 <div class="col-md-4 mb-4">
                     <div class="services-one__single" style="position: relative;">
                         <div class="services-one__img-box" style="position: relative;">
                             
                             <div class="services-heading-overlay"
                                 style="
                position: absolute;
                top: 15px;
                left: 15px;
                background: rgba(0,0,0,0.6);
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
                                 <i class="fas fa-fish" style="font-size:28px; color:#b19e87;"></i>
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

             </div>
         </div>
     </section>

   
 @endsection
 @section('js')
 @endsection
