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

        .place-gallery__item {
            height: 165px;
        }

        .place-gallery__large {
            height: 280px;
        }

        .place-gallery__small {
            height: 220px;
        }

        .place-gallery__wide {
            height: 260px;
        }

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
                font-size: 24px;
            }
.quick-icon {
    width: 35px;
    height: 35px;
        font-size: 15px;
}
            .rooms-subtitle {
                font-size: 16px;
            }

            .view-all-btn {
                width: 70%;
            }

            .room-image {
                height: 230px;
            }

            .room-name {
                font-size: 20px;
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
    {{-- =====================================================
         MAIN SLIDER — DYNAMIC
         ===================================================== --}}
    @if ($page)
        <section class="main-slider">
            <div class="swiper-container thm-swiper__slider"
                data-swiper-options='{"slidesPerView": 1, "loop": true,
                "effect": "fade",
                "pagination": {"el": "#main-slider-pagination", "type": "bullets", "clickable": true},
                "navigation": {"nextEl": "#main-slider__swiper-button-next", "prevEl": "#main-slider__swiper-button-prev"},
                "autoplay": {"delay": 8000}}'>
                <div class="swiper-wrapper">

                    @for ($i = 1; $i <= 3; $i++)
                        @php
                            $slideImg = $page->field("hero.slide{$i}_image", '');
                            $slideImgSrc = $slideImg
                                ? (str_starts_with($slideImg, 'uploads/')
                                    ? asset('storage/' . $slideImg)
                                    : asset($slideImg))
                                : asset('assets/images/resources/_DSC0697.JPG');

                            $btnLink = $page->field('hero.button_link', '/about');
                            if ($btnLink === '/about') {
                                $btnLink = route('page.about');
                            } elseif ($btnLink === '/rooms') {
                                $btnLink = route('page.rooms');
                            } elseif ($btnLink === '/services') {
                                $btnLink = route('page.services');
                            } elseif ($btnLink === '/contact') {
                                $btnLink = route('page.contact');
                            }
                        @endphp
                        <div class="swiper-slide">
                            <div class="main-slider__bg-box">
                                <div class="main-slider__bg" style="background-image: url('{{ $slideImgSrc }}');"></div>
                            </div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="main-slider__content">
                                            <h4 class="main-slider__sub-title">
                                                {{ $page->field("hero.slide{$i}_subtitle", 'Welcome to Sea Pearl') }}
                                            </h4>
                                            <h2 class="main-slider__title">
                                                {!! $page->field("hero.slide{$i}_title", 'Experience unforgettable luxury') !!}
                                            </h2>
                                            <p class="main-slider__text">
                                                {{ $page->field("hero.slide{$i}_text", '') }}
                                            </p>
                                            <div class="main-slider__btn-and-review-box">
                                                <div class="main-slider__btn-box">
                                                    <a href="{{ $btnLink }}" class="thm-btn">
                                                        {{ $page->field('hero.button_text', 'Discover More') }}
                                                    </a>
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
                                                            <h3 class="odometer"
                                                                data-count="{{ $page->field('hero.review_count', '2500') }}">
                                                                00</h3>
                                                            <span>{{ $page->field('hero.review_suffix', 'k+') }}</span>
                                                        </div>
                                                        <p class="main-slider__review-text">Reviews</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="swiper-pagination" id="main-slider-pagination"></div>
            </div>
        </section>
    @endif

    {{-- =====================================================
         ABOUT SECTION — DYNAMIC
         ===================================================== --}}
    {{-- =====================================================
     ABOUT SECTION — DYNAMIC (with tab gallery)
     ===================================================== --}}
    @if ($page)
        <section class="about-one">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="about-one__left"></div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-one__right">
                            <div class="section-title text-left sec-title-animation animation-style2">
                                <div class="section-title__tagline-box">
                                    <span class="section-title__tagline">
                                        {{ $page->field('about_us.tagline', 'About Us') }}
                                    </span>
                                </div>
                                <h2 class="section-title__title title-animation">
                                    {{ $page->field('about_us.heading', 'Welcome To Our Sea Pearl Homestay In The City.') }}
                                </h2>
                            </div>
                            <p class="about-one__text">
                                {{ $page->field('about_us.paragraph_1', '') }}
                            </p>
                            <div class="about-one__points-box">
                                <ul class="about-one__points-list list-unstyled">
                                    @foreach ([1, 2] as $n)
                                        @php
                                            $pIcon = $page->field("about_us.point_{$n}_icon", 'icon-star');
                                            $pText = $page->field("about_us.point_{$n}_text", '');
                                        @endphp
                                        @if ($pText)
                                            <li>
                                                <div class="icon"><span class="{{ $pIcon }}"></span></div>
                                                <p>{{ $pText }}</p>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                                <ul class="about-one__points-list list-unstyled">
                                    @foreach ([3, 4] as $n)
                                        @php
                                            $pIcon = $page->field("about_us.point_{$n}_icon", 'icon-star');
                                            $pText = $page->field("about_us.point_{$n}_text", '');
                                        @endphp
                                        @if ($pText)
                                            <li>
                                                <div class="icon"><span class="{{ $pIcon }}"></span></div>
                                                <p>{{ $pText }}</p>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>

                            {{-- =====================================================
                             TAB GALLERY — 5 images with click-to-change
                             ===================================================== --}}
                            @php
                                // Gallery images (5) — dynamic from page fields
                                $galleryTabs = [];
                                for ($g = 1; $g <= 5; $g++) {
                                    $img = $page->field("about_us.gallery_{$g}_image", '');
                                    $tag = $page->field("about_us.gallery_{$g}_tag", '');
                                    $tabId = $page->field("about_us.gallery_{$g}_tab_id", "about-tab-{$g}");

                                    if ($img) {
                                        $galleryTabs[] = [
                                            'image' => $img,
                                            'tag' => $tag,
                                            'tab' => $tabId,
                                        ];
                                    }
                                }

                                // Fallback — 5 default images if admin hasn't set
if (empty($galleryTabs)) {
    $defaults = [
        [
            'img' => 'assets/images/resources/about-one-king-room-img-1-1.jpg',
            'tag' => 'Outer View',
            'tab' => 'kingroom',
        ],
        [
            'img' => 'assets/images/resources/about-one-king-room-img-1-2.jpg',
            'tag' => 'Dining Lobby',
            'tab' => 'suitsroom',
        ],
        [
            'img' => 'assets/images/resources/about-one-king-room-img-1-3.jpg',
            'tag' => 'Dining Lobby',
            'tab' => 'lakeview',
        ],
        [
            'img' => 'assets/images/resources/about-one-king-room-img-1-4.jpg',
            'tag' => 'Reception',
            'tab' => 'cityview',
        ],
        [
            'img' => 'assets/images/resources/about-one-king-room-img-1-5.jpg',
            'tag' => 'Reception',
            'tab' => 'familyroom',
        ],
    ];
    foreach ($defaults as $d) {
        $galleryTabs[] = [
            'image' => $d['img'],
            'tag' => $d['tag'],
            'tab' => $d['tab'],
                                        ];
                                    }
                                }
                            @endphp
                            @if (count($galleryTabs) > 0)
                                <div class="about-one__main-tab-box tabs-box">
                                    <ul class="tab-buttons list-unstyled">
                                        @foreach ($galleryTabs as $i => $g)
                                            @php
                                                $gImg = str_starts_with($g['image'], 'uploads/')
                                                    ? asset('storage/' . $g['image'])
                                                    : asset($g['image']);
                                            @endphp
                                            <li data-tab="#{{ $g['tab'] }}"
                                                class="tab-btn {{ $i === 0 ? 'active-btn' : '' }}">
                                                <div class="about-one__main-tab-img">
                                                    @if (!empty($g['tag']))
                                                        <div class="about-one__main-tab-tag">
                                                            <span>{{ $g['tag'] }}</span>
                                                        </div>
                                                    @endif
                                                    <img src="{{ $gImg }}" alt="">
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="tabs-content">
                                        @foreach ($galleryTabs as $i => $g)
                                            @php
                                                $gImg = str_starts_with($g['image'], 'uploads/')
                                                    ? asset('storage/' . $g['image'])
                                                    : asset($g['image']);
                                            @endphp
                                            <div class="tab {{ $i === 0 ? 'active-tab' : '' }}" id="{{ $g['tab'] }}">
                                                <div class="about-one__img-box">
                                                    <div class="about-one__img">
                                                        <img src="{{ $gImg }}" alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    {{-- =====================================================
         EXCLUSIVE OFFERS — DYNAMIC
         ===================================================== --}}
    @if ($exclusiveOffers->count() > 0)
        <section class="offer-two">
            <div class="container">
                <div class="section-title text-center sec-title-animation animation-style1">
                    <div class="section-title__tagline-box">
                        <span class="section-title__tagline">
                            {{ $page->field('exclusive_offers.tagline', 'Exclusive Offers') }}
                        </span>
                    </div>
                    <h2 class="section-title__title title-animation">
                        {!! $page->field('exclusive_offers.heading', 'Special Deals Just for <span>You</span>') !!}
                    </h2>
                </div>

                <div class="row g-4">
                    @foreach ($exclusiveOffers as $i => $offer)
                        @php
                            $imgSrc = str_starts_with($offer->image, 'uploads/')
                                ? asset('storage/' . $offer->image)
                                : asset($offer->image);

                            $link = $offer->link;
                            if ($link === '/rooms') {
                                $link = route('page.rooms');
                            } elseif ($link === '/about') {
                                $link = route('page.about');
                            } elseif ($link === '/services') {
                                $link = route('page.services');
                            } elseif ($link === '/contact') {
                                $link = route('page.contact');
                            }
                        @endphp
                        <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ 100 * ($i + 1) }}ms">
                            <a href="{{ $link }}" target="{{ $offer->link_target ?? '_self' }}"
                                style="text-decoration:none;">
                                <div class="offer-two__single1 offer-image-card">
                                    <img src="{{ $imgSrc }}" alt="{{ $offer->title }}" class="img-fluid w-100">
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ROOMS SECTION -->
    <section class="rooms-section mb-5">
        <div class="container px-lg-5 px-3">
            <div class="row align-items-center mb-5">
                <div class="col-lg-8">
                    <div class="section-eyebrow">
                        {{ $page->field('rooms.eyebrow', 'SEA PEARL HOME STAY') }}
                        <span class="section-line"></span>
                    </div>
                    <h2 class="rooms-title">
                        {!! $page->field('rooms.heading', 'Our Rooms & <span>Suites</span>') !!}
                    </h2>
                    <p class="rooms-subtitle">
                        {{ $page->field('rooms.subheading', 'Comfortable stays with modern amenities and warm hospitality. Choose the perfect room for your stay.') }}
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('page.rooms') }}" class="view-all-btn">
                        <i class="bi bi-grid"></i> {{ $page->field('rooms.button_text', 'View All Rooms') }}
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($rooms as $room)
                    @php
                        $firstImg = $room->featured_image ?? ($room->images[0] ?? null);
                        $imgSrc = $firstImg
                            ? (str_starts_with($firstImg, 'uploads/')
                                ? asset('storage/' . $firstImg)
                                : asset($firstImg))
                            : asset('assets/images/resources/about1.png');
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <div class="room-card">
                            <div class="room-image">
                                <img src="{{ $imgSrc }}" alt="{{ $room->name }}">

                                @if ($room->offer)
                                    <div class="offer-badge">{{ $room->offer }}</div>
                                @endif

                                <div class="room-quick-features">
                                    <div class="quick-icon"><i class="bi bi-wifi"></i></div>
                                    <div class="quick-icon"><i class="bi bi-tv"></i></div>
                                    <div class="quick-icon"><i class="bi bi-cup-hot"></i></div>
                                </div>

                                <div class="price-box">
                                    @if ($room->old_price)
                                        <span class="old-price">{{ $room->old_price }}</span>
                                    @endif
                                    <span class="new-price">{{ $room->price }}</span>
                                    <span class="price-night">/ night</span>
                                </div>
                            </div>

                            <div class="room-card-body">
                                <div class="room-heading-wrap">
                                    <div class="room-main-icon"><i class="bi bi-people"></i></div>
                                    <div>
                                        <h3 class="room-name">{{ $room->name }}</h3>
                                        <p class="room-description">
                                            {{ \Illuminate\Support\Str::limit($room->description, 80) }}</p>
                                    </div>
                                </div>

                                <div class="room-meta d-flex justify-content-between">
                                    @if ($room->size)
                                        <div class="meta-item">
                                            <i class="bi bi-aspect-ratio"></i>
                                            <span>{{ $room->size }}</span>
                                        </div>
                                    @endif
                                    @if ($room->base_adults)
                                        <div class="meta-item">
                                            <i class="bi bi-person"></i>
                                            <span>{{ $room->base_adults }} Adults</span>
                                        </div>
                                    @endif
                                    @if ($room->bed)
                                        <div class="meta-item">
                                            <span class="icon-bed"></span>
                                            <span>{{ $room->bed }}</span>
                                        </div>
                                    @endif
                                </div>

                                <a href="{{ route('page.roomdetails', $room->slug) }}" class="details-btn">
                                    View Details
                                    <span><i class="bi bi-arrow-right"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ACTIVITIES SECTION -->
    <section class="services-one">
        <div class="services-one__bg-color wow fadeInUp" data-wow-delay="300ms"></div>
        <div class="container">
            <div class="our-rooms__top">
                <div class="our-rooms__top-left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">
                                {{ $page->field('activities.tagline', 'Activities') }}
                            </span>
                        </div>
                        <h2 class="section-title__title title-animation">
                            {!! $page->field('activities.heading', 'Our <span>Activities</span>') !!}
                        </h2>
                    </div>
                </div>
                <div class="our-rooms__top-right">
                    <div class="our-rooms__btn-box">
                        <a href="{{ route('page.activity') }}" class="thm-btn">
                            {{ $page->field('activities.button_text', 'View All Activity') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="services-one__carousel swiper-container">
                <div class="swiper-wrapper">
                    @foreach ($activities as $activity)
                        @php
                            $imgSrc = str_starts_with($activity->image, 'uploads/')
                                ? asset('storage/' . $activity->image)
                                : asset($activity->image);

                            $waNumber = '919933272874';
                            $waText = urlencode($activity->whatsapp_message ?? $activity->title);
                            $waLink = "https://wa.me/{$waNumber}?text={$waText}";
                        @endphp
                        <div class="swiper-slide">
                            <div class="services-one__single" style="position: relative;">
                                <div class="services-one__img-box" style="position: relative;">
                                    @if ($activity->category_label)
                                        <div class="services-heading-overlay"
                                            style="position:absolute; top:15px; left:15px;
                                                background: linear-gradient(135deg, var(--gold-dark), #c9953f80);
                                                color:#fff; padding:6px 12px; font-size:13px;
                                                font-weight:600; border-radius:5px; z-index:10;">
                                            {{ $activity->category_label }}
                                        </div>
                                    @endif
                                    <div class="services-one__img">
                                        <img src="{{ $imgSrc }}" alt="{{ $activity->title }}"
                                            style="width:100%; border-radius:10px;">
                                    </div>
                                </div>
                                <div class="services-one__content">
                                    <div class="services-one__icon">
                                        <i class="{{ $activity->icon ?? 'fas fa-ship' }}"
                                            style="font-size:20px; color:#B98432;"></i>
                                    </div>
                                    <h3 class="services-one__title">{{ $activity->title }}</h3>
                                    <p class="services-one__text">{{ $activity->description }}</p>
                                    @if ($activity->show_price && $activity->price)
                                        <h3 class="room-details__price">
                                            <span>{{ $activity->price_label ?? 'Price' }}: </span>{{ $activity->price }}
                                        </h3>
                                    @endif
                                    <div class="services-one__btn-box">
                                        <a href="{{ $waLink }}" class="thm-btn" target="_blank">
                                            {{ $activity->button_text ?? 'Book Now' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================
     SPECIAL OFFERS SECTION (with tabs) — DYNAMIC
     ===================================================== --}}
    @if ($specialOffers->count() > 0)
        <section class="gallery-two">
            <div class="gallery-two__shape-1"></div>
            <div class="container">
                <div class="section-title text-center sec-title-animation animation-style1">
                    <div class="section-title__tagline-box">
                        <span class="section-title__tagline">
                            {{ $page->field('special_offers.tagline', 'Special Offers') }}
                        </span>
                    </div>
                    <h2 class="section-title__title title-animation">
                        {!! $page->field('special_offers.heading', 'Deals crafted for every<br>season <span>book & save</span>') !!}
                    </h2>
                </div>

                {{-- TABS --}}
               <ul class="gallery-filter style1 custom-offer-filter list-unstyled">
                    @php
                        $firstTab = true;
                        $tabLabels = [
                            'summer' => $page->field('special_offers.tab_summer_label', 'Summer Special'),
                            'festive' => $page->field('special_offers.tab_festive_label', 'Festive Offer'),
                            'honeymoon' => $page->field('special_offers.tab_honeymoon_label', 'Honeymoon Package'),
                            'earlybird' => $page->field('special_offers.tab_earlybird_label', 'Early Bird Deal'),
                        ];
                    @endphp

                    @foreach ($tabLabels as $key => $label)
                        @if (isset($specialOffers[$key]) && $specialOffers[$key]->count() > 0)
                            <li class="{{ $firstTab ? 'active' : '' }}" data-tab="{{ $key }}"
                                data-category="{{ $key }}"
                                onclick="offerFilterSwitch(this, '{{ $key }}')">
                                <span class="filter-text">{{ $label }}</span>
                            </li>
                            @php $firstTab = false; @endphp
                        @endif
                    @endforeach
                </ul>

                {{-- FILTER ITEMS --}}
                <div class="custom-offer-layout">
                    @foreach ($tabLabels as $key => $label)
                        @if (isset($specialOffers[$key]))
                            @foreach ($specialOffers[$key] as $idx => $offer)
                                @php
                                    $imgSrc = str_starts_with($offer->image, 'uploads/')
                                        ? asset('storage/' . $offer->image)
                                        : asset($offer->image);

                                    $link = $offer->link;
                                    if ($link === '/rooms') {
                                        $link = route('page.rooms');
                                    } elseif ($link === '/about') {
                                        $link = route('page.about');
                                    } elseif ($link === '/services') {
                                        $link = route('page.services');
                                    } elseif ($link === '/contact') {
                                        $link = route('page.contact');
                                    }

                                    // ✅ Pehli category ke items visible initially
                                    $showInitially = $key === 'summer' || $loop->parent->first;
                                @endphp
                                <div class="filter-item" data-category="{{ $key }}"
                                    style="{{ $showInitially ? '' : 'display:none;' }}">
                                    <a href="{{ $link }}" target="{{ $offer->link_target ?? '_self' }}"
                                        style="text-decoration:none;">
                                        <div class="gallery-two__single">
                                            <div class="gallery-two__image">
                                                <img src="{{ $imgSrc }}" alt="{{ $offer->title }}">
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif



    <!-- Testimonials -->
    <section class="testimonial-one">
        <div class="container">
            <div class="testimonial-one__wrap">
                <script src="https://elfsightcdn.com/platform.js" async></script>
                <div class="elfsight-app-26889aa7-9325-4967-8938-ca641386c036" data-elfsight-app-lazy></div>
            </div>
        </div>
    </section>

    <!-- BLOGS SECTION -->
    <section class="blog-page blog-page-three">
        <div class="container">
            <div class="our-rooms__top">
                <div class="our-rooms__top-left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">
                                {{ $page->field('blogs.tagline', 'Blogs') }}
                            </span>
                        </div>
                        <h2 class="section-title__title title-animation">
                            {!! $page->field('blogs.heading', 'Our <span>Blogs</span>') !!}
                        </h2>
                    </div>
                </div>
                <div class="our-rooms__top-right">
                    <div class="our-rooms__btn-box">
                        <a href="{{ route('page.blogs') }}" class="thm-btn">
                            {{ $page->field('blogs.button_text', 'View All blogs') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($blogs as $blog)
                    @php
                        $imgSrc = str_starts_with($blog->featured_image, 'uploads/')
                            ? asset('storage/' . $blog->featured_image)
                            : asset($blog->featured_image);
                    @endphp
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="{{ $imgSrc }}" alt="{{ $blog->title }}">
                                </div>
                                @if ($blog->published_at)
                                    <div class="blog-three__date">
                                        <p>
                                            {{ $blog->published_at->format('d') }}
                                            <span>{{ $blog->published_at->format('M') }}</span>
                                        </p>
                                    </div>
                                @endif
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon"><span class="icon-user"></span></div>
                                        <p>{{ $blog->author ?? 'Admin' }}</p>
                                    </li>
                                    <li>
                                        <div class="icon"><span class="far fa-comments"></span></div>
                                        <p>{{ $blog->comments_count ?? 0 }} comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title">
                                    <a href="{{ route('page.blogDetails', $blog->slug) }}">
                                        {{ \Illuminate\Support\Str::limit($blog->title, 50) }}
                                    </a>
                                </h3>
                                <div class="blog-three__read-more">
                                    <a href="{{ route('page.blogDetails', $blog->slug) }}">
                                        read more <span class="icon-right-arrow"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        // =========================
        // FILTER FUNCTION
        // =========================
        function offerFilterSwitch(el, tab) {
            // 1. Sab filter-items hide
            document.querySelectorAll('.custom-offer-layout .filter-item').forEach(function(item) {
                item.style.display = 'none';
            });

            // 2. Sirf clicked category ke items show
            document.querySelectorAll('.custom-offer-layout .filter-item[data-category="' + tab + '"]').forEach(function(item) {
                item.style.display = 'block';   // block, not ''
            });

            // 3. Tabs active toggle
            if (el && el.parentElement) {
                el.parentElement.querySelectorAll('li').forEach(function(t) {
                    t.classList.remove('active');
                });
                el.classList.add('active');
            }
        }

        window.offerFilterSwitch = offerFilterSwitch;

        // =========================
        // AUTO-ACTIVATE FIRST TAB
        // =========================
        document.addEventListener('DOMContentLoaded', function() {
            var firstTab = document.querySelector('.custom-offer-filter li[data-tab]');
            if (firstTab) {
                var tabKey = firstTab.getAttribute('data-tab');
                offerFilterSwitch(firstTab, tabKey);
            }
        });
    </script>

    <style>
        /* =========================
           CUSTOM OFFER LAYOUT
           ========================= */
        .custom-offer-layout {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 24px !important;
            position: static !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .custom-offer-layout > .filter-item {
            position: static !important;
            left: auto !important;
            top: auto !important;
            transform: none !important;
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            padding: 0 !important;
            margin: 0 !important;
            display: block;
        }

        .custom-offer-layout .gallery-two__image {
            width: 100%;
            height: 250px;
            overflow: hidden;
        }

        .custom-offer-layout .gallery-two__image img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            display: block !important;
        }

        /* Responsive */
        @media (max-width: 1199px) {
            .custom-offer-layout {
                grid-template-columns: repeat(3, 1fr) !important;
            }
        }
        @media (max-width: 767px) {
            .custom-offer-layout {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
        @media (max-width: 480px) {
            .custom-offer-layout {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection