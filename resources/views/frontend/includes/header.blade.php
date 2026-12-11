<header class="main-header">
    <div class="main-menu__top">
        <div class="main-menu__top-inner">
            <ul class="list-unstyled main-menu__contact-list">
                <li>
                    <div class="icon">
                        <i class="icon-call"></i>
                    </div>
                    <div class="text">
                        <p><a href="tel:{{ setting('header_phone') }}">{{ setting('header_phone') }}</a></p>
                    </div>
                </li>
                <li>
                    <div class="icon">
                        <i class="icon-mail"></i>
                    </div>
                    <div class="text">
                        <p><a href="mailto:{{ setting('header_email') }}">{{ setting('header_email') }}</a></p>
                    </div>
                </li>
                <li>
                    <div class="icon">
                        <i class="icon-pin"></i>
                    </div>
                    <div class="text">
                        <p>{{ setting('header_address') }}</p>
                    </div>
                </li>
            </ul>

            {{-- <p class="main-menu__top-welcome-text">{{ setting('header_welcome_text') }}</p> --}}

            <div class="main-menu__top-right">
                <div class="main-menu__top-time">
                    <div class="main-menu__top-time-icon">
                        <span class="fas fa-clock"></span>
                    </div>
                    <p class="main-menu__top-text">{{ setting('header_timing_text') }}</p>
                </div>
                <div class="main-menu__social">
                    @if (setting('facebook_url'))
                        <a href="{{ setting('facebook_url') }}" target="_blank">
                            <i class="icon-facebook-app-symbol"></i>
                        </a>
                    @endif
                    @if (setting('instagram_url'))
                        <a href="{{ setting('instagram_url') }}" target="_blank">
                            <i class="icon-instagram"></i>
                        </a>
                    @endif
                    @if (setting('youtube_url'))
                        <a href="{{ setting('youtube_url') }}" target="_blank">
                            <i class="fa-brands fa-youtube" aria-hidden="true"></i>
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
    </div>

    <nav class="main-menu">
        <div class="main-menu__wrapper">
            <div class="main-menu__wrapper-inner">
                <div class="main-menu__left">
                    <div class="main-menu__logo">
                        <a href="{{ route('page.main') }}">
                            @php
                                $logo = setting('site_logo', 'assets/images/resources/origsea.png');
                                $logoSrc = str_starts_with($logo, 'uploads/')
                                    ? asset('storage/' . $logo)
                                    : asset($logo);
                            @endphp
                            <img src="{{ $logoSrc }}" alt="Sea Pearl Homestay" style="height: 82px;">
                        </a>
                    </div>
                </div>

                <div class="main-menu__main-menu-box">
                    <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                    <ul class="main-menu__list">
                        <li><a href="{{ route('page.main') }}">Home </a></li>
                        <li><a href="{{ route('page.about') }}">About Us</a></li>
                        <li><a href="{{ route('page.rooms') }}">Rooms</a></li>
                        <li><a href="{{ route('page.services') }}">Services</a></li>
                        <li><a href="{{ route('page.gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('page.blogs') }}">Blogs</a></li>
                        <li><a href="{{ route('page.contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <div class="main-menu__right">
                    <div class="main-menu__btn-box">
                        <a href="{{ setting('header_pay_link', '#') }}" class="thm-btn" id="payBtn">
                            {{ setting('header_pay_text', 'Pay Now') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
