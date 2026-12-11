@extends('frontend.includes.layout')

@section('css')
    <style>
        :root {
            --sp-gold: #c58a2b;
            --sp-gold-dark: #a96f18;
            --sp-navy: #102445;
            --sp-text: #26344d;
            --sp-light: #f8f6f1;
            --sp-border: #e9e4da;
        }

        .sp-hero-book-wrap {
            display: flex;
            justify-content: left;
            gap: 12px;
        }

        .sp-room-hero {
            position: relative;
            min-height: 360px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .sp-room-hero-content {
            text-align: center;
            color: #fff;
            padding: 100px 20px 55px;
        }

        .sp-room-hero h1 {
            margin: 0;
            color: #fff;
            font-family: Georgia, serif;
            font-size: 58px;
            line-height: 1.1;
            font-weight: 500;
            text-transform: uppercase;
        }

        .sp-room-hero-line {
            width: 260px;
            height: 2px;
            background: var(--sp-gold);
            margin: 22px auto 15px;
        }

        .sp-room-hero p {
            margin: 0;
            color: #fff;
            font-size: 20px;
            letter-spacing: .5px;
        }

        .sp-room-page {
            background: #fff;
            padding: 35px 0 70px;
        }

        .sp-room-container {
            width: min(1450px, calc(87% - 40px));
            margin: auto;
        }

        .sp-room-card {
            padding: 30px 0px;
        }

        .sp-room-top {
            display: grid;
            grid-template-columns: 57% 43%;
        }

        .sp-gallery {
            padding: 15px;
            min-width: 0;
        }

        .sp-main-image-wrap {
            position: relative;
            width: 100%;
            height: 390px;
            overflow: hidden;
            border-radius: 12px;
            background: #f4f4f4;
        }

        .sp-main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sp-fullscreen {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: rgba(0, 0, 0, .60);
            color: #fff;
            cursor: pointer;
            font-size: 18px;
        }

        .sp-thumbnails {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .sp-thumb {
            width: 100%;
            height: 75px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: .2s;
        }

        .sp-thumb:hover,
        .sp-thumb.active {
            border-color: var(--sp-gold);
        }

        .sp-room-info {
            padding: 22px 24px;
            border-left: 0;
            display: flex;
            flex-direction: column;
        }

        .sp-room-info h2 {
            margin: 0 0 12px;
            color: var(--sp-navy);
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: 500;
        }

        .sp-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .sp-stars {
            color: var(--sp-gold);
            font-size: 18px;
            letter-spacing: 1px;
        }

        .sp-rating-text {
            color: var(--sp-text);
            font-size: 14px;
        }

        .sp-price-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--sp-border);
        }

        .sp-offer {
            background: var(--sp-gold);
            color: #fff;
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
        }

        .sp-current-price {
            color: var(--sp-gold);
            font-size: 34px;
            font-weight: 700;
        }

        .sp-old-price {
            color: #999;
            text-decoration: line-through;
            font-size: 17px;
        }

        .sp-night {
            color: var(--sp-navy);
            font-weight: 600;
        }

        .sp-tax {
            width: 100%;
            color: #777;
            font-size: 12px;
        }

        .sp-quick-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            margin: 18px 0;
            border-bottom: 1px solid var(--sp-border);
        }

        .sp-quick-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 8px;
            color: var(--sp-navy);
            font-size: 15px;
        }

        .sp-quick-item i {
            color: var(--sp-gold);
            font-size: 20px;
            width: 25px;
            text-align: center;
        }

        .sp-room-description {
            color: #34415a;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .sp-stay-box {
            margin-top: 12px;
        }

        .sp-stay-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--sp-navy);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .sp-stay-title i {
            color: var(--sp-gold);
        }

        .sp-stay-row {
            display: grid;
            grid-template-columns: 1.02fr 1.02fr .72fr .72fr .90fr 1.08fr;
            align-items: stretch;
            border: 1px solid #e8e8e8;
            border-radius: 7px;
            background-color: #F7F3ED;
            overflow: hidden;
        }

        .sp-stay-field {
            min-width: 0;
            padding: 8px 10px 7px;
            border-right: 1px solid #e8e8e8;
        }

        .sp-stay-field:last-of-type {
            border-right: 0;
        }

        .sp-stay-label {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--sp-navy);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .sp-stay-label i {
            color: var(--sp-gold);
        }

        .sp-date-input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--sp-navy);
            font-size: 13px;
            font-weight: 600;
            padding: 0;
            min-height: 22px;
        }

        .sp-counter {
            display: inline-flex;
            align-items: center;
            gap: 0;
            border: 1px solid #e1e1e1;
            border-radius: 5px;
            overflow: hidden;
            background: #fff;
        }

        .sp-counter button {
            width: 28px;
            height: 28px;
            border: 0;
            background: #fff;
            color: var(--sp-navy);
            font-size: 14px;
            line-height: 1;
            cursor: pointer;
        }

        .sp-counter span {
            min-width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-left: 1px solid #e8e8e8;
            border-right: 1px solid #e8e8e8;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: var(--sp-navy);
        }

        .sp-stay-book {
            display: flex;
            align-items: center;
            padding: 7px 9px;
            background: #F7F3ED;
        }

        .sp-stay-book button {
            width: 100%;
            min-height: 38px;
            border: 0;
            border-radius: 5px;
            background: var(--sp-gold);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .sp-stay-note {
            color: #777;
            font-size: 9px;
            margin-top: 5px;
        }

        .sp-detail-box {
            margin-top: 22px;
            background: #fff;
            border: 1px solid var(--sp-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(20, 35, 60, .06);
        }

        .sp-detail-tabs {
            display: flex;
            gap: 20px;
            border-bottom: 1px solid var(--sp-border);
            padding: 0 20px;
            background: #f7f3ed;
        }

        .sp-detail-tab {
            position: relative;
            border: 0;
            color: var(--sp-navy);
            padding: 16px 6px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            background: transparent;
        }

        .sp-detail-tab i {
            color: var(--sp-gold);
            margin-right: 8px;
        }

        .sp-detail-tab.active {
            color: var(--sp-gold-dark);
        }

        .sp-detail-tab.active::after {
            content: "";
            position: absolute;
            left: 12%;
            right: 12%;
            bottom: 0;
            height: 2px;
            background: var(--sp-gold);
        }

        .sp-tab-content {
            display: none;
            padding: 35px;
        }

        .sp-tab-content.active {
            display: block;
        }

        .sp-content-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 40px;
        }

        .sp-content-title {
            color: var(--sp-navy);
            font-family: Georgia, serif;
            font-size: 25px;
            margin: 0 0 12px;
        }

        .sp-title-line {
            width: 45px;
            height: 2px;
            background: var(--sp-gold);
            margin-bottom: 20px;
        }

        .sp-content-text {
            color: #34415a;
            line-height: 1.9;
            font-size: 15px;
            margin-bottom: 14px;
        }

        .sp-room-facts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            background: #faf7f1;
            border-radius: 10px;
            padding: 18px;
            margin-top: 22px;
        }

        .sp-fact {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--sp-navy);
            font-size: 14px;
        }

        .sp-fact i {
            color: var(--sp-gold);
            width: 22px;
            text-align: center;
        }

        .sp-content-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 10px;
        }

        .sp-amenities-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .sp-amenity {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 12px;
            border: 1px solid var(--sp-border);
            border-radius: 8px;
            color: var(--sp-navy);
            font-size: 14px;
            background: #fff;
        }

        .sp-amenity i {
            color: var(--sp-gold);
            font-size: 18px;
        }

        .sp-services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .sp-service {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px;
            color: var(--sp-navy);
            border-bottom: 1px solid var(--sp-border);
            font-size: 14px;
        }

        .sp-service i {
            color: var(--sp-gold);
        }

        /* Rate plans */
        .sp-rateplan-section {
            margin-top: 25px;
        }

        .sp-rateplan-heading {
            margin-bottom: 14px;
        }

        .sp-rateplan-heading h3 {
            color: var(--sp-navy);
            font-family: Georgia, serif;
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .sp-rateplan-heading span {
            color: #777;
            font-size: 12.5px;
        }

        .sp-rateplan-panel {
            display: grid;
            grid-template-columns: 230px 1fr;
            background: #fff;
            border: 1px solid var(--sp-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(20, 35, 60, .06);
        }

        .sp-rp-overview {
            border-right: 1px solid var(--sp-border);
        }

        .sp-rp-overview-img {
            position: relative;
            height: 130px;
        }

        .sp-rp-overview-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sp-rp-overview-body {
            padding: 14px 16px;
        }

        .sp-rp-overview-body h4 {
            font-size: 15px;
            color: var(--sp-navy);
            font-weight: 700;
            margin-bottom: 9px;
        }

        .sp-rp-facts {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 11px;
        }

        .sp-rp-facts span {
            font-size: 11.5px;
            color: var(--sp-text);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .sp-rp-facts i {
            color: var(--sp-gold);
            width: 13px;
            text-align: center;
        }

        .sp-rp-divider {
            border-top: 1px solid var(--sp-border);
            margin: 11px 0;
        }

        .sp-rp-amenities {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 8px;
            margin-bottom: 11px;
        }

        .sp-rp-amenities span {
            font-size: 10.5px;
            color: var(--sp-text);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sp-rp-amenities i {
            color: var(--sp-gold);
            font-size: 10px;
        }

        .sp-rp-link {
            font-size: 11px;
            color: var(--sp-gold-dark);
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 12px;
        }

        .sp-rp-note {
            background: var(--sp-light);
            border: 1px solid var(--sp-border);
            border-radius: 7px;
            padding: 10px 11px;
            font-size: 10.5px;
            color: #556;
            line-height: 1.5;
        }

        .sp-rp-note strong {
            display: block;
            color: var(--sp-navy);
            margin-bottom: 2px;
            font-size: 11px;
        }

        .sp-rp-rows {
            display: flex;
            flex-direction: column;
        }

        .sp-rp-row {
            position: relative;
            display: grid;
            grid-template-columns: 104px 1fr auto auto;
            gap: 18px;
            align-items: center;
            padding: 16px 18px;
            border-bottom: 1px solid var(--sp-border);
            transition: .15s;
        }

        .sp-rp-row:last-child {
            border-bottom: 0;
        }

        .sp-rp-row:hover {
            background: #fdfbf7;
        }

        .sp-rp-row.recommended {
            background: #fffdf7;
        }

        .sp-rp-row-badge {
            position: absolute;
            top: 6px;
            left: 18px;
            background: var(--sp-gold);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 9px;
            border-radius: 4px;
            letter-spacing: .3px;
        }

        .sp-rp-row-img {
            width: 106px;
            height: 103px;
            border-radius: 7px;
            overflow: hidden;
            flex: none;
        }

        .sp-rp-row-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sp-rp-row-mid h5 {
            font-size: 15px;
            color: var(--sp-navy);
            font-weight: 700;
            margin-bottom: 6px;
        }

        .sp-rp-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 6px;
            padding: 0;
        }

        .sp-rp-features li {
            font-size: 11.5px;
            color: #556;
            display: flex;
            gap: 7px;
            align-items: center;
            line-height: 1.4;
        }

        .sp-rp-features li i {
            color: var(--sp-gold);
            font-size: 5px;
            margin: 0;
            flex: none;
            line-height: 1.3;
        }

        .sp-rp-price-col {
            text-align: right;
            min-width: 130px;
            padding-right: 18px;
            border-right: 1px solid var(--sp-border);
        }

        .sp-rp-strike {
            font-size: 11.5px;
            color: #999;
            text-decoration: line-through;
        }

        .sp-rp-off {
            display: inline-block;
            background: #fff0d9;
            color: var(--sp-gold-dark);
            font-size: 9.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 4px;
            margin-left: 6px;
        }

        .sp-rp-price {
            font-family: Georgia, serif;
            font-size: 21px;
            color: var(--sp-navy);
            font-weight: 700;
            margin: 3px 0;
        }

        .sp-rp-price small {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #777;
            font-weight: 400;
        }

        .sp-rp-tax {
            font-size: 9.5px;
            color: #999;
        }

        .sp-rp-action-col {
            text-align: right;
            min-width: 130px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .sp-rp-book-btn {
            background: var(--sp-gold);
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 5px 20px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .sp-rp-book-btn:hover {
            background: var(--sp-gold-dark);
        }

        /* Extra adult summary */
        #sp-extra-adult-summary {
            background: #fff8e6;
            border: 1px solid #ffe9a8;
            border-radius: 6px;
            padding: 10px 14px;
            margin-top: 8px;
            font-size: 12px;
            line-height: 1.5;
        }

        #sp-extra-adult-summary strong {
            color: #8a4a12;
        }

        @media (max-width: 991px) {
            .sp-room-top {
                grid-template-columns: 1fr;
            }

            .sp-room-info {
                border-top: 1px solid var(--sp-border);
            }

            .sp-content-grid {
                grid-template-columns: 1fr;
            }

            .sp-services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sp-stay-row {
                grid-template-columns: 1fr 1fr;
            }

            .sp-stay-field:nth-child(2n) {
                border-right: 0;
            }

            .sp-stay-book {
                grid-column: 1 / -1;
                padding: 9px;
            }

            .sp-rateplan-panel {
                grid-template-columns: 1fr;
            }

            .sp-rp-overview {
                border-right: 0;
                border-bottom: 1px solid var(--sp-border);
            }

            .sp-rp-row {
                grid-template-columns: 1fr;
                text-align: left;
            }

            .sp-rp-price-col {
                text-align: left;
                border-right: 0;
                border-top: 1px solid var(--sp-border);
                padding-right: 0;
                padding-top: 10px;
            }

            .sp-rp-action-col {
                text-align: left;
                align-items: flex-start;
            }
        }

        @media (max-width: 767px) {
            .sp-content-image{
                    height: 212px;
            }
            .sp-tab-content{
                padding: 21px;
            }
            .sp-fact{
                    font-size: 10px;
                        gap: 3px;
            }
            .sp-detail-tab{
                padding: 5px 6px;
                font-size: 12.5px;
                font-weight: 500;
            }
            .sp-detail-tabs{
                    gap: 5px;
            }
            .sp-room-container {
                width: calc(100% - 24px);
            }
           .sp-room-hero{
              min-height: 200px;
            }
            .sp-room-info h2{
                font-size: 23px;
            }
            .sp-current-price{
                font-size: 23px;
            }
            .sp-offer{
                padding: 4px 10px;
                    font-size: 10px;
            }
            .sp-room-hero h1 {
                font-size: 25px;
            }

            .sp-main-image-wrap {
                height: 260px;
            }

            .sp-thumbnails {
                grid-template-columns: repeat(5, 1fr);
                gap: 5px;
            }

            .sp-thumb {
                height: 55px;
            }

            .sp-amenities-grid {
                grid-template-columns: 1fr 1fr;
            }

            .sp-stay-row {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endsection

@section('content')

    @php
    // Priority: featured_image > hero_image > gallery[0] > default
    $heroImg = $room->featured_image ?? ($room->hero_image ?? ($room->images[0] ?? null));
    $heroSrc = $heroImg
        ? (str_starts_with($heroImg, 'uploads/')
            ? asset('storage/' . $heroImg)
            : asset($heroImg))
        : asset('assets/images/fwdseapearldeluxefamilyroomphotos/family.png');
@endphp

    @php
        $roomImages = is_array($room->images) ? $room->images : [];
        $mainImage = $roomImages[0] ?? null;
        $contentImage = $roomImages[1] ?? null;

        $resolveImg = function ($img, $fallback = 'assets/images/resources/about1.png') {
            if (!$img) {
                return asset($fallback);
            }
            return str_starts_with($img, 'uploads/') ? asset('storage/' . $img) : asset($img);
        };
    @endphp

    <section class="sp-room-hero"
        style="background: linear-gradient(rgba(8, 18, 35, .60), rgba(8, 18, 35, .60)), url('{{ $heroSrc }}') center/cover no-repeat;">
        <div class="sp-room-hero-content">
            <h1>{{ $room->name }}</h1>
            <div class="sp-room-hero-line"></div>
        </div>
    </section>

    <section class="sp-room-page">
        <div class="sp-room-container">
            <div class="sp-room-pane active">

                <div class="sp-stay-box">
                    <div class="sp-stay-title">
                        <i class="far fa-calendar-check"></i>
                        Select Your Stay
                    </div>

                    <div class="sp-stay-row">
                        <div class="sp-stay-field">
                            <label class="sp-stay-label" for="sp-checkin">
                                <i class="far fa-calendar-alt"></i>
                                Check-in
                            </label>
                            <input id="sp-checkin" class="sp-date-input" type="date" aria-label="Check-in date">
                        </div>

                        <div class="sp-stay-field">
                            <label class="sp-stay-label" for="sp-checkout">
                                <i class="far fa-calendar-alt"></i>
                                Check-out
                            </label>
                            <input id="sp-checkout" class="sp-date-input" type="date" aria-label="Check-out date">
                        </div>

                        <div class="sp-stay-field">
                            <div class="sp-stay-label">
                                <i class="fas fa-user"></i> Adults
                            </div>
                            <div class="sp-counter">
                                <button type="button" class="sp-counter-btn" data-target="adults" data-step="-1">−</button>
                                <span id="adults-count">{{ $room->base_adults }}</span>
                                <button type="button" class="sp-counter-btn" data-target="adults" data-step="1">+</button>
                            </div>
                        </div>

                        <div class="sp-stay-field">
                            <div class="sp-stay-label">
                                <i class="fas fa-child"></i> Children
                            </div>
                            <div class="sp-counter">
                                <button type="button" class="sp-counter-btn" data-target="children"
                                    data-step="-1">−</button>
                                <span id="children-count">0</span>
                                <button type="button" class="sp-counter-btn" data-target="children"
                                    data-step="1">+</button>
                            </div>
                        </div>

                        <div class="sp-stay-field">
                            <div class="sp-stay-label">
                                <i class="fas fa-bed"></i> Number of Rooms
                            </div>
                            <div class="sp-counter">
                                <button type="button" class="sp-counter-btn" data-target="rooms" data-step="-1">−</button>
                                <span id="rooms-count">1</span>
                                <button type="button" class="sp-counter-btn" data-target="rooms" data-step="1">+</button>
                            </div>
                        </div>

                        <div class="sp-stay-book">
                            <button type="button" id="sp-stay-book-btn">
                                SEARCH <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </div>

                    <div class="sp-stay-note" id="sp-stay-note">
                        <i class="fas fa-info-circle"></i>
                        Maximum {{ $room->max_guests }} guests allowed in this room
                    </div>

                    <div id="sp-extra-adult-summary" style="display:none;"></div>
                </div>

                <div class="sp-room-card">
                    <div class="sp-room-top">
                        <div class="sp-gallery">
                            <div class="sp-main-image-wrap">
                                <img class="sp-main-image" id="sp-main-room-image" src="{{ $resolveImg($mainImage) }}"
                                    alt="{{ $room->name }}">
                                <button type="button" class="sp-fullscreen" id="sp-fullscreen-btn">⛶</button>
                            </div>

                            @if (!empty($roomImages))
                                <div class="sp-thumbnails">
                                    @foreach ($roomImages as $img)
                                        <img class="sp-thumb {{ $loop->first ? 'active' : '' }}"
                                            src="{{ $resolveImg($img) }}" alt="{{ $room->name }}"
                                            loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="sp-room-info">
                            <h2>{{ $room->name }}</h2>

                            <div class="sp-rating">
                                <span class="sp-stars">★★★★★</span>
                                <span class="sp-rating-text">{{ $room->rating }} ({{ $room->reviews }})</span>
                            </div>

                            <div class="sp-price-row">
                                @if ($room->offer)
                                    <span class="sp-offer">{{ $room->offer }}</span>
                                @endif
                                <span class="sp-current-price">{{ $room->price }}</span>
                                @if ($room->old_price)
                                    <span class="sp-old-price">{{ $room->old_price }}</span>
                                @endif
                                <span class="sp-night">/ Night</span>
                                <span class="sp-tax">Inclusive of all taxes</span>
                            </div>

                            <div class="sp-quick-info">
                                @if ($room->guests)
                                    <div class="sp-quick-item">
                                        <i class="fas fa-users"></i><span>{{ $room->guests }}</span>
                                    </div>
                                @endif
                                @if ($room->bed)
                                    <div class="sp-quick-item">
                                        <i class="fas fa-bed"></i><span>{{ $room->bed }}</span>
                                    </div>
                                @endif
                                @if ($room->size)
                                    <div class="sp-quick-item">
                                        <i class="fas fa-expand"></i><span>{{ $room->size }}</span>
                                    </div>
                                @endif
                                <div class="sp-quick-item">
                                    <i class="fas fa-wifi"></i><span>Free Wi-Fi</span>
                                </div>
                            </div>
                            <p class="sp-room-description">{{ $room->description }}</p>

                            <div class="sp-hero-book-wrap">
                                <button type="button" class="sp-rp-book-btn" data-room-id="{{ $room->id }}"
                                    data-plan-id="" data-plan-name=""
                                    data-plan-price="{{ (int) preg_replace('/[^0-9]/', '', $room->price) }}"
                                    onclick="bookNowDefault(this)">
                                    <i class="fas fa-calendar-check"></i>
                                    BOOK NOW
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sp-detail-box">
                        <div class="sp-detail-tabs">
                            <button type="button" class="sp-detail-tab active" data-tab="family-details">
                                <i class="fas fa-bed"></i> Room Details
                            </button>
                            <button type="button" class="sp-detail-tab" data-tab="family-amenities">
                                <i class="fas fa-th-large"></i> Amenities
                            </button>
                            <button type="button" class="sp-detail-tab" data-tab="family-services">
                                <i class="fas fa-concierge-bell"></i> Room Services
                            </button>
                        </div>

                        <div class="sp-tab-content active" id="family-details">
                            <div class="sp-content-grid">
                                <div>
                                    <h3 class="sp-content-title">About The Room</h3>
                                    <div class="sp-title-line"></div>

                                    @if ($room->about_1)
                                        <p class="sp-content-text">{{ $room->about_1 }}</p>
                                    @endif
                                    @if ($room->about_2)
                                        <p class="sp-content-text">{{ $room->about_2 }}</p>
                                    @endif

                                    <div class="sp-room-facts">
                                        @if ($room->size)
                                            <div class="sp-fact">
                                                <i class="fas fa-expand"></i>
                                                <span>Room Size: <strong>{{ $room->size }}</strong></span>
                                            </div>
                                        @endif
                                        @if ($room->bed)
                                            <div class="sp-fact">
                                                <i class="fas fa-bed"></i>
                                                <span>Bed Type: <strong>{{ $room->bed }}</strong></span>
                                            </div>
                                        @endif
                                        @if ($room->max_guests)
                                            <div class="sp-fact">
                                                <i class="fas fa-users"></i>
                                                <span>Maximum Guests: <strong>{{ $room->max_guests }}</strong></span>
                                            </div>
                                        @endif
                                        @if ($room->view)
                                            <div class="sp-fact">
                                                <i class="fas fa-tree"></i>
                                                <span>Room View: <strong>{{ $room->view }}</strong></span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    @if ($contentImage)
                                        <img class="sp-content-image" src="{{ $resolveImg($contentImage) }}"
                                            alt="{{ $room->name }}" loading="lazy">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="sp-tab-content" id="family-amenities">
                            <h3 class="sp-content-title">Room Amenities</h3>
                            <div class="sp-title-line"></div>
                            <div class="sp-amenities-grid">
                                @foreach ($room->amenities as $amenity)
                                    <div class="sp-amenity">
                                        <i class="{{ $amenity->icon }}"></i>
                                        {{ $amenity->name }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="sp-tab-content" id="family-services">
                            <h3 class="sp-content-title">Room Services</h3>
                            <div class="sp-title-line"></div>
                            <div class="sp-services-grid">
                                @foreach ($room->services as $service)
                                    <div class="sp-service">
                                        <i class="{{ $service->icon }}"></i>
                                        {{ $service->name }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                @if ($room->activeRatePlans->count() > 0)
                    <div class="sp-rateplan-section">
                        <div class="sp-rateplan-heading">
                            <h3>{{ $room->activeRatePlans->count() }} Room Types</h3>
                            <span>Prices shown are for the dates &amp; guests selected above</span>
                        </div>

                        <div class="sp-rateplan-panel">
                            <div class="sp-rp-overview">
                                <div class="sp-rp-overview-img">
                                    <img src="{{ $resolveImg($mainImage) }}" alt="{{ $room->name }}">
                                </div>
                                <div class="sp-rp-overview-body">
                                    <h4>{{ $room->name }}</h4>
                                    <div class="sp-rp-facts">
                                        @if ($room->bed)
                                            <span><i class="fas fa-bed"></i> {{ $room->bed }}</span>
                                        @endif
                                        @if ($room->size)
                                            <span><i class="fas fa-expand"></i> {{ $room->size }} Room</span>
                                        @endif
                                        <span><i class="fas fa-bath"></i> Attached Bathroom</span>
                                    </div>
                                    <div class="sp-rp-divider"></div>
                                    <div class="sp-rp-amenities">
                                        @foreach ($room->amenities->take(4) as $am)
                                            <span><i class="{{ $am->icon }}"></i> {{ $am->name }}</span>
                                        @endforeach
                                    </div>
                                    <a href="#family-details" class="sp-rp-link">View Details</a>
                                    <div class="sp-rp-note">
                                        <strong>Same Room. Multiple Rate Plans.</strong>
                                        Choose the plan that suits your needs and budget.
                                    </div>
                                </div>
                            </div>

                            <div class="sp-rp-rows">
                                @foreach ($room->activeRatePlans as $plan)
                                    <div class="sp-rp-row {{ $plan->badge ? 'recommended' : '' }}">
                                        @if ($plan->badge)
                                            <span class="sp-rp-row-badge">{{ $plan->badge }}</span>
                                        @endif

                                        <div class="sp-rp-row-img">
                                            <img src="{{ $resolveImg($mainImage) }}" alt="{{ $plan->name }}">
                                        </div>

                                        <div class="sp-rp-row-mid">
                                            <h5>{{ $plan->name }}</h5>
                                            @if ($plan->features)
                                                <ul class="sp-rp-features">
                                                    @foreach ($plan->features as $feature)
                                                        <li><i class="fas fa-circle"></i> {{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>

                                        <div class="sp-rp-price-col">
                                            <div>
                                                @if ($plan->old_price)
                                                    <span class="sp-rp-strike">{{ $plan->old_price }}</span>
                                                @endif
                                                @if ($plan->offer)
                                                    <span class="sp-rp-off">{{ $plan->offer }}</span>
                                                @endif
                                            </div>
                                            <div class="sp-rp-price">{{ $plan->price }}<small> / night</small></div>
                                            <div class="sp-rp-tax">{{ $plan->tax_note }}</div>
                                        </div>

                                        <div class="sp-rp-action-col">
                                            <button type="button" class="sp-rp-book-btn"
                                                data-room-id="{{ $room->id }}" data-plan-id="{{ $plan->id }}"
                                                data-plan-name="{{ $plan->name }}"
                                                data-plan-price="{{ $plan->price_raw }}">
                                                BOOK NOW
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        function swalAlert(icon, title, text = '') {
            return Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonColor: '#b98432',
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'sp-swal-popup',
                    title: 'sp-swal-title',
                    confirmButton: 'sp-swal-btn'
                }
            });
        }

        function swalConfirm(title, text = '') {
            return Swal.fire({
                icon: 'question',
                title: title,
                text: text,
                showCancelButton: true,
                confirmButtonColor: '#b98432',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            });
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const checkin = document.getElementById("sp-checkin");
            const checkout = document.getElementById("sp-checkout");
            const stayBookBtn = document.getElementById("sp-stay-book-btn");

            const baseAdults = {{ (int) $room->base_adults }};
            const freeChildren = {{ (int) $room->free_children }};
            const maxExtraAdults = {{ (int) $room->max_extra_adults }};
            const extraAdultPrice = {{ (int) $room->extra_adult_price }};
            const maxGuestsTotal = {{ (int) $room->max_guests }};

            const counters = {
                adults: baseAdults,
                children: 0,
                rooms: 1
            };

            function getTodayString() {
                const today = new Date();
                const y = today.getFullYear();
                const m = String(today.getMonth() + 1).padStart(2, "0");
                const d = String(today.getDate()).padStart(2, "0");
                return `${y}-${m}-${d}`;
            }

            function getNextDateString(dateString) {
                const date = new Date(dateString + "T00:00:00");
                date.setDate(date.getDate() + 1);
                const y = date.getFullYear();
                const m = String(date.getMonth() + 1).padStart(2, "0");
                const d = String(date.getDate()).padStart(2, "0");
                return `${y}-${m}-${d}`;
            }

            function syncDates() {
                if (!checkin || !checkout) return;
                const today = getTodayString();
                checkin.min = today;
                checkout.min = checkin.value ? getNextDateString(checkin.value) : today;
                if (checkin.value && checkout.value && checkout.value <= checkin.value) {
                    checkout.value = "";
                }
            }

            const serverToday = '{{ now()->format('Y-m-d') }}';
            const serverTomorrow = '{{ now()->addDay()->format('Y-m-d') }}';

            if (checkin && !checkin.value) {
                checkin.value = serverToday;
                if (checkout && !checkout.value) {
                    checkout.value = serverTomorrow;
                }
                syncDates();
                updateStayNote();
                updateOccupancyInfo();
            }

            function getCurrentAdults() {
                const el = document.getElementById('adults-count');
                return el ? parseInt(el.textContent) || counters.adults : counters.adults;
            }

            function getCurrentChildren() {
                const el = document.getElementById('children-count');
                return el ? parseInt(el.textContent) || counters.children : counters.children;
            }

            function getCurrentRooms() {
                const el = document.getElementById('rooms-count');
                return el ? parseInt(el.textContent) || counters.rooms : counters.rooms;
            }

            function getMaximumAdults() {
                return (baseAdults + maxExtraAdults) * getCurrentRooms();
            }

            function getMaximumChildren() {
                return freeChildren * getCurrentRooms();
            }

            function getMaximumGuests() {
                return maxGuestsTotal * getCurrentRooms();
            }

            function getNightsForInfo() {
                if (!checkin?.value || !checkout?.value) return 1;
                const start = new Date(checkin.value + "T00:00:00");
                const end = new Date(checkout.value + "T00:00:00");
                return Math.max(1, Math.ceil((end - start) / (1000 * 60 * 60 * 24)));
            }

            // ✅ Stay note — current values + max info
            function updateStayNote() {
                const note = document.getElementById("sp-stay-note");
                if (!note) return;

                const currentAdults = getCurrentAdults();
                const currentChildren = getCurrentChildren();
                const currentRooms = getCurrentRooms();
                const maxAdults = getMaximumAdults();
                const maxChildren = getMaximumChildren();
                const maxGuests = getMaximumGuests();

                if (!checkin?.value || !checkout?.value) {
                    note.innerHTML = '<i class="fas fa-info-circle"></i> Maximum ' + maxGuests +
                        ' guests allowed in this room (Adults + Children combined)';
                    return;
                }

                const start = new Date(checkin.value + "T00:00:00");
                const end = new Date(checkout.value + "T00:00:00");
                const nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));

                if (nights <= 0) {
                    note.innerHTML =
                        '<i class="fas fa-circle-exclamation"></i> Please select a valid check-out date.';
                    return;
                }

                // Main stay summary
                let html = '<i class="fas fa-calendar-check"></i> ' +
                    '<strong>' + nights + '</strong> ' + (nights === 1 ? 'Night' : 'Nights') +
                    ' &nbsp;•&nbsp; <strong>' + currentAdults + '</strong> ' + (currentAdults === 1 ? 'Adult' :
                        'Adults') +
                    ' &nbsp;•&nbsp; <strong>' + currentChildren + '</strong> ' + (currentChildren === 1 ? 'Child' :
                        'Children') +
                    ' &nbsp;•&nbsp; <strong>' + currentRooms + '</strong> ' + (currentRooms === 1 ? 'Room' :
                        'Rooms');

                // ✅ Max limit info
                html += '<br><span style="color:#8a4a12;">' +
                    '<i class="fas fa-info-circle"></i> Max: ' + maxAdults + ' adults, ' + maxChildren +
                    ' free children per booking</span>';

                note.innerHTML = html;
            }

            // ✅ Extra adult summary with nights
            function updateOccupancyInfo() {
                const currentAdults = getCurrentAdults();
                const currentRooms = getCurrentRooms();
                const currentNights = getNightsForInfo();

                const totalBaseAdults = baseAdults * currentRooms;
                const extraAdults = Math.max(0, currentAdults - totalBaseAdults);
                const extraCharge = extraAdults * extraAdultPrice * currentNights;

                const info = document.getElementById("sp-extra-adult-summary");
                if (!info) return;

                if (extraAdults > 0) {
                    info.innerHTML = '<strong>' + extraAdults + ' Extra Adult' + (extraAdults > 1 ? 's' : '') +
                        ' × ₹' + extraAdultPrice + ' / night × ' + currentNights + ' night' +
                        (currentNights === 1 ? '' : 's') +
                        '</strong> · Extra Charge: ₹' + extraCharge.toLocaleString("en-IN");
                    info.style.display = "block";
                } else {
                    info.innerHTML = "";
                    info.style.display = "none";
                }
            }

            // Counter buttons
            document.querySelectorAll(".sp-counter-btn").forEach(function(btn) {
                btn.addEventListener("click", function() {
                    const target = this.dataset.target;
                    const step = Number(this.dataset.step);
                    if (!Object.prototype.hasOwnProperty.call(counters, target)) return;

                    let next = counters[target] + step;

                    if (target === "adults") {
                        const maxAdults = getMaximumAdults();
                        const minAdults = baseAdults * counters.rooms;
                        if (next < minAdults) {
                            return swalAlert('warning', 'Minimum Reached', 'Minimum ' + minAdults +
                                ' adults required.');
                        }
                        if (next > maxAdults) {
                            return swalAlert('warning', 'Limit Reached', 'Maximum ' + maxAdults +
                                ' adults allowed in ' + counters.rooms +
                                ' room(s). Extra adults beyond ' + (baseAdults * counters
                                .rooms) + ' are charged ₹' + extraAdultPrice + ' per night.');
                        }
                        counters.adults = next;
                        document.getElementById('adults-count').textContent = counters.adults;
                    }

                    if (target === "children") {
                        const maxChildren = getMaximumChildren();
                        if (next < 0) return;
                        if (next > maxChildren) {
                            return swalAlert('warning', 'Limit Reached', 'Maximum ' + maxChildren +
                                ' free children allowed in ' + counters.rooms + ' room(s).');
                        }
                        counters.children = next;
                        document.getElementById('children-count').textContent = counters.children;
                    }

                    if (target === "rooms") {
                        if (next < 1) return;
                        if (next > 5) {
                            return swalAlert('warning', 'Limit Reached',
                                'Maximum 5 rooms per booking.');
                        }
                        counters.rooms = next;

                        // Adjust adults/children if over max
                        const maxAdults = (baseAdults + maxExtraAdults) * counters.rooms;
                        if (counters.adults > maxAdults) counters.adults = maxAdults;
                        const minAdults = baseAdults * counters.rooms;
                        if (counters.adults < minAdults) counters.adults = minAdults;

                        const maxChildren = freeChildren * counters.rooms;
                        if (counters.children > maxChildren) counters.children = maxChildren;

                        document.getElementById('rooms-count').textContent = counters.rooms;
                        document.getElementById('adults-count').textContent = counters.adults;
                        document.getElementById('children-count').textContent = counters.children;
                    }

                    updateStayNote();
                    updateOccupancyInfo();
                });
            });

            updateStayNote();
            updateOccupancyInfo();

            // Search availability
            function searchAvailability() {
                const checkinValue = checkin ? checkin.value : "";
                const checkoutValue = checkout ? checkout.value : "";

                if (!checkinValue || !checkoutValue) {
                    return swalAlert('warning', 'Missing Dates', 'Please select check-in and check-out dates.');
                }
                if (checkoutValue <= checkinValue) {
                    return swalAlert('warning', 'Invalid Dates', 'Check-out date must be after check-in date.');
                }

                const rooms = getCurrentRooms();

                fetch('{{ route('booking.check-availability') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            room_id: {{ $room->id }},
                            checkin: checkinValue,
                            checkout: checkoutValue,
                            rooms: rooms
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (!data.is_available) {
                            return swalAlert('error', 'Rooms Unavailable', data.message);
                        }
                        swalAlert('success', 'Available!', data.message);
                    })
                    .catch(err => {
                        console.error(err);
                        swalAlert('error', 'Failed', 'Failed to check availability. Please try again.');
                    });
            }

            if (stayBookBtn) stayBookBtn.addEventListener("click", searchAvailability);

            // BOOK NOW (rate plan)
            document.querySelectorAll(".sp-rp-book-btn").forEach(function(btn) {
                btn.addEventListener("click", function() {
                    const roomId = this.dataset.roomId;
                    const planId = this.dataset.planId;
                    const planName = this.dataset.planName;
                    const planPrice = this.dataset.planPrice;

                    const checkinValue = checkin ? checkin.value : "";
                    const checkoutValue = checkout ? checkout.value : "";
                    const adults = getCurrentAdults();
                    const children = getCurrentChildren();
                    const rooms = getCurrentRooms();

                    if (!checkinValue || !checkoutValue) {
                        return swalAlert('warning', 'Missing Dates',
                            'Please select check-in and check-out dates first.');
                    }
                    if (checkoutValue <= checkinValue) {
                        return swalAlert('warning', 'Invalid Dates',
                            'Check-out date must be after check-in date.');
                    }

                    fetch('{{ route('booking.check-availability') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({
                                room_id: roomId,
                                checkin: checkinValue,
                                checkout: checkoutValue,
                                rooms: rooms
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (!data.is_available) {
                                return swalAlert('error', 'Rooms Unavailable', data.message);
                            }
                            const params = new URLSearchParams({
                                room_id: roomId,
                                plan_id: planId,
                                plan_name: planName,
                                plan_price: planPrice,
                                checkin: checkinValue,
                                checkout: checkoutValue,
                                adults: adults,
                                children: children,
                                rooms: rooms
                            });
                            window.location.href = '{{ route('checkout') }}?' + params
                                .toString();
                        })
                        .catch(err => {
                            console.error(err);
                            swalAlert('error', 'Failed',
                                'Failed to check availability. Please try again.');
                        });
                });
            });

            // Gallery
            const mainImage = document.getElementById("sp-main-room-image");
            const thumbnails = document.querySelectorAll(".sp-thumb");
            thumbnails.forEach(function(thumb) {
                thumb.addEventListener("click", function() {
                    if (mainImage) mainImage.src = this.src;
                    thumbnails.forEach(t => t.classList.remove("active"));
                    this.classList.add("active");
                });
            });

            const fullscreenBtn = document.getElementById("sp-fullscreen-btn");
            if (fullscreenBtn && mainImage) {
                fullscreenBtn.addEventListener("click", function() {
                    if (mainImage.requestFullscreen) mainImage.requestFullscreen();
                    else if (mainImage.webkitRequestFullscreen) mainImage.webkitRequestFullscreen();
                });
            }

            // Tabs
            const tabs = document.querySelectorAll(".sp-detail-tab");
            const tabContents = document.querySelectorAll(".sp-tab-content");
            tabs.forEach(function(tab) {
                tab.addEventListener("click", function() {
                    const target = this.getAttribute("data-tab");
                    tabs.forEach(t => t.classList.remove("active"));
                    tabContents.forEach(c => c.classList.remove("active"));
                    this.classList.add("active");
                    const targetContent = document.getElementById(target);
                    if (targetContent) targetContent.classList.add("active");
                });
            });
        });

        // BOOK NOW (default, top button)
        window.bookNowDefault = function(btnElement) {
            const checkin = document.getElementById("sp-checkin");
            const checkout = document.getElementById("sp-checkout");

            const checkinValue = checkin ? checkin.value : "";
            const checkoutValue = checkout ? checkout.value : "";

            if (!checkinValue || !checkoutValue) {
                swalAlert('warning', 'Missing Dates', 'Please select check-in and check-out dates first.');
                const stayBox = document.querySelector('.sp-stay-box');
                if (stayBox) {
                    stayBox.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    stayBox.style.transition = 'box-shadow .3s ease';
                    stayBox.style.boxShadow = '0 0 0 4px rgba(197, 138, 43, .4)';
                    setTimeout(() => {
                        stayBox.style.boxShadow = 'none';
                    }, 1800);
                }
                return;
            }
            if (checkoutValue <= checkinValue) {
                return swalAlert('warning', 'Invalid Dates', 'Check-out date must be after check-in date.');
            }

            const roomId = btnElement.dataset.roomId;
            if (!roomId) return swalAlert('error', 'Error', 'Room ID missing. Please refresh the page.');

            const finalPlanId = btnElement.dataset.planId || '';
            const finalPlanName = btnElement.dataset.planName || '';
            const finalPlanPrice = btnElement.dataset.planPrice || '';
            if (!finalPlanPrice) return swalAlert('error', 'Price Missing',
                'Room price not available. Please contact us.');

            const adults = document.getElementById('adults-count')?.textContent || 2;
            const children = document.getElementById('children-count')?.textContent || 0;
            const rooms = document.getElementById('rooms-count')?.textContent || 1;

            fetch('{{ route('booking.check-availability') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        room_id: roomId,
                        checkin: checkinValue,
                        checkout: checkoutValue,
                        rooms: parseInt(rooms)
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.is_available) {
                        return swalAlert('error', 'Rooms Unavailable', data.message);
                    }
                    const params = new URLSearchParams({
                        room_id: roomId,
                        plan_id: finalPlanId,
                        plan_name: finalPlanName,
                        plan_price: finalPlanPrice,
                        checkin: checkinValue,
                        checkout: checkoutValue,
                        adults: adults,
                        children: children,
                        rooms: rooms
                    });
                    window.location.href = '{{ route('checkout') }}?' + params.toString();
                })
                .catch(err => {
                    console.error(err);
                    swalAlert('error', 'Failed', 'Failed to check availability. Please try again.');
                });
        };
    </script>
@endsection
