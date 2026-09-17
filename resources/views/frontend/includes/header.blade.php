   <header class="main-header">
       <div class="main-menu__top">
           <div class="main-menu__top-inner">
               <ul class="list-unstyled main-menu__contact-list">
                   <li>
                       <div class="icon">
                           <i class="icon-call"></i>
                       </div>
                       <div class="text">
                           <p><a href="tel:+91-9933272874">+91-9933272874</a></p>
                       </div>
                   </li>
                   <li>
                       <div class="icon">
                           <i class="icon-mail"></i>
                       </div>
                       <div class="text">
                           <p><a href="mailto:seapearlhomestay059@gmail.com">seapearlhomestay059@gmail.com</a>
                           </p>
                       </div>
                   </li>
                   <li>
                       <div class="icon">
                           <i class="icon-pin"></i>
                       </div>
                       <div class="text">
                           <p>Port Blair A & N Islands -744101</p>
                       </div>
                   </li>
               </ul>
               <p class="main-menu__top-welcome-text">Welcome to Our Hotel Booking Company</p>
               <div class="main-menu__top-right">
                   <div class="main-menu__top-time">
                       <div class="main-menu__top-time-icon">
                           <span class="fas fa-clock"></span>
                       </div>
                       <p class="main-menu__top-text">Mon - Sun: 24 X 7</p>
                   </div>
                   <div class="main-menu__social">
                       <a href="https://www.facebook.com/Seapearlhome"><i class="icon-facebook-app-symbol"></i></a>
                       <a href="https://www.instagram.com/sea_pearl_home"><i class="icon-instagram"></i></a>
                       <a href="https://www.youtube.com/@andamanseapearl"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
                        <a href="t.me/seapearlhome"><i class="fa-brands fa-telegram"></i></a>
                   </div>
               </div>
           </div>
       </div>
       <nav class="main-menu">
           <div class="main-menu__wrapper">
               <div class="main-menu__wrapper-inner">
                   <div class="main-menu__left">
                       <div class="main-menu__logo">
                           <a href="{{ route('page.main') }}"><img
                                   src="{{ asset('assets/images/resources/origsea.png') }}" alt=""
                                   style="height: 82px;"></a>
                       </div>
                   </div>
                   <div class="main-menu__main-menu-box">
                       <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                       <ul class="main-menu__list">
                           <li class="">
                               <a href="{{ route('page.main') }}">Home </a>
                           </li>
                           <li class="">
                               <a href="{{ route('page.about') }}">About Us</a>
                           </li>
                          
                           <li class="">
                               <a href="{{ route('page.rooms') }}">Rooms</a>
                           </li>
                            <li class="">
                               <a href="{{route('page.services')}}">Services</a>
                           </li>
                           <li class="">
                               <a href="{{ route('page.gallery') }}">Gallery</a>
                           </li>
                           
                            <li class="">
                               <a href="{{route('page.blogs')}}">Blogs</a>
                           </li>
                           <li class="">
                               <a href="{{ route('page.contact') }}">Contact Us</a>
                           </li>
                       </ul>
                   </div>
                   <div class="main-menu__right">
                       <!--<div class="main-menu__call">-->
                       <!--    <div class="main-menu__call-icon">-->
                       <!--        <i class="icon-call"></i>-->
                       <!--    </div>-->
                       <!--    <div class="main-menu__call-content">-->
                       <!--        <p class="main-menu__call-sub-title">Call Anytime</p>-->
                       <!--        <h5 class="main-menu__call-number"><a href="tel:9288006780">+92 ( 8800 ) --->
                       <!--                6780</a></h5>-->
                       <!--    </div>-->
                       <!--</div>-->
                       {{-- <div class="main-menu__search-cart-box">
                           <div class="main-menu__search-cart-box">
                               <div class="main-menu__search-box">
                                   <a href="#"
                                       class="main-menu__search searcher-toggler-box icon-search-interface-symbol"></a>
                               </div>
                               <div class="main-menu__cart-box">
                                   <a href="cart.html" class="main-menu__cart">
                                       <span class="far fa-shopping-cart"></span>
                                       <span class="main-menu__cart-count">02</span>
                                   </a>
                               </div>
                           </div>
                       </div> --}}
                       <!--<div class="main-menu__nav-sidebar-icon">-->
                       <!--    <a class="navSidebar-button" href="#">-->
                       <!--        <span class="icon-dots-menu-one"></span>-->
                       <!--        <span class="icon-dots-menu-two"></span>-->
                       <!--        <span class="icon-dots-menu-three"></span>-->
                       <!--    </a>-->
                       <!--</div>-->
                       <div class="main-menu__btn-box">
                           <a href="" class="thm-btn" id="payBtn">Pay Now</a>
                       </div>

                   </div>
               </div>
           </div>
       </nav>
   </header>
