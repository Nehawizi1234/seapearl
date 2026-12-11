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
            max-width: 791px;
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
                font-size: 24px;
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

        /* ================= WHY CHOOSE ================= */
        .sp-why-choose {
            background: var(--white);
            padding: 75px 0 80px;
        }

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

        .sp-why-card {
            height: 100%;
            background: var(--white);
            border: 1px solid var(--gold);
            border-radius: 6px;
            padding: 28px 20px 25px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(25, 22, 40, 0.05);
            transition: all .35s ease;
        }

        .sp-why-card:hover {
            transform: translateY(-6px);
            border-color: rgba(185, 132, 50, .25);
            box-shadow: 0 12px 30px rgba(25, 22, 40, 0.09);
        }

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

        .sp-why-card h3 {
            margin: 0 0 10px;
            color: var(--text-dark);
            font-family: var(--hotelux-font-two);
            font-size: 17px;
            line-height: 1.3;
            font-weight: 500;
        }

        .sp-why-card p {
            margin: 0;
            color: var(--text-light);
            font-family: var(--hotelux-font);
            font-size: 14px;
            line-height: 1.65;
        }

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

        /* ================= PARTNERS ================= */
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
    {{-- ================= HERO BANNER ================= --}}
    @php
        $heroBg = $page->field(
            'hero.background',
            'assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg',
        );
        $heroBgSrc = str_starts_with($heroBg, 'uploads/') ? asset('storage/' . $heroBg) : asset($heroBg);

        $heroBtnLink = $page->field('hero.button_link', '/rooms');
        if ($heroBtnLink === '/rooms') {
            $heroBtnLink = route('page.rooms');
        } elseif ($heroBtnLink === '/about') {
            $heroBtnLink = route('page.about');
        } elseif ($heroBtnLink === '/contact') {
            $heroBtnLink = route('page.contact');
        } elseif ($heroBtnLink === '/services') {
            $heroBtnLink = route('page.services');
        }
    @endphp
    <section class="sp-about-hero" style="background-image: url('{{ $heroBgSrc }}');">
        <div class="sp-about-hero__content">
            <span class="sp-section-label">{{ $page->field('hero.label', 'About Sea Pearl Homestay') }}</span>
            <h1>{{ $page->field('hero.heading', 'Your Home Away From Home in Andaman') }}</h1>
            <p>{{ $page->field('hero.subheading', 'A comfortable stay, warm hospitality and local travel assistance — everything you need for a memorable Andaman experience.') }}
            </p>
            <a href="{{ $heroBtnLink }}" class="thm-btn">
                {{ $page->field('hero.button_text', 'Explore Our Stay') }}
            </a>
        </div>
    </section>
    {{-- ================= END HERO BANNER ================= --}}

    {{-- ================= ABOUT US SECTION ================= --}}
    @php
        $aboutImg1 = $page->field('about_us.image_1', 'assets/images/resources/about1.png');
        $aboutImg1Src = str_starts_with($aboutImg1, 'uploads/') ? asset('storage/' . $aboutImg1) : asset($aboutImg1);
        $aboutImg2 = $page->field('about_us.image_2', 'assets/images/resources/about2.png');
        $aboutImg2Src = str_starts_with($aboutImg2, 'uploads/') ? asset('storage/' . $aboutImg2) : asset($aboutImg2);
    @endphp
    <section class="about-three">
        <div class="about-three__bg-color"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="about-three__left">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <div class="section-title__tagline-box">
                                <span class="section-title__tagline">
                                    {{ $page->field('about_us.tagline', 'ABOUT US') }}
                                </span>
                            </div>
                            <h2 class="section-title__title title-animation">
                                {{ $page->field('about_us.heading', 'Welcome To Our Sea Pearl Homestay In The City.') }}
                            </h2>
                        </div>
                        <p class="about-three__text">
                            {{ $page->field('about_us.paragraph_1', '') }}
                        </p>
                        <p class="about-three__text">
                            {{ $page->field('about_us.paragraph_2', '') }}
                        </p>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="about-three__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="about-three__img-box">
                            <div class="about-three__img">
                                <img src="{{ $aboutImg1Src }}" alt="">
                            </div>
                            <div class="about-three__img-2">
                                <img src="{{ $aboutImg2Src }}" alt="">
                            </div>
                            <div class="about-three__experience">
                                <div class="about-three__experience-count-box">
                                    <h3 class="odometer" data-count="{{ $page->field('about_us.years', '25') }}">00</h3>
                                    <span>+</span>
                                </div>
                                <p class="about-three__experience-count-text">Years of<br> Experience</p>
                            </div>
                            <div class="about-two__shape-1 float-bob-y">
                                <img src="{{ asset('assets/images/shapes/about-two-shape-1.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ================= END ABOUT US ================= --}}

    {{-- ================= SLIDING TEXT (Static marquee) ================= --}}
    {{-- <section class="sliding-text pt-0">
        <div class="sliding-text__inner">
            <div class="sliding-text__bg"
                style="background-image: url({{ asset('assets/images/backgrounds/sliding-text-bg.jpg') }});"></div>
            <ul class="sliding-text__list marquee_mode-1 list-unstyled">
                <li>
                    <div class="icon"><span class="icon-star"></span></div>
                    <p>Double Deluxe Room</p>
                </li>
                <li>
                    <div class="icon"><span class="icon-star"></span></div>
                    <p>Family Room</p>
                </li>
                <li>
                    <div class="icon"><span class="icon-star"></span></div>
                    <p>Standard Room</p>
                </li>
                <li>
                    <div class="icon"><span class="icon-star"></span></div>
                    <p>Double Deluxe Room</p>
                </li>
                <li>
                    <div class="icon"><span class="icon-star"></span></div>
                    <p>Family Room</p>
                </li>
                <li>
                    <div class="icon"><span class="icon-star"></span></div>
                    <p>Standard Room</p>
                </li>
            </ul>
        </div>
    </section> --}}
    {{-- ================= END SLIDING TEXT ================= --}}

    {{-- ================= OUR STORY ================= --}}
    @php
        $storyImg = $page->field('story.image', 'assets/images/resources/about1.png');
        $storyImgSrc = str_starts_with($storyImg, 'uploads/') ? asset('storage/' . $storyImg) : asset($storyImg);
    @endphp
    <section class="sp-our-story">
        <div class="container-fluid px-0">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="sp-story-image">
                        <img src="{{ $storyImgSrc }}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="sp-story-content">
                        <span class="sp-section-label">{{ $page->field('story.label', 'Our Story') }}</span>
                        <h2>{{ $page->field('story.heading', 'A Journey Built Around Comfort, Care & Andaman') }}</h2>
                        <div class="sp-gold-line"></div>

                        @php
                            $p1 = $page->field('story.paragraph_1', '');
                            $p2 = $page->field('story.paragraph_2', '');
                            $p3 = $page->field('story.paragraph_3', '');
                        @endphp
                        @if ($p1)
                            <p>{{ $p1 }}</p>
                        @endif
                        @if ($p2)
                            <p>{{ $p2 }}</p>
                        @endif
                        @if ($p3)
                            <p>{{ $p3 }}</p>
                        @endif

                        <div class="sp-story-features">
                            @php
                                $f1Icon = $page->field('story.feature_1_icon', 'bi bi-flower1');
                                $f1Text = $page->field('story.feature_1_text', 'Comfort');
                                $f2Icon = $page->field('story.feature_2_icon', 'bi bi-heart');
                                $f2Text = $page->field('story.feature_2_text', 'Hospitality');
                                $f3Icon = $page->field('story.feature_3_icon', 'bi bi-geo-alt');
                                $f3Text = $page->field('story.feature_3_text', 'Local Support');
                            @endphp

                            @if ($f1Text)
                                <div class="sp-story-feature">
                                    <div class="sp-feature-icon"><i class="{{ $f1Icon }}"></i></div>
                                    <span>{{ $f1Text }}</span>
                                </div>
                            @endif
                            <div class="sp-feature-dot">•</div>
                            @if ($f2Text)
                                <div class="sp-story-feature">
                                    <div class="sp-feature-icon"><i class="{{ $f2Icon }}"></i></div>
                                    <span>{{ $f2Text }}</span>
                                </div>
                            @endif
                            <div class="sp-feature-dot">•</div>
                            @if ($f3Text)
                                <div class="sp-story-feature">
                                    <div class="sp-feature-icon"><i class="{{ $f3Icon }}"></i></div>
                                    <span>{{ $f3Text }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ================= END OUR STORY ================= --}}

    {{-- ================= WHY CHOOSE US ================= --}}
    <section class="sp-why-choose">
        <div class="container">
            <div class="sp-why-heading text-center">
                <span class="sp-section-label">
                    {{ $page->field('why_choose.label', 'WHY CHOOSE SEA PEARL HOMESTAY') }}
                </span>
                <h2>
                    {{ $page->field('why_choose.heading', 'More Than a Stay — We Make Your Journey Better') }}
                </h2>
            </div>

            <div class="row g-3 justify-content-center">
                @for ($i = 1; $i <= 5; $i++)
                    @php
                        $icon = $page->field("why_choose.card_{$i}_icon", '');
                        $title = $page->field("why_choose.card_{$i}_title", '');
                        $text = $page->field("why_choose.card_{$i}_text", '');
                    @endphp
                    @if ($title)
                        <div class="col-lg col-md-6">
                            <div class="sp-why-card">
                                @if ($icon)
                                    <div class="sp-why-icon">
                                        <i class="{{ $icon }}"></i>
                                    </div>
                                @endif
                                <h3>{{ $title }}</h3>
                                @if ($text)
                                    <p>{{ $text }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endfor
            </div>
        </div>
    </section>
    {{-- ================= END WHY CHOOSE US ================= --}}

    {{-- ================= TRAVEL PARTNERS ================= --}}
    <section class="sp-partners">
        <div class="container">
            <span class="sp-section-label">{{ $page->field('partners.label', 'Our Travel Network') }}</span>
            <h2>{!! $page->field('partners.heading', 'Our Trusted <span>Travel Partners</span>') !!}</h2>
            <p class="sp-partners__sub">
                {{ $page->field('partners.subheading', 'We work with trusted travel partners to make your journey across the Andaman Islands easier.') }}
            </p>

            <div class="sp-partners__carousel swiper-container">
                <div class="swiper-wrapper">
                    @for ($i = 1; $i <= 4; $i++)
                        @php
                            $logo = $page->field("partners.partner_{$i}", '');
                            if ($logo) {
                                $logoSrc = str_starts_with($logo, 'uploads/')
                                    ? asset('storage/' . $logo)
                                    : asset($logo);
                            }
                        @endphp
                        @if ($logo)
                            <div class="swiper-slide">
                                <div class="sp-partner-card">
                                    <img src="{{ $logoSrc }}" alt="Partner {{ $i }}">
                                </div>
                            </div>
                        @endif
                    @endfor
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
    {{-- ================= END TRAVEL PARTNERS ================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper === 'undefined') {
                console.error('Swiper library not found on page.');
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

    {{-- ================= PLACES AROUND ================= --}}
    <section class="place-one pt-5">
        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <div class="place-one__left">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <div class="section-title__tagline-box">
                                <span class="section-title__tagline">
                                    {{ $page->field('places.tagline', 'See Place') }}
                                </span>
                            </div>
                            <h2 class="section-title__title title-animation">
                                {{ $page->field('places.heading', 'Places Around The Hotel To Visit This Summer') }}
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="place-one__right">
                        <div class="row">
                            @php
                                $p1 = $page->field('places.place_1', '');
                                $p2 = $page->field('places.place_2', '');
                                $p1Src = $p1
                                    ? (str_starts_with($p1, 'uploads/')
                                        ? asset('storage/' . $p1)
                                        : asset($p1))
                                    : '';
                                $p2Src = $p2
                                    ? (str_starts_with($p2, 'uploads/')
                                        ? asset('storage/' . $p2)
                                        : asset($p2))
                                    : '';
                            @endphp
                            @if ($p1Src)
                                <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                                    <div class="place-one__single">
                                        <div class="place-one__img-box">
                                            <div class="place-one__img">
                                                <img src="{{ $p1Src }}" alt="">
                                                <div class="place-one__text"><span>enjoy the place</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if ($p2Src)
                                <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="200ms">
                                    <div class="place-one__single">
                                        <div class="place-one__img-box">
                                            <div class="place-one__img">
                                                <img src="{{ $p2Src }}" alt="">
                                                <div class="place-one__text"><span>enjoy the place</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @php
                    $p3 = $page->field('places.place_3', '');
                    $p4 = $page->field('places.place_4', '');
                    $p3Src = $p3 ? (str_starts_with($p3, 'uploads/') ? asset('storage/' . $p3) : asset($p3)) : '';
                    $p4Src = $p4 ? (str_starts_with($p4, 'uploads/') ? asset('storage/' . $p4) : asset($p4)) : '';
                @endphp
                @if ($p3Src)
                    <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="300ms">
                        <div class="place-one__single">
                            <div class="place-one__img-box">
                                <div class="place-one__img">
                                    <img src="{{ $p3Src }}" alt="">
                                    <div class="place-one__text"><span>enjoy the place</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if ($p4Src)
                    <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="400ms">
                        <div class="place-one__single">
                            <div class="place-one__img-box">
                                <div class="place-one__img">
                                    <img src="{{ $p4Src }}" alt="">
                                    <div class="place-one__text"><span>enjoy the place</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
    {{-- ================= END PLACES AROUND ================= --}}

    {{-- ================= TESTIMONIALS (Elfsight static) ================= --}}
    <section class="testimonial-one">
        <div class="container">
            <div class="testimonial-one__wrap">
                <script src="https://elfsightcdn.com/platform.js" async></script>
                <div class="elfsight-app-26889aa7-9325-4967-8938-ca641386c036" data-elfsight-app-lazy></div>
            </div>
        </div>
    </section>
    {{-- ================= END TESTIMONIALS ================= --}}
@endsection

@section('js')
@endsection
