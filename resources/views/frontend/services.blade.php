@extends('frontend.includes.layout')

@section('css')
    <style>
        .services-one__text {
            font-size: 14px;
        }

        /* ============================================
           ADVANCE BANNER SLIDER
           ============================================ */
        .sp-banner-slider {
            padding: 50px 0 60px;
            background: #ffffff;
        }

        .sp-banner-slider-swiper {
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .sp-banner-slide-link {
            display: block;
            width: 100%;
            height: 100%;
            position: relative;
        }

        .sp-banner-slide-link img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            max-height: 480px;
        }

        /* Slide overlay — click hint */
        .sp-banner-slide-link::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(0, 0, 0, 0) 0%,
                    rgba(0, 0, 0, 0) 70%,
                    rgba(0, 0, 0, 0.2) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .sp-banner-slide-link:hover::after {
            opacity: 1;
        }

        /* Pagination Dots */
        .sp-banner-slider-swiper .swiper-pagination {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            z-index: 10;
        }

        .sp-banner-slider-swiper .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 1;
            margin: 0 5px !important;
            border: 2px solid rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }

        .sp-banner-slider-swiper .swiper-pagination-bullet-active {
            background: #b98432;
            border-color: #b98432;
            width: 30px;
            border-radius: 5px;
        }

        /* Navigation Buttons */
        .sp-banner-nav {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-top: 24px;
        }

        .sp-banner-nav button {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid var(--gold);
            background: #fff;
            color: var(--gold-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .3s;
            font-size: 16px;
        }

        .sp-banner-nav button:hover {
            background: var(--gold);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(185, 132, 50, 0.25);
        }

        .sp-banner-nav button:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* Progress Bar (optional) */
        .sp-banner-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.2);
            z-index: 10;
            overflow: hidden;
        }

        .sp-banner-progress-bar {
            height: 100%;
            background: #b98432;
            width: 0%;
            transition: width 0.1s linear;
        }

        /* Slide number indicator */
        .sp-banner-counter {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            z-index: 10;
            letter-spacing: 0.5px;
        }

        .sp-banner-counter .current {
            color: #b98432;
        }

        @media (max-width: 767px) {
            .sp-banner-slide-link img {
                max-height: 260px;
            }

            .sp-banner-slider-swiper .swiper-pagination {
                bottom: 12px;
            }

            .sp-banner-nav button {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }
        }
    </style>
@endsection

@section('content')
    <!--Page Header Start-->
    <section class="page-header">
        @php
            $bg = $page->field('banner.background', 'assets/images/backgrounds/page-header-bg.jpg');
            $bgSrc = str_starts_with($bg, 'uploads/') ? asset('storage/' . $bg) : asset($bg);
        @endphp
        <div class="page-header__bg" style="background-image: url({{ $bgSrc }});"></div>
        <div class="container">
            <div class="page-header__inner">
                <h3>{{ $page->field('banner.heading', 'Services') }}</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li>
                            <a href="{{ route('page.main') }}">
                                {{ $page->field('banner.breadcrumb_home', 'Home') }}
                            </a>
                        </li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>{{ $page->field('banner.breadcrumb_cur', 'Services') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!-- ================= CAB SERVICES SECTION ================= -->
    <section class="services-page pb-0">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <span class="section-title__tagline">
                        {{ $page->field('cab.tagline', 'Cab Services') }}
                    </span>
                </div>
                <h2 class="section-title__title title-animation">
                    {{ $page->field('cab.heading', 'Comfortable Rides, Wherever You Go') }}
                </h2>
                <p>{{ $page->field('cab.subheading', 'Reliable and comfortable cars for airport transfers, local travel and island sightseeing.') }}
                </p>
            </div>

            <div class="row">
                @forelse ($cabServices as $service)
                    @php
                        $imgSrc = str_starts_with($service->image, 'uploads/')
                            ? asset('storage/' . $service->image)
                            : asset($service->image);
                    @endphp
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="services-one__single">
                            <div class="services-one__img-box">
                                <div class="services-one__img">
                                    <img src="{{ $imgSrc }}" alt="{{ $service->title }}">
                                </div>
                            </div>
                            <div class="services-one__content">
                                <div class="services-one__icon">
                                    <span class="{{ $service->icon ?? 'icon-taxi' }}"></span>
                                </div>
                                <h3 class="services-one__title">{{ $service->title }}</h3>
                                <p class="services-one__text">{{ $service->description }}</p>
                                <div class="services-one__btn-box">
                                    <a href="#" class="thm-btn" data-bs-toggle="modal"
                                        data-bs-target="#{{ $service->button_modal ?? 'cabBookingModal' }}"
                                        data-service="{{ $service->title }}">
                                        {{ $service->button_text ?? 'Book Now' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">No cab services available.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- ================= END CAB SERVICES ================= -->

    <!-- ================= FERRY SERVICES SECTION ================= -->
    <section class="services-page"
        style="background: radial-gradient(circle at 10% 10%, rgba(194, 148, 76, .12), transparent 24%), radial-gradient(circle at 90% 85%, rgba(194, 148, 76, .10), transparent 22%), var(--cream);">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <span class="section-title__tagline">
                        {{ $page->field('ferry.tagline', 'Ferry & Boat Booking') }}
                    </span>
                </div>
                <h2 class="section-title__title title-animation">
                    {{ $page->field('ferry.heading', 'Seamless Island Travel by Sea') }}
                </h2>
                <p>{{ $page->field('ferry.subheading', 'Book ferries and boats easily for a smooth and comfortable journey across the beautiful Andaman Islands.') }}
                </p>
            </div>

            <div class="row">
                @forelse ($ferryServices as $service)
                    @php
                        $imgSrc = str_starts_with($service->image, 'uploads/')
                            ? asset('storage/' . $service->image)
                            : asset($service->image);
                    @endphp
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="services-one__single">
                            <div class="services-one__img-box">
                                <div class="services-one__img">
                                    <img src="{{ $imgSrc }}" alt="{{ $service->title }}">
                                </div>
                            </div>
                            <div class="services-one__content">
                                <div class="services-one__icon">
                                    <span class="{{ $service->icon ?? 'icon-taxi' }}"></span>
                                </div>
                                <h3 class="services-one__title">{{ $service->title }}</h3>
                                <p class="services-one__text">{{ $service->description }}</p>
                                <div class="services-one__btn-box">
                                    <a href="#" class="thm-btn" data-bs-toggle="modal"
                                        data-bs-target="#{{ $service->button_modal ?? 'ferryBookingModal' }}"
                                        data-ferry="{{ $service->title }}">
                                        {{ $service->button_text ?? 'Book Now' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">No ferry services available.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- ================= END FERRY SERVICES ================= -->

    <!-- ================= ADVANCE BANNER SLIDER ================= -->
    @if ($offerBanners->count() > 0)
        <section class="sp-banner-slider">
            <div class="container">
                <div class="sp-banner-slider-swiper">

                    {{-- Slide Counter --}}
                    @if ($offerBanners->count() > 1)
                        <div class="sp-banner-counter">
                            <span class="current">01</span> / {{ str_pad($offerBanners->count(), 2, '0', STR_PAD_LEFT) }}
                        </div>
                    @endif

                    <div class="swiper-wrapper">

                        @foreach ($offerBanners as $banner)
                            @php
                                $bannerSrc = str_starts_with($banner->image, 'uploads/')
                                    ? asset('storage/' . $banner->image)
                                    : asset($banner->image);

                                // Internal route names ko URL me convert karo
                                $link = $banner->link;
                                if ($link === '/rooms') {
                                    $link = route('page.rooms');
                                } elseif ($link === '/about') {
                                    $link = route('page.about');
                                } elseif ($link === '/contact') {
                                    $link = route('page.contact');
                                } elseif ($link === '/gallery') {
                                    $link = route('page.gallery');
                                } elseif ($link === '/blogs') {
                                    $link = route('page.blogs');
                                } elseif ($link === '/services') {
                                    $link = route('page.services');
                                }
                            @endphp
                            <div class="swiper-slide">
                                <a href="{{ $link }}" target="{{ $banner->link_target ?? '_self' }}"
                                    class="sp-banner-slide-link">
                                    <img src="{{ $bannerSrc }}" alt="{{ $banner->title ?? 'Offer Banner' }}">
                                </a>
                            </div>
                        @endforeach

                    </div>

                    {{-- Pagination Dots --}}
                    @if ($offerBanners->count() > 1)
                        <div class="swiper-pagination"></div>
                    @endif

                    {{-- Progress Bar --}}
                    @if ($offerBanners->count() > 1)
                        <div class="sp-banner-progress">
                            <div class="sp-banner-progress-bar" id="spBannerProgress"></div>
                        </div>
                    @endif

                </div>

                {{-- Navigation Arrows --}}
                @if ($offerBanners->count() > 1)
                    <div class="sp-banner-nav">
                        <button type="button" id="sp-banner-prev" aria-label="Previous">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <button type="button" id="sp-banner-next" aria-label="Next">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                @endif

            </div>
        </section>
    @endif
    <!-- ================= END ADVANCE BANNER SLIDER ================= -->
@endsection

@section('js')
    <script>
        (function() {
            function initSpBannerSlider() {
                if (typeof Swiper === 'undefined') {
                    return setTimeout(initSpBannerSlider, 300);
                }

                var el = document.querySelector('.sp-banner-slider-swiper');
                if (!el) return;

                if (el.classList.contains('swiper-container-initialized') || el.swiper) {
                    return;
                }

                el.classList.add('swiper-container-initialized');

                var totalSlides = el.querySelectorAll('.swiper-slide').length;

                var swiperInstance = new Swiper('.sp-banner-slider-swiper', {
                    slidesPerView: 1,
                    loop: totalSlides > 1,
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    speed: 800,
                    autoplay: totalSlides > 1 ? {
                        delay: 4000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    } : false,
                    pagination: totalSlides > 1 ? {
                        el: '.sp-banner-slider-swiper .swiper-pagination',
                        clickable: true,
                        dynamicBullets: false
                    } : false,
                    navigation: totalSlides > 1 ? {
                        nextEl: '#sp-banner-next',
                        prevEl: '#sp-banner-prev'
                    } : false,
                    on: {
                        init: function() {
                            updateCounter(this);
                        },
                        slideChange: function() {
                            updateCounter(this);
                        },
                        autoplayTimeLeft: function(s, time, progress) {
                            var bar = document.getElementById('spBannerProgress');
                            if (bar) {
                                bar.style.width = ((1 - progress) * 100) + '%';
                            }
                        }
                    }
                });

                function updateCounter(swiper) {
                    var current = document.querySelector('.sp-banner-counter .current');
                    if (current) {
                        var idx = swiper.realIndex + 1;
                        current.textContent = idx < 10 ? '0' + idx : idx;
                    }
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSpBannerSlider);
            } else {
                initSpBannerSlider();
            }

            window.addEventListener('load', initSpBannerSlider);
        })();
    </script>
@endsection