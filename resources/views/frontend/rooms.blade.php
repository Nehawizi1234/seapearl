@extends('frontend.includes.layout')

@section('css')
    <style>
      
        :root {
            --room-gold: #b98432;
            --room-gold-dark: #9b6820;
            --room-text: #191628;
            --room-muted: #69707a;
            --room-border: #e4e0da;
            --room-white: #ffffff;
        }

        .sp-rooms-page {
            padding: 55px 0 70px;
            background: #fff;
        }

        .sp-rooms-container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .sp-room-card {
            width: 100%;
            display: flex;
            min-height: 255px;
            margin-bottom: 24px;
            background: var(--room-white);
            border: 1px solid var(--room-border);
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            transition: .25s ease;
        }

        .sp-room-card:hover {
            border-color: rgba(185, 132, 50, .55);
            box-shadow: 0 8px 24px rgba(25, 22, 40, .07);
        }

        .sp-room-image {
            width: 52%;
            min-width: 52%;
            height: 271px;
            overflow: hidden;
            background: #f5f5f5;
        }

        .sp-room-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center;
            transition: transform .45s ease;
        }

        .sp-room-card:hover .sp-room-image img {
            transform: scale(1.025);
        }

        .sp-room-content {
            width: 48%;
            padding: 20px 24px 18px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .sp-room-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
        }

        .sp-room-title {
            margin: 0;
            padding: 0;
            color: var(--room-text);
            font-family: "Georgia", serif;
            font-size: 24px;
            font-weight: 500;
            line-height: 1.2;
        }

        .sp-room-title a {
            color: inherit;
            text-decoration: none;
        }

        .sp-room-title a:hover {
            color: var(--room-gold);
        }

        .sp-room-view-btn {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 14px;
            background: var(--room-gold);
            color: #fff !important;
            border-radius: 3px;
            text-decoration: none !important;
            font-family: "Poppins", sans-serif;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s ease;
        }

        .sp-room-view-btn:hover {
            background: var(--room-gold-dark);
            color: #fff !important;
        }

        .sp-room-rating {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 7px;
        }

        .sp-room-stars {
            color: var(--room-gold);
            font-size: 13px;
            letter-spacing: 1px;
            line-height: 1;
        }

        .sp-room-rating-text {
            color: var(--room-muted);
            font-family: "Poppins", sans-serif;
            font-size: 10.5px;
            line-height: 1.3;
        }

        .sp-room-price {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 10px;
            padding: 0;
            background: transparent;
            box-shadow: none;
            min-width: 0;
        }

        .sp-room-offer {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 9px;
            margin-right: 3px;
            background: var(--room-gold);
            color: #fff;
            border-radius: 2px;
            font-family: "Poppins", sans-serif;
            font-size: 9px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .sp-room-old-price {
            color: #000;
            font-family: "Poppins", sans-serif;
            font-size: 15px;
            text-decoration: line-through;
            line-height: 1.2;
        }

        .sp-room-current-price {
            color: var(--room-gold);
            font-family: "Poppins", sans-serif;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.15;
        }

        .sp-room-night {
            color: var(--room-text);
            font-family: "Poppins", sans-serif;
            font-size: 11px;
            font-weight: 500;
        }

        .sp-room-details-title {
            margin: 12px 0 7px;
            color: var(--room-text);
            font-family: "Georgia", serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
        }

        .sp-room-details {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 9px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .sp-room-detail {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 7px;
            border: 1px solid #e1ddd7;
            background: #fff;
            color: var(--room-muted);
            font-family: "Poppins", sans-serif;
            font-size: 9.5px;
            line-height: 1;
            white-space: nowrap;
        }

        .sp-room-detail i {
            color: var(--room-gold);
            font-size: 10px;
        }

        .sp-room-detail strong {
            color: var(--room-text);
            font-weight: 600;
        }

        .sp-room-description {
            margin: 11px 0 0;
            padding: 0 0 10px;
            border-bottom: 1px solid var(--room-border);
            color: var(--room-muted);
            font-family: "Poppins", sans-serif;
            font-size: 10.5px;
            line-height: 1.55;
        }

        .sp-room-services {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 17px;
            margin-top: 9px;
        }

        .sp-room-service {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--room-muted);
            font-family: "Poppins", sans-serif;
            font-size: 10px;
            line-height: 1.2;
        }

        .sp-room-service i {
            color: var(--room-gold);
            font-size: 12px;
        }

        /* Sold out badge */
        .sp-sold-out-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #dc3545;
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 5;
        }

        @media (max-width: 991px) {
            .sp-rooms-page {
                padding: 45px 0 60px;
            }

            .sp-room-card {
                min-height: 240px;
            }

            .sp-room-image {
                width: 50%;
                min-width: 50%;
                height: 240px;
            }

            .sp-room-content {
                width: 50%;
                padding: 18px 18px 16px;
            }

            .sp-room-title {
                font-size: 21px;
            }

            .sp-room-view-btn {
                min-height: 35px;
                padding: 7px 10px;
                font-size: 10px;
            }

            .sp-room-detail {
                font-size: 9px;
                padding: 5px 6px;
            }

            .sp-room-description {
                font-size: 9.5px;
            }

            .sp-room-services {
                gap: 12px;
            }
        }

        @media (max-width: 767px) {
            .sp-rooms-page {
                padding: 38px 0 50px;
            }

            .sp-rooms-container {
                padding: 0 14px;
            }

            .sp-room-card {
                display: block;
                min-height: auto;
                margin-bottom: 20px;
            }

            .sp-room-image {
                width: 100%;
                min-width: 100%;
                height: 220px;
            }

            .sp-room-content {
                width: 100%;
                padding: 17px 16px 18px;
            }

            .sp-room-title {
                font-size: 21px;
            }

            .sp-room-top {
                gap: 10px;
            }

            .sp-room-rating {
                margin-top: 6px;
            }

            .sp-room-price {
                margin-top: 9px;
            }

            .sp-room-current-price {
                font-size: 21px;
            }

            .sp-room-details-title {
                margin-top: 11px;
            }

            .sp-room-description {
                font-size: 10px;
            }
        }

        @media (max-width: 480px) {
            .sp-room-image {
                height: 205px;
            }

            .sp-room-content {
                padding: 16px 14px 17px;
            }

            .sp-room-top {
                display: flex;
                align-items: flex-start;
            }

            .sp-room-title {
                font-size: 19px;
            }

            .sp-room-view-btn {
                min-height: 33px;
                padding: 6px 9px;
                font-size: 9px;
            }

            .sp-room-details {
                gap: 5px;
            }

            .sp-room-detail {
                font-size: 8.8px;
            }

            .sp-room-services {
                gap: 10px;
            }
        }
    </style>
@endsection

@section('content')
    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header__bg"
            style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }});"></div>
        <div class="container">
            <div class="page-header__inner">
                <h3>Rooms</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="{{ route('page.main') }}">Home</a></li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>Rooms</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <section class="sp-rooms-page">
        <div class="sp-rooms-container">
            @forelse ($rooms as $room)
               @php
    $firstImg = $room->featured_image ?? ($room->images[0] ?? null);
    $imgSrc = $firstImg
        ? (str_starts_with($firstImg, 'uploads/')
            ? asset('storage/' . $firstImg)
            : asset($firstImg))
        : asset('assets/images/resources/about1.png');
@endphp
                <article class="sp-room-card">
                    <div class="sp-room-image">
                        <img src="{{ $imgSrc }}" alt="{{ $room->name }}">
                    </div>

                    <div class="sp-room-content">
                        <div class="sp-room-top">
                            <h2 class="sp-room-title">
                                <a href="{{ route('page.roomdetails', $room->slug) }}">
                                    {{ $room->name }}
                                </a>
                            </h2>
                            <a href="{{ route('page.roomdetails', $room->slug) }}" class="sp-room-view-btn">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="sp-room-rating">
                            <span class="sp-room-stars">★★★★★</span>
                            <span class="sp-room-rating-text">
                                {{ $room->rating }} Based on {{ $room->reviews }}
                            </span>
                        </div>

                        <div class="sp-room-price">
                            @if ($room->offer)
                                <span class="sp-room-offer">{{ $room->offer }}</span>
                            @endif
                            @if ($room->old_price)
                                <span class="sp-room-old-price">{{ $room->old_price }}</span>
                            @endif
                            <span class="sp-room-current-price">{{ $room->price }}</span>
                            <span class="sp-room-night">/ night</span>
                        </div>

                        <h4 class="sp-room-details-title">Room Details:</h4>
                        <ul class="sp-room-details">
                            @if ($room->size)
                                <li class="sp-room-detail">
                                    <i class="fas fa-expand"></i>
                                    Room size: <strong>{{ $room->size }}</strong>
                                </li>
                            @endif
                            @if ($room->base_adults)
                                <li class="sp-room-detail">
                                    <i class="fas fa-user"></i>
                                    Adults: <strong>{{ $room->base_adults }}</strong>
                                </li>
                            @endif
                            @if ($room->bed)
                                <li class="sp-room-detail">
                                    <i class="fas fa-bed"></i>
                                    Bed: <strong>{{ $room->bed }}</strong>
                                </li>
                            @endif
                            @if ($room->max_guests)
                                <li class="sp-room-detail">
                                    <i class="fas fa-users"></i>
                                    Max Guests: <strong>{{ $room->max_guests }}</strong>
                                </li>
                            @endif
                        </ul>

                        @if ($room->description)
                            <p class="sp-room-description">{{ $room->description }}</p>
                        @endif

                        <div class="sp-room-services">
                            @foreach ($room->amenities->take(3) as $am)
                                <span class="sp-room-service">
                                    <i class="{{ $am->icon }}"></i>
                                    {{ $am->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @empty
                <div class="text-center py-5">
                    <p class="text-muted">No rooms available.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection

@section('js')
@endsection
