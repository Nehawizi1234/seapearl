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

        /* HERO */
        .sp-room-hero {
            position: relative;
            min-height: 360px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background:
                linear-gradient(rgba(8, 18, 35, .60), rgba(8, 18, 35, .60)),
                url('{{ asset('assets/images/fwdseapearldeluxefamilyroomphotos/family.png') }}') center/cover no-repeat;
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

        /* MAIN WRAPPER */
        .sp-room-page {
            background: #fff;
            padding: 35px 0 70px;
        }

        .sp-room-container {
            width: min(1450px, calc(87% - 40px));
            margin: auto;
        }

        /* ROOM SELECTOR */
        .sp-room-selector {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            overflow-x: auto;
            padding-bottom: 5px;
        }

        .sp-room-selector button {
            flex: 1;
            min-width: 190px;
            border: 1px solid var(--sp-border);
            background: #fff;
            border-radius: 10px;
            padding: 11px;
            cursor: pointer;
            transition: .25s ease;
        }

        .sp-room-selector button:hover,
        .sp-room-selector button.active {
            border-color: var(--sp-gold);
            box-shadow: 0 6px 20px rgba(0, 0, 0, .08);
        }

        .sp-room-selector img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 7px;
        }

        .sp-room-selector span {
            display: block;
            color: var(--sp-navy);
            font-size: 14px;
            font-weight: 600;
            margin-top: 8px;
        }

        /* =========================================================
                       ONE UNIFIED ROOM CARD
                    ========================================================= */

        .sp-room-card {

            padding: 30px 0px;
        }

        /* TOP */
        .sp-room-top {
            display: grid;
            grid-template-columns: 57% 43%;
        }

        /* GALLERY */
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

        /* ROOM INFO */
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

        /* PRICE */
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

        /* QUICK INFO */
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

        /* DESCRIPTION */
        .sp-room-description {
            color: #34415a;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        /* BOOK */
        .sp-book-btn {
            width: 100%;
            border: 0;
            border-radius: 7px;
            background: var(--sp-gold);
            color: #fff;
            min-height: 50px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
            margin-top: auto;
        }

        .sp-book-btn:hover {
            background: var(--sp-gold-dark);
            transform: translateY(-1px);
        }



        /* =========================================================
                       SELECT YOUR STAY - STATIC BOOKING BAR
                    ========================================================= */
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

        .sp-stay-value {
            color: var(--sp-navy);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.25;
        }

        .sp-stay-sub {
            color: #777;
            font-size: 9px;
            margin-top: 3px;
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

        .sp-date-input::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: .75;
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

        /* =========================================================
                       INNER TABS
                    ========================================================= */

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
            border-bottom: 1px solid var(--border);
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

        /* TAB CONTENT */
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

        /* ROOM DETAILS INFO */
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

        /* CONTENT IMAGE */
        .sp-content-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* AMENITIES */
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

        /* ROOM SERVICES */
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

        /* HIDDEN ROOM TABS */
        .sp-room-pane {
            display: none;
        }

        .sp-room-pane.active {
            display: block;
        }

        /* =========================================================
                       BOOKING FORM BELOW
                    ========================================================= */

        .sp-booking-section {
            margin-top: 25px;
        }

        .sp-booking-card {
            background: #fff;
            border: 1px solid var(--sp-border);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(20, 35, 60, .06);
        }

        .sp-booking-card h3 {
            color: var(--sp-navy);
            font-family: Georgia, serif;
            margin-bottom: 22px;
        }

        .sp-booking-card .form-control,
        .sp-booking-card .form-select {
            min-height: 50px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .sp-booking-card textarea {
            min-height: 110px;
            resize: vertical;
        }

        /* =========================================================
                       TABLET
                    ========================================================= */

        @media (max-width: 1199px) {

            .sp-room-top {
                grid-template-columns: 55% 45%;
            }

            .sp-main-image-wrap {
                height: 390px;
            }

            .sp-room-info {
                padding: 22px;
            }

            .sp-room-info h2 {
                font-size: 29px;
            }

            .sp-current-price {
                font-size: 32px;
            }

            .sp-quick-item {
                font-size: 13px;
            }

            .sp-content-grid {
                gap: 25px;
            }

            .sp-amenities-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* =========================================================
                       MOBILE / TABLET
                    ========================================================= */

        @media (max-width: 991px) {

            .sp-room-hero {
                min-height: 300px;
            }

            .sp-room-hero h1 {
                font-size: 43px;
            }

            .sp-room-top {
                grid-template-columns: 1fr;
            }

            .sp-room-info {
                border-left: 0;
                border-top: 1px solid var(--sp-border);
            }

            .sp-main-image-wrap {
                height: 400px;
            }

            .sp-content-grid {
                grid-template-columns: 1fr;
            }

            .sp-content-image {
                height: 300px;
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


        }

        /* =========================================================
                       MOBILE
                    ========================================================= */

        @media (max-width: 767px) {

            .sp-room-page {
                padding: 20px 0 45px;
            }

            .sp-room-container {
                width: calc(100% - 24px);
            }

            .sp-room-hero {
                min-height: 250px;
            }

            .sp-room-hero-content {
                padding: 80px 15px 35px;
            }

            .sp-room-hero h1 {
                font-size: 32px;
            }

            .sp-room-hero-line {
                width: 150px;
                margin: 15px auto 10px;
            }

            .sp-room-hero p {
                font-size: 15px;
            }

            .sp-room-selector {
                gap: 8px;
            }

            .sp-room-selector button {
                min-width: 150px;
                padding: 8px;
            }

            .sp-room-selector img {
                height: 70px;
            }

            .sp-gallery {
                padding: 10px;
            }

            .sp-main-image-wrap {
                height: 260px;
                border-radius: 9px;
            }

            .sp-thumbnails {
                grid-template-columns: repeat(5, 1fr);
                gap: 5px;
            }

            .sp-thumb {
                height: 55px;
                border-radius: 5px;
            }

            .sp-room-info {
                padding: 20px 16px;
            }

            .sp-room-info h2 {
                font-size: 27px;
            }

            .sp-current-price {
                font-size: 30px;
            }

            .sp-old-price {
                font-size: 14px;
            }

            .sp-quick-info {
                grid-template-columns: 1fr 1fr;
            }

            .sp-quick-item {
                padding: 10px 4px;
                font-size: 12px;
            }

            .sp-quick-item i {
                font-size: 17px;
            }

            .sp-room-description {
                font-size: 14px;
                line-height: 1.7;
            }

            .sp-book-btn {
                min-height: 52px;
                font-size: 15px;
            }

            .sp-detail-tabs {
                grid-template-columns: repeat(3, 1fr);
            }

            .sp-detail-tab {
                padding: 17px 4px;
                font-size: 11px;
            }

            .sp-detail-tab i {
                display: block;
                margin: 0 0 5px;
                font-size: 16px;
            }

            .sp-tab-content {
                padding: 22px 16px;
            }

            .sp-content-title {
                font-size: 22px;
            }

            .sp-content-text {
                font-size: 14px;
                line-height: 1.75;
            }

            .sp-room-facts {
                grid-template-columns: 1fr;
                padding: 14px;
            }

            .sp-content-image {
                height: 240px;
            }

            .sp-amenities-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .sp-amenity {
                padding: 12px 9px;
                font-size: 12px;
            }

            .sp-services-grid {
                grid-template-columns: 1fr;
            }

            .sp-service {
                padding: 12px 5px;
                font-size: 13px;
            }

            .sp-booking-card {
                padding: 20px 15px;
            }

            .sp-stay-box {
                padding: 10px 10px;
            }

            .sp-stay-row {
                grid-template-columns: 1fr 1fr;
            }

            .sp-stay-field {
                padding: 10px 8px;
            }

            .sp-stay-label {
                font-size: 9px;
            }

            .sp-stay-value {
                font-size: 12px;
            }

            .sp-stay-sub {
                font-size: 8px;
            }


        }

        /* EXTRA SMALL */
        @media (max-width: 400px) {

            .sp-main-image-wrap {
                height: 225px;
            }

            .sp-room-info h2 {
                font-size: 24px;
            }

            .sp-current-price {
                font-size: 27px;
            }

            .sp-amenities-grid {
                grid-template-columns: 1fr;
            }
        }

        /* =========================================================
                       RATE PLANS SECTION (Same Room. Multiple Rate Plans.)
                    ========================================================= */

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

        /* Room overview column */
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

        .sp-rp-overview-img .sp-rp-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--sp-gold);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 5px;
        }

        .sp-rp-overview-img .sp-rp-guests {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(16, 36, 69, .75);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 5px;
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

        /* Rate plan rows column */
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

        .sp-rp-more {
            font-size: 11px;
            color: var(--sp-gold-dark);
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 0;
            background: none;
            padding: 0;
        }

        .sp-rp-details {
            display: none;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--sp-border);
            font-size: 11.5px;
            color: #556;
            line-height: 1.6;
        }

        .sp-rp-details.open {
            display: block;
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

        .sp-rp-view-link {
            font-size: 10.5px;
            color: var(--sp-gold-dark);
            font-weight: 700;
            text-decoration: none;
            margin-top: 7px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            border: 0;
            background: none;
        }

        @media (max-width: 991px) {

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

            .sp-rateplan-heading h3 {
                font-size: 19px;
            }

            .sp-rp-row-img {
                width: 100%;
                height: 140px;
            }
        }
    </style>
@endsection


@section('content')

    <!-- =====================================================
                         HERO
                    ===================================================== -->

    <section class="sp-room-hero">
        <div class="sp-room-hero-content">

            <h1>{{ $room['name'] }}</h1>

            <div class="sp-room-hero-line"></div>

            <p>
                Comfortable &nbsp;•&nbsp;
                Spacious &nbsp;•&nbsp;
                Family Friendly
            </p>

        </div>
    </section>


    <!-- =====================================================
                         MAIN ROOM PAGE
                    ===================================================== -->

    <section class="sp-room-page">

        <div class="sp-room-container">

            <div class="sp-room-pane active">

                <!-- =================================================
                                     SELECT YOUR STAY
                                ================================================== -->

                <div class="sp-stay-box">

                    <div class="sp-stay-title">
                        <i class="far fa-calendar-check"></i>
                        Select Your Stay
                    </div>

                    <div class="sp-stay-row">

                        <!-- CHECK IN -->
                        <div class="sp-stay-field">

                            <label class="sp-stay-label" for="sp-checkin">
                                <i class="far fa-calendar-alt"></i>
                                Check-in
                            </label>

                            <input id="sp-checkin" class="sp-date-input" type="date" aria-label="Check-in date">

                        </div>


                        <!-- CHECK OUT -->
                        <div class="sp-stay-field">

                            <label class="sp-stay-label" for="sp-checkout">
                                <i class="far fa-calendar-alt"></i>
                                Check-out
                            </label>

                            <input id="sp-checkout" class="sp-date-input" type="date" aria-label="Check-out date">

                        </div>


                        <!-- ADULTS -->
                        <div class="sp-stay-field">

                            <div class="sp-stay-label">
                                <i class="fas fa-user"></i>
                                Adults
                            </div>

                            <div class="sp-counter">

                                <button type="button" class="sp-counter-btn" data-target="adults" data-step="-1"
                                    aria-label="Decrease adults">
                                    −
                                </button>

                                <span id="adults-count">
                                    {{ (int) ($room['base_adults'] ?? 2) }}
                                </span>

                                <button type="button" class="sp-counter-btn" data-target="adults" data-step="1"
                                    aria-label="Increase adults">
                                    +
                                </button>

                            </div>

                            <div class="sp-stay-sub">
                                Above 12 yrs
                            </div>

                        </div>


                        <!-- CHILDREN -->
                        <div class="sp-stay-field">

                            <div class="sp-stay-label">
                                <i class="fas fa-child"></i>
                                Children
                            </div>

                            <div class="sp-counter">

                                <button type="button" class="sp-counter-btn" data-target="children" data-step="-1"
                                    aria-label="Decrease children">
                                    −
                                </button>

                                <span id="children-count">
                                    0
                                </span>

                                <button type="button" class="sp-counter-btn" data-target="children" data-step="1"
                                    aria-label="Increase children">
                                    +
                                </button>

                            </div>

                            <div class="sp-stay-sub">
                                2 - 6 yrs
                            </div>

                        </div>


                        <!-- ROOMS -->
                        <div class="sp-stay-field">

                            <div class="sp-stay-label">
                                <i class="fas fa-bed"></i>
                                Number of Rooms
                            </div>

                            <div class="sp-counter">

                                <button type="button" class="sp-counter-btn" data-target="rooms" data-step="-1"
                                    aria-label="Decrease rooms">
                                    −
                                </button>

                                <span id="rooms-count">
                                    1
                                </span>

                                <button type="button" class="sp-counter-btn" data-target="rooms" data-step="1"
                                    aria-label="Increase rooms">
                                    +
                                </button>

                            </div>

                        </div>


                        <!-- SEARCH -->
<div class="sp-stay-book">

    <button type="button" id="sp-stay-book-btn">
        SEARCH
        <span aria-hidden="true">→</span>
    </button>

</div>

                    </div>


                    <div class="sp-stay-note" id="sp-stay-note">

                        <i class="fas fa-info-circle"></i>

                        Maximum
                        {{ ($room['base_adults'] ?? 2) + ($room['free_children'] ?? 0) }}
                        guests allowed in this room
                        (Adults + Children combined)

                    </div>

                    <div id="sp-extra-adult-summary" style="display:none;"></div>

                </div>


                <!-- =================================================
                                     ROOM CARD
                                ================================================== -->

                <div class="sp-room-card">

                    <div class="sp-room-top">


                        <!-- =================================================
                                             GALLERY
                                        ================================================== -->

                        <div class="sp-gallery">

                            <div class="sp-main-image-wrap">

                                <img class="sp-main-image" id="sp-main-room-image" src="{{ asset($room['images'][0]) }}"
                                    alt="{{ $room['name'] }}">

                                <button type="button" class="sp-fullscreen" id="sp-fullscreen-btn"
                                    aria-label="Open image fullscreen">
                                    ⛶
                                </button>

                            </div>


                            <div class="sp-thumbnails">

                                @foreach ($room['images'] as $image)
                                    <img class="sp-thumb {{ $loop->first ? 'active' : '' }}" src="{{ asset($image) }}"
                                        alt="{{ $room['name'] }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                @endforeach

                            </div>

                        </div>


                        <!-- =================================================
                                             ROOM INFORMATION
                                        ================================================== -->

                        <div class="sp-room-info">

                            <h2>
                                {{ $room['name'] }}
                            </h2>


                            <div class="sp-rating">

                                <span class="sp-stars">
                                    ★★★★★
                                </span>

                                <span class="sp-rating-text">
                                    {{ $room['rating'] }}
                                    ({{ $room['reviews'] }})
                                </span>

                            </div>


                            <div class="sp-price-row">

                                <span class="sp-offer">
                                    {{ $room['offer'] }}
                                </span>

                                <span class="sp-current-price">
                                    {{ $room['price'] }}
                                </span>

                                <span class="sp-old-price">
                                    {{ $room['old_price'] }}
                                </span>

                                <span class="sp-night">
                                    / Night
                                </span>

                                <span class="sp-tax">
                                    Inclusive of all taxes
                                </span>

                            </div>


                            <div class="sp-quick-info">

                                <div class="sp-quick-item">
                                    <i class="fas fa-users"></i>
                                    <span>
                                        {{ $room['guests'] }}
                                    </span>
                                </div>

                                <div class="sp-quick-item">
                                    <i class="fas fa-bed"></i>
                                    <span>
                                        {{ $room['bed'] }}
                                    </span>
                                </div>

                                <div class="sp-quick-item">
                                    <i class="fas fa-expand"></i>
                                    <span>
                                        {{ $room['size'] }}
                                    </span>
                                </div>

                                <div class="sp-quick-item">
                                    <i class="fas fa-wifi"></i>
                                    <span>
                                        Free Wi-Fi
                                    </span>
                                </div>

                            </div>


                            <p class="sp-room-description">
                                {{ $room['description'] }}
                            </p>

                        </div>

                    </div>


                    <!-- =================================================
                                         ROOM DETAILS / AMENITIES / SERVICES
                                    ================================================== -->

                    <div class="sp-detail-box">

                        <div class="sp-detail-tabs">

                            <button type="button" class="sp-detail-tab active" data-tab="family-details">
                                <i class="fas fa-bed"></i>
                                Room Details
                            </button>


                            <button type="button" class="sp-detail-tab" data-tab="family-amenities">
                                <i class="fas fa-th-large"></i>
                                Amenities
                            </button>


                            <button type="button" class="sp-detail-tab" data-tab="family-services">
                                <i class="fas fa-concierge-bell"></i>
                                Room Services
                            </button>

                        </div>


                        <!-- ROOM DETAILS -->

                        <div class="sp-tab-content active" id="family-details">

                            <div class="sp-content-grid">

                                <div>

                                    <h3 class="sp-content-title">
                                        About The Room
                                    </h3>

                                    <div class="sp-title-line"></div>

                                    <p class="sp-content-text">
                                        {{ $room['about_1'] }}
                                    </p>

                                    <p class="sp-content-text">
                                        {{ $room['about_2'] }}
                                    </p>


                                    <div class="sp-room-facts">

                                        <div class="sp-fact">
                                            <i class="fas fa-expand"></i>

                                            <span>
                                                Room Size:
                                                <strong>
                                                    {{ $room['size'] }}
                                                </strong>
                                            </span>
                                        </div>


                                        <div class="sp-fact">
                                            <i class="fas fa-bed"></i>

                                            <span>
                                                Bed Type:
                                                <strong>
                                                    {{ $room['bed'] }}
                                                </strong>
                                            </span>
                                        </div>


                                        <div class="sp-fact">
                                            <i class="fas fa-users"></i>

                                            <span>
                                                Maximum Guests:
                                                <strong>
                                                    {{ $room['max_guests'] }}
                                                </strong>
                                            </span>
                                        </div>


                                        <div class="sp-fact">
                                            <i class="fas fa-tree"></i>

                                            <span>
                                                Room View:
                                                <strong>
                                                    {{ $room['view'] }}
                                                </strong>
                                            </span>

                                        </div>

                                    </div>

                                </div>


                                <div>

                                    <img class="sp-content-image"
                                        src="{{ asset('assets/images/fwdseapearldeluxefamilyroomphotos/family1.png') }}"
                                        alt="Deluxe Family Room" loading="lazy">

                                </div>

                            </div>

                        </div>


                        <!-- AMENITIES -->

                        <div class="sp-tab-content" id="family-amenities">

                            <h3 class="sp-content-title">
                                Room Amenities
                            </h3>

                            <div class="sp-title-line"></div>


                            <div class="sp-amenities-grid">

                                @foreach ($room['amenities'] as $amenity)
                                    <div class="sp-amenity">

                                        <i class="{{ $amenity['icon'] }}" aria-hidden="true"></i>

                                        {{ $amenity['name'] }}

                                    </div>
                                @endforeach

                            </div>

                        </div>


                        <!-- ROOM SERVICES -->

                        <div class="sp-tab-content" id="family-services">

                            <h3 class="sp-content-title">
                                Room Services
                            </h3>

                            <div class="sp-title-line"></div>


                            <div class="sp-services-grid">

                                @foreach ($room['services'] as $service)
                                    <div class="sp-service">

                                        <i class="{{ $service['icon'] }}" aria-hidden="true"></i>

                                        {{ $service['name'] }}

                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                                     RATE PLANS  (Same Room. Multiple Rate Plans.)
                                     Data comes from $room['rate_plans'] — each plan:
                                     name, image, features[], old_price, price,
                                     offer (e.g. "20% OFF"), tax_note, description,
                                     badge (optional, e.g. "Most Booked")

                                     FALLBACK: agar controller abhi $room['rate_plans']
                                     nahi bhej raha (CMS/admin panel abhi bana nahi hai),
                                     to yahan neeche default sample plans dikhte hain —
                                     taaki design/flow turant live dikhe. Jaise hi
                                     controller se real $room['rate_plans'] aana shuru
                                     hoga, ye fallback khud-b-khud use nahi hoga aur
                                     real data dikhega.
                                ================================================== -->

                @php
                    $ratePlans = $room['rate_plans'] ?? [
                        [
                            'name' => 'Room Only',
                            'features' => ['Room only – no meals included', 'Stay in well-appointed room'],
                            'old_price' => $room['old_price'],
                            'price' => $room['price'],
                            'price_raw' => (int) preg_replace('/[^0-9]/', '', $room['price']),
                            'offer' => $room['offer'],
                            'tax_note' => '+ Taxes & Fees / night',
                            'description' =>
                                'Basic stay with access to all in-room amenities. No meals or add-ons included.',
                        ],
                        [
                            'name' => 'Room With Breakfast',
                            'features' => ['Breakfast included for 2 guests', 'Stay in well-appointed room'],
                            'old_price' => $room['old_price'],
                            'price' => $room['price'],
                            'price_raw' => (int) preg_replace('/[^0-9]/', '', $room['price']),
                            'offer' => $room['offer'],
                            'tax_note' => '+ Taxes & Fees / night',
                            'description' => 'Start your day with a complimentary breakfast for two guests.',
                        ],
                        [
                            'name' => 'Room With Breakfast',
                            'features' => ['Breakfast included for 2 guests', 'Stay in well-appointed room'],
                            'old_price' => $room['old_price'],
                            'price' => $room['price'],
                            'price_raw' => (int) preg_replace('/[^0-9]/', '', $room['price']),
                            'offer' => $room['offer'],
                            'tax_note' => '+ Taxes & Fees / night',
                            'description' => 'Start your day with a complimentary breakfast for two guests.',
                        ],
                        [
                            'name' => 'Room With Free Cancellation',
                            'features' => [
                                'Free cancellation till 24 hrs before check-in',
                                'Stay in well-appointed room',
                            ],
                            'old_price' => $room['old_price'],
                            'price' => $room['price'],
                            'price_raw' => (int) preg_replace('/[^0-9]/', '', $room['price']),
                            'offer' => $room['offer'],
                            'tax_note' => '+ Taxes & Fees / night',
                            'description' => 'Flexible plan — cancel free of charge up to 24 hours before check-in.',
                        ],
                    ];
                @endphp

                @if (!empty($ratePlans))
                    <div class="sp-rateplan-section">

                        <div class="sp-rateplan-heading">
                            <h3>4 Room Types</h3>
                            <span>Prices shown are for the dates &amp; guests selected above</span>
                        </div>

                        <div class="sp-rateplan-panel">

                            <!-- Room overview — shows which room these plans belong to -->
                            <div class="sp-rp-overview">

                                <div class="sp-rp-overview-img">
                                    {{-- <span class="sp-rp-badge">{{ $room['offer'] }}</span> --}}
                                    <img src="{{ asset($room['images'][0]) }}" alt="{{ $room['name'] }}">
                                    {{-- <span class="sp-rp-guests">Max {{ $room['max_guests'] }} Guests</span> --}}
                                </div>

                                <div class="sp-rp-overview-body">

                                    <h4>{{ $room['name'] }}</h4>

                                    <div class="sp-rp-facts">
                                        <span><i class="fas fa-bed"></i> {{ $room['bed'] }}</span>
                                        <span><i class="fas fa-expand"></i> {{ $room['size'] }} Room</span>
                                        <span><i class="fas fa-bath"></i> Attached Bathroom</span>
                                    </div>

                                    <div class="sp-rp-divider"></div>

                                    <div class="sp-rp-amenities">
                                        @foreach (array_slice($room['amenities'], 0, 4) as $amenity)
                                            <span><i class="{{ $amenity['icon'] }}"></i> {{ $amenity['name'] }}</span>
                                        @endforeach
                                    </div>

                                    <a href="#family-details" class="sp-rp-link">View Details</a>

                                    <div class="sp-rp-note">
                                        <strong>Same Room. Multiple Rate Plans.</strong>
                                        Choose the plan that suits your needs and budget.
                                    </div>

                                </div>

                            </div>

                            <!-- Rate plan rows -->
                            <div class="sp-rp-rows">

                                @foreach ($ratePlans as $plan)
                                    <div class="sp-rp-row {{ !empty($plan['badge']) ? 'recommended' : '' }}">

                                        @if (!empty($plan['badge']))
                                            <span class="sp-rp-row-badge">{{ $plan['badge'] }}</span>
                                        @endif

                                        <div class="sp-rp-row-img">
                                            <img src="{{ asset($plan['image'] ?? $room['images'][0]) }}"
                                                alt="{{ $plan['name'] }}">
                                        </div>

                                        <div class="sp-rp-row-mid">
                                            <h5>{{ $plan['name'] }}</h5>
                                            <ul class="sp-rp-features">
                                                @foreach ($plan['features'] as $feature)
                                                    <li><i class="fas fa-circle"></i> {{ $feature }}</li>
                                                @endforeach
                                            </ul>
                                            {{-- @if (!empty($plan['description']))
                                                <button type="button" class="sp-rp-more"
                                                    onclick="this.nextElementSibling.classList.toggle('open')">
                                                    More Details <i class="fas fa-chevron-down"></i>
                                                </button>
                                                <div class="sp-rp-details">{{ $plan['description'] }}</div>
                                            @endif --}}
                                        </div>

                                        <div class="sp-rp-price-col">
                                            <div>
                                                <span class="sp-rp-strike">{{ $plan['old_price'] }}</span>
                                                <span class="sp-rp-off">{{ $plan['offer'] }}</span>
                                            </div>
                                            <div class="sp-rp-price">{{ $plan['price'] }}<small> / night</small></div>
                                            <div class="sp-rp-tax">{{ $plan['tax_note'] }}</div>
                                        </div>

                                        <div class="sp-rp-action-col">
                                            <button type="button" class="sp-rp-book-btn"
                                                data-plan-name="{{ $plan['name'] }}"
                                                data-plan-price="{{ $plan['price_raw'] ?? $plan['price'] }}">
                                                BOOK NOW
                                            </button>
                                            <a href="#family-details" class="sp-rp-view-link">View Details <i
                                                    class="fas fa-chevron-down" style="font-size:9px;"></i></a>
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
        document.addEventListener("DOMContentLoaded", function() {

            /* =====================================================
               SELECT YOUR STAY
               DATE + OCCUPANCY
            ===================================================== */

            const checkin =
                document.getElementById("sp-checkin");

            const checkout =
                document.getElementById("sp-checkout");

            const stayBookBtn =
                document.getElementById("sp-stay-book-btn");


            /*
             * ROOM OCCUPANCY FROM CONTROLLER
             */

            const baseAdults =
                {{ (int) ($room['base_adults'] ?? 2) }};

            const freeChildren =
                {{ (int) ($room['free_children'] ?? 0) }};

            const maxExtraAdults =
                {{ (int) ($room['max_extra_adults'] ?? 0) }};

            const extraAdultPrice =
                {{ (int) ($room['extra_adult_price'] ?? 0) }};


            /*
             * Initial counters
             */

            const counters = {

                adults: baseAdults,

                children: 0,

                rooms: 1

            };


            /* =====================================================
               DATE SETUP
            ===================================================== */

            function getTodayString() {

                const today =
                    new Date();

                const year =
                    today.getFullYear();

                const month =
                    String(
                        today.getMonth() + 1
                    ).padStart(2, "0");

                const day =
                    String(
                        today.getDate()
                    ).padStart(2, "0");

                return `${year}-${month}-${day}`;

            }


            function getNextDateString(dateString) {

                const date =
                    new Date(
                        dateString + "T00:00:00"
                    );

                date.setDate(
                    date.getDate() + 1
                );

                const year =
                    date.getFullYear();

                const month =
                    String(
                        date.getMonth() + 1
                    ).padStart(2, "0");

                const day =
                    String(
                        date.getDate()
                    ).padStart(2, "0");

                return `${year}-${month}-${day}`;

            }


            function syncDates() {

                if (!checkin || !checkout) {
                    return;
                }


                const today =
                    getTodayString();


                checkin.min =
                    today;


                checkout.min =
                    checkin.value ?
                    getNextDateString(checkin.value) :
                    today;


                /*
                 * Invalid checkout date clear karo
                 */

                if (
                    checkin.value &&
                    checkout.value &&
                    checkout.value <= checkin.value
                ) {

                    checkout.value = "";

                }

            }


            if (checkin) {

                checkin.addEventListener(
                    "change",
                    function() {

                        syncDates();

                        updateStayNote();

                    }
                );

            }


            if (checkout) {

                checkout.addEventListener(
                    "change",
                    function() {

                        updateStayNote();

                    }
                );

            }


            syncDates();


            /* =====================================================
               OCCUPANCY LIMITS
            ===================================================== */

            function getMaximumAdults() {

                return (
                    (baseAdults + maxExtraAdults) *
                    counters.rooms
                );

            }


            function getMaximumChildren() {

                return (
                    freeChildren *
                    counters.rooms
                );

            }


            function getMaximumGuests() {

                return (
                    (
                        baseAdults +
                        maxExtraAdults +
                        freeChildren
                    ) *
                    counters.rooms
                );

            }


            /* =====================================================
               STAY SUMMARY
            ===================================================== */

            function updateStayNote() {

                const note =
                    document.getElementById(
                        "sp-stay-note"
                    );


                if (!note) {
                    return;
                }


                const adultCount =
                    counters.adults;

                const childCount =
                    counters.children;

                const roomCount =
                    counters.rooms;


                if (
                    !checkin ||
                    !checkout ||
                    !checkin.value ||
                    !checkout.value
                ) {

                    note.innerHTML =
                        '<i class="fas fa-info-circle"></i> ' +
                        'Maximum ' +
                        getMaximumGuests() +
                        ' guests allowed in this room ' +
                        '(Adults + Children combined)';

                    return;

                }


                const start =
                    new Date(
                        checkin.value + "T00:00:00"
                    );

                const end =
                    new Date(
                        checkout.value + "T00:00:00"
                    );


                const difference =
                    end.getTime() -
                    start.getTime();


                const nights =
                    Math.ceil(
                        difference /
                        (1000 * 60 * 60 * 24)
                    );


                if (nights <= 0) {

                    note.innerHTML =
                        '<i class="fas fa-circle-exclamation"></i> ' +
                        'Please select a valid check-out date.';

                    return;

                }


                note.innerHTML =
                    '<i class="fas fa-calendar-check"></i> ' +
                    '<strong>' +
                    nights +
                    '</strong> ' +
                    (
                        nights === 1 ?
                        'Night' :
                        'Nights'
                    ) +
                    ' &nbsp;•&nbsp; ' +
                    '<strong>' +
                    adultCount +
                    '</strong> ' +
                    (
                        adultCount === 1 ?
                        'Adult' :
                        'Adults'
                    ) +
                    ' &nbsp;•&nbsp; ' +
                    '<strong>' +
                    childCount +
                    '</strong> ' +
                    (
                        childCount === 1 ?
                        'Child' :
                        'Children'
                    ) +
                    ' &nbsp;•&nbsp; ' +
                    '<strong>' +
                    roomCount +
                    '</strong> ' +
                    (
                        roomCount === 1 ?
                        'Room' :
                        'Rooms'
                    );

            }


            /* =====================================================
               EXTRA ADULT INFORMATION
            ===================================================== */

            function updateOccupancyInfo() {

                const totalBaseAdults =
                    baseAdults *
                    counters.rooms;


                const extraAdults =
                    Math.max(
                        0,
                        counters.adults -
                        totalBaseAdults
                    );


                const extraCharge =
                    extraAdults *
                    extraAdultPrice;


                const info =
                    document.getElementById(
                        "sp-extra-adult-summary"
                    );


                if (!info) {
                    return;
                }


                if (extraAdults > 0) {

                    info.innerHTML =
                        '<strong>' +
                        extraAdults +
                        ' Extra Adult' +
                        (
                            extraAdults > 1 ?
                            's' :
                            ''
                        ) +
                        '</strong>' +
                        ' · Extra Charge: ₹' +
                        extraCharge.toLocaleString(
                            "en-IN"
                        );

                    info.style.display =
                        "block";

                    info.style.color =
                        "#a96f18";

                } else {

                    info.innerHTML =
                        "";

                    info.style.display =
                        "none";

                }

            }


            /* =====================================================
               COUNTERS
            ===================================================== */

            document
                .querySelectorAll(".sp-counter-btn")
                .forEach(function(btn) {

                    btn.addEventListener(
                        "click",
                        function() {

                            const target =
                                this.dataset.target;

                            const step =
                                Number(
                                    this.dataset.step
                                );


                            if (
                                !Object.prototype.hasOwnProperty
                                .call(counters, target)
                            ) {
                                return;
                            }


                            let next =
                                counters[target] +
                                step;


                            /* ADULTS */

                            if (target === "adults") {

                                const maxAdults =
                                    getMaximumAdults();


                                next =
                                    Math.max(
                                        baseAdults *
                                        counters.rooms,
                                        Math.min(
                                            maxAdults,
                                            next
                                        )
                                    );

                            }


                            /* CHILDREN */

                            if (target === "children") {

                                const maxChildren =
                                    getMaximumChildren();


                                next =
                                    Math.max(
                                        0,
                                        Math.min(
                                            maxChildren,
                                            next
                                        )
                                    );

                            }


                            /* ROOMS */

                            if (target === "rooms") {

                                next =
                                    Math.max(
                                        1,
                                        Math.min(
                                            3,
                                            next
                                        )
                                    );


                                counters.rooms =
                                    next;


                                const minAdults =
                                    baseAdults *
                                    counters.rooms;

                                const maxAdults =
                                    getMaximumAdults();


                                if (
                                    counters.adults <
                                    minAdults
                                ) {

                                    counters.adults =
                                        minAdults;

                                }


                                if (
                                    counters.adults >
                                    maxAdults
                                ) {

                                    counters.adults =
                                        maxAdults;

                                }


                                const maxChildren =
                                    getMaximumChildren();


                                if (
                                    counters.children >
                                    maxChildren
                                ) {

                                    counters.children =
                                        maxChildren;

                                }

                            }


                            counters[target] =
                                next;


                            const countElement =
                                document.getElementById(
                                    target +
                                    "-count"
                                );


                            if (countElement) {

                                countElement.textContent =
                                    counters[target];

                            }


                            updateOccupancyInfo();

                            updateStayNote();

                        }
                    );

                });


            /*
             * Initial information
             */

            updateOccupancyInfo();

            updateStayNote();


            /* =====================================================
               🔍 SEARCH / AVAILABILITY
               — validates dates
               — fires `sp:search` custom event (AJAX hook)
               — updates heading subtitle
               — scrolls + highlights the Rate Plan section
            ===================================================== */

            function searchAvailability() {

                const checkinValue =
                    checkin ?
                    checkin.value :
                    "";

                const checkoutValue =
                    checkout ?
                    checkout.value :
                    "";


                /* --- Validation --- */

                if (
                    !checkinValue ||
                    !checkoutValue
                ) {

                    alert(
                        "Please select check-in and check-out dates."
                    );

                    return;

                }


                if (
                    checkoutValue <=
                    checkinValue
                ) {

                    alert(
                        "Check-out date must be after check-in date."
                    );

                    return;

                }


                const nights =
                    Math.ceil(
                        (
                            new Date(checkoutValue + "T00:00:00").getTime() -
                            new Date(checkinValue + "T00:00:00").getTime()
                        ) /
                        (1000 * 60 * 60 * 24)
                    );


                /* --- Search payload for future AJAX --- */

                const searchPayload = {

                    checkin: checkinValue,

                    checkout: checkoutValue,

                    nights: nights,

                    adults: counters.adults,

                    children: counters.children,

                    rooms: counters.rooms,

                    extra_adults:
                        Math.max(
                            0,
                            counters.adults -
                            (baseAdults * counters.rooms)
                        ),

                    extra_adult_price:
                        extraAdultPrice

                };


                /*
                 * Custom event — AJAX refresh ke liye:
                 *
                 *   document.addEventListener('sp:search', e => {
                 *       fetch('/api/room-availability?...', ...)
                 *   });
                 */

                document.dispatchEvent(
                    new CustomEvent(
                        "sp:search",
                        { detail: searchPayload }
                    )
                );


                /*
                 * Scroll to Rate Plan section & highlight
                 */

                const rateSection =
                    document.querySelector(
                        ".sp-rateplan-section"
                    );


                if (rateSection) {

                    rateSection.scrollIntoView(
                        {
                            behavior: "smooth",
                            block: "start"
                        }
                    );


                    rateSection.style.transition =
                        "box-shadow .3s ease";

                    rateSection.style.boxShadow =
                        "0 0 0 3px rgba(197, 138, 43, .35)";


                    setTimeout(
                        function() {

                            rateSection.style.boxShadow =
                                "none";

                        },
                        1500
                    );

                }


                /*
                 * Update the rate plan heading subtitle
                 * so user ko lage ki data refresh hua hai
                 */

                const headingSub =
                    document.querySelector(
                        ".sp-rateplan-heading span"
                    );


                if (headingSub) {

                    headingSub.textContent =
                        "Showing prices for " +
                        nights +
                        " " +
                        (nights === 1 ? "night" : "nights") +
                        ", " +
                        counters.adults +
                        " " +
                        (counters.adults === 1 ? "adult" : "adults") +
                        (
                            counters.children > 0 ?
                            ", " +
                            counters.children +
                            " " +
                            (counters.children === 1 ? "child" : "children") :
                            ""
                        ) +
                        " • " +
                        counters.rooms +
                        " " +
                        (counters.rooms === 1 ? "room" : "rooms");

                }

            }


            /* =====================================================
               WIRE UP BUTTONS
            ===================================================== */

            /*
             * Top "Select Your Stay" → SEARCH button
             */

            if (stayBookBtn) {

                stayBookBtn.addEventListener(
                    "click",
                    function() {

                        searchAvailability();

                    }
                );

            }


            /*
             * Rate Plan rows ka "BOOK NOW" button
             * — ab confirm dikhayega, aur event fire karega.
             * (Agar aap yahan bhi checkout redirect chaaho,
             *  to neeche comment wala code uncomment kar do.)
             */

            document
                .querySelectorAll(".sp-rp-book-btn")
                .forEach(function(btn) {

                    btn.addEventListener(
                        "click",
                        function() {

                            const planName =
                                this.dataset.planName;

                            const planPrice =
                                this.dataset.planPrice;


                            const ok =
                                confirm(
                                    "Selected Plan: " +
                                    planName +
                                    "\nPrice: ₹" +
                                    planPrice +
                                    " / night\n\nKya aap is plan ko book karna chahte hain?"
                                );


                            if (ok) {

                                document.dispatchEvent(
                                    new CustomEvent(
                                        "sp:plan-selected",
                                        {
                                            detail: {
                                                plan_name: planName,
                                                plan_price: planPrice,
                                                checkin:
                                                    checkin ?
                                                    checkin.value :
                                                    "",
                                                checkout:
                                                    checkout ?
                                                    checkout.value :
                                                    "",
                                                adults: counters.adults,
                                                children: counters.children,
                                                rooms: counters.rooms
                                            }
                                        }
                                    )
                                );


                                /* =========================================
                                   AGAR CHECKOUT PAR REDIRECT KARNA HO
                                   to neeche wala code uncomment karo:

                                const roomKey = @json(
                                    $room['name'] === 'Deluxe Family Room'
                                        ? 'family-room'
                                        : ($room['name'] === 'Deluxe Double Room'
                                            ? 'deluxe-double-room'
                                            : 'standar-room')
                                );

                                const params = new URLSearchParams({
                                    room: roomKey,
                                    room_name: @json($room['name']),
                                    room_price: planPrice,
                                    plan_name: planName,
                                    checkin: checkin ? checkin.value : "",
                                    checkout: checkout ? checkout.value : "",
                                    adults: counters.adults,
                                    children: counters.children,
                                    rooms: counters.rooms,
                                    extra_adults: Math.max(
                                        0,
                                        counters.adults - (baseAdults * counters.rooms)
                                    ),
                                    extra_adult_price: extraAdultPrice
                                });

                                window.location.href = "/checkout?" + params.toString();

                                   ========================================= */

                            }

                        }
                    );

                });


            /* =====================================================
               GALLERY
            ===================================================== */

            const mainImage =
                document.getElementById(
                    "sp-main-room-image"
                );


            const thumbnails =
                document.querySelectorAll(
                    ".sp-thumb"
                );


            thumbnails.forEach(
                function(thumb) {

                    thumb.addEventListener(
                        "click",
                        function() {

                            if (mainImage) {

                                mainImage.src =
                                    this.src;

                            }


                            thumbnails.forEach(
                                function(item) {

                                    item.classList.remove(
                                        "active"
                                    );

                                }
                            );


                            this.classList.add(
                                "active"
                            );

                        }
                    );

                }
            );


            /* =====================================================
               FULLSCREEN
            ===================================================== */

            const fullscreenBtn =
                document.getElementById(
                    "sp-fullscreen-btn"
                );


            if (
                fullscreenBtn &&
                mainImage
            ) {

                fullscreenBtn.addEventListener(
                    "click",
                    function() {

                        if (
                            mainImage.requestFullscreen
                        ) {

                            mainImage.requestFullscreen();

                        } else if (
                            mainImage.webkitRequestFullscreen
                        ) {

                            mainImage.webkitRequestFullscreen();

                        }

                    }
                );

            }


            /* =====================================================
               ROOM DETAILS TABS
            ===================================================== */

            const tabs =
                document.querySelectorAll(
                    ".sp-detail-tab"
                );


            const tabContents =
                document.querySelectorAll(
                    ".sp-tab-content"
                );


            tabs.forEach(
                function(tab) {

                    tab.addEventListener(
                        "click",
                        function() {

                            const target =
                                this.getAttribute(
                                    "data-tab"
                                );


                            tabs.forEach(
                                function(item) {

                                    item.classList.remove(
                                        "active"
                                    );

                                }
                            );


                            tabContents.forEach(
                                function(content) {

                                    content.classList.remove(
                                        "active"
                                    );

                                }
                            );


                            this.classList.add(
                                "active"
                            );


                            const targetContent =
                                document.getElementById(
                                    target
                                );


                            if (targetContent) {

                                targetContent.classList.add(
                                    "active"
                                );

                            }

                        }
                    );

                }
            );

        });
    </script>
@endsection
