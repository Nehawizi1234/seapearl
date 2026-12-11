<!--Site Footer Start-->
<footer class="site-footer">
   
    <div class="container">
        <div class="site-footer__top">
            <div class="row">
                <div class="col-xl-12">
                    <div class="footer-widget__column footer-widget__newsletter">
                        <h3 class="footer-widget__newsletter-title">
                            {{ setting('footer_newsletter_title') }}
                        </h3>
                        <form class="footer-widget__newsletter-form contact-form-validated mt-3"
                            action="{{ route('send.contact') }}" method="POST">
                            @csrf
                            <div class="footer-widget__newsletter-form-input-box">
                                <input type="email"
                                    placeholder="{{ setting('footer_newsletter_placeholder', 'Enter email') }}"
                                    name="email">
                            </div>
                            <button type="submit" class="footer-widget__newsletter-btn thm-btn">
                                {{ setting('footer_newsletter_button', 'Subscribe') }}
                            </button>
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
                            <a href="{{ route('page.main') }}">
                                @php
                                    $footerLogo = setting('footer_logo', 'assets/images/resources/logosea.png');
                                    $footerLogoSrc = str_starts_with($footerLogo, 'uploads/')
                                        ? asset('storage/' . $footerLogo)
                                        : asset($footerLogo);
                                @endphp
                                <img src="{{ $footerLogoSrc }}" alt="Sea Pearl Homestay">
                            </a>
                        </div>
                        <p class="footer-widget__about-text">
                            {{ setting('footer_about_text') }}
                        </p>
                        <div class="site-footer__social">
                            @if (setting('facebook_url'))
                                <a href="{{ setting('facebook_url') }}" target="_blank">
                                    <i class="icon-facebook-app-symbol"></i>
                                </a>
                            @endif
                            @if (setting('youtube_url'))
                                <a href="{{ setting('youtube_url') }}" target="_blank">
                                    <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                                </a>
                            @endif
                            @if (setting('instagram_url'))
                                <a href="{{ setting('instagram_url') }}" target="_blank">
                                    <i class="icon-instagram"></i>
                                </a>
                            @endif
                            @if (setting('telegram_url'))
                                <a href="{{ setting('telegram_url') }}" target="_blank">
                                    <i class="fa-brands fa-telegram"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="footer-widget__column footer-widget__usefull-link">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">
                                {{ setting('footer_quick_links_title', 'Quick Links') }}
                            </h3>
                        </div>
                        <div class="footer-widget__link-box">
                            <ul class="footer-widget__link list-unstyled">
                                <li><a href="{{ route('page.main') }}">Home</a></li>
                                <li><a href="{{ route('page.about') }}">About Us</a></li>
                                <li><a href="{{ route('page.rooms') }}">Rooms</a></li>
                                <li><a href="{{ route('page.gallery') }}">Our Gallery</a></li>
                                <li><a href="{{ route('page.contact') }}">Contact</a></li>
                                <li><a href="{{ route('page.terms') }}">Terms &amp; Conditions</a></li>
                                <li><a href="{{ route('page.privacy') }}">Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                    <div class="footer-widget__contact-box">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">
                                {{ setting('footer_info_title', 'Official info') }}
                            </h3>
                        </div>
                        <ul class="footer-widget__contact list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="icon-call"></span>
                                </div>
                                <div class="content">
                                    @if (setting('footer_phone_1'))
                                        <p><a
                                                href="tel:{{ setting('footer_phone_1') }}">{{ setting('footer_phone_1') }}</a>
                                        </p>
                                    @endif
                                    @if (setting('footer_phone_2'))
                                        <p><a
                                                href="tel:{{ setting('footer_phone_2') }}">{{ setting('footer_phone_2') }}</a>
                                        </p>
                                    @endif
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-mail"></span>
                                </div>
                                <div class="content">
                                    @if (setting('footer_email'))
                                        <p><a
                                                href="mailto:{{ setting('footer_email') }}">{{ setting('footer_email') }}</a>
                                        </p>
                                    @endif
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-pin"></span>
                                </div>
                                <div class="content">
                                    <p>{{ setting('footer_address') }}</p>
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
                <p class="site-footer__bottom-text">
                    {{ setting('footer_copyright') }}
                </p>
            </div>
        </div>
    </div>
</footer>
<!--Site Footer End-->
