        <!--Site Footer Start-->
        <footer class="site-footer">
            <div class="site-footer__shape-bg"
                style="background-image: url(assets/images/shapes/site-footer-bg-shape.png);"></div>
            <div class="container">
                <div class="site-footer__top">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="footer-widget__column footer-widget__newsletter">
                                <h3 class="footer-widget__newsletter-title">"Your Gateway to Andaman Safe, Reliable &<br> Affordable Accommodation at Sea Pearl Homestay!"</h3><br><br><br>
                                <form class="footer-widget__newsletter-form contact-form-validated mt-3"
                                    action=" "
                                    method="POST">
                                    <div class="footer-widget__newsletter-form-input-box">
                                        <input type="email" placeholder="Enter email" name="email">
                                    </div>
                                    <button type="submit"
                                        class="footer-widget__newsletter-btn thm-btn">Subscribe</button>
                                    <div class="result"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="site-footer__middle">
                    <div class="row">
                        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                            <div class="footer-widget__column footer-widget__about">
                                <div class="footer-widget__logo">
                                    <a href="{{ route('page.main')}}"><img src="{{asset('assets/images/resources/logosea.png')}}"
                                            alt=""></a>
                                </div>
                                <p class="footer-widget__about-text">Unwind in Paradise! Experience Andaman with Comfort & Care at Sea Pearl Homestay </p>
                                <div class="site-footer__social">
                                    <a href="https://www.facebook.com/Seapearlhome"><i class="icon-facebook-app-symbol"></i></a>
                                    <a href="https://www.youtube.com/@andamanseapearl"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
                                    <a href="https://www.instagram.com/sea_pearl_home"><i class="icon-instagram"></i></a>
                                    <a href="t.me/seapearlhome"><i class="fa-brands fa-telegram"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                            <div class="footer-widget__column footer-widget__usefull-link">
                                <div class="footer-widget__title-box">
                                    <h3 class="footer-widget__title">Quick Links</h3>
                                </div>
                                <div class="footer-widget__link-box">
                                    <ul class="footer-widget__link list-unstyled">
                                        <li><a href="{{ route('page.main') }}">Home</a></li>
                                        <li><a href="{{ route('page.about') }}">About Us</a></li>
                                        <li><a href="{{ route('page.rooms') }}">Rooms</a></li>
                                        <li><a href="{{ route('page.gallery') }}">Our Gallery</a></li>
                                        <li><a href="{{route('page.contact')}}">Contact</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!--<div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">-->
                        <!--    <div class="footer-widget__column footer-widget__services">-->
                        <!--        <div class="footer-widget__title-box">-->
                        <!--            <h3 class="footer-widget__title">Our Services</h3>-->
                        <!--        </div>-->
                        <!--        <ul class="footer-widget__link list-unstyled">-->
                        <!--            <li><a href="contact.html">24/7 Front Desk</a>-->
                        <!--            </li>-->
                        <!--            <li><a href="about.html">Parking</a>-->
                        <!--            </li>-->
                        <!--            <li><a href="conference-room.html">Room Service</a></li>-->
                        <!--            <li><a href="spa.html">Spa & Wellness</a></li>-->
                        <!--            <li><a href="spa.html">Concierge Service</a>-->
                        <!--            </li>-->
                        <!--        </ul>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="col-xl-5 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                            <div class="footer-widget__contact-box">
                                <div class="footer-widget__title-box">
                                    <h3 class="footer-widget__title">Official info</h3>
                                </div>
                                <ul class="footer-widget__contact list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-call"></span>
                                        </div>
                                        <div class="content">
                                            <p><a href="tel:9933272874">+91-9933272874</a></p>
                                            <p><a href="tel:9933243567">+91-9933243567</a></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="icon-mail"></span>
                                        </div>
                                        <div class="content">
                                            <p><a href="mailto:seapearlhomestay059@gmail.com">seapearlhomestay059@gmail.com</a>
                                            </p>
                                           
                                            
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="icon-pin"></span>
                                        </div>
                                        <div class="content">
                                            <p>Phonix Bay, road, opp. Mansha Palace, Marine Hill, Sri Vijaya Puram, Andaman and Nicobar Islands 744101</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">
                <div class="container">
                    <div class="site-footer__bottom-inner text-center">
                        <p class="site-footer__bottom-text">© Copywright 2025 by <a
                                href="{{route('page.main')}}"> Sea Pearl Homestay.</a> All Rights
                            Reserved.</p>
                        {{-- <ul class="list-unstyled site-footer__bottom-menu">
                            <li><a href="contact.html">Support</a></li>
                            <li><a href="about.html">Terms and Condition</a></li>
                            <li><a href="about.html">Privacy and Policy</a></li>
                        </ul> --}}
                    </div>
                </div>
            </div>
        </footer>
        <!--Site Footer End-->
