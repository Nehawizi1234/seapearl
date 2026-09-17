@extends('frontend.includes.layout')

@section('css')

@endsection


@section('content')

    <!-- =========================
         PAGE HEADER
    ========================== -->

    <section class="page-header">

        <div class="page-header__bg"
            style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }});">
        </div>

        <div class="container">

            <div class="page-header__inner">

                <h3>Rooms</h3>

                <div class="thm-breadcrumb__inner">

                    <ul class="thm-breadcrumb list-unstyled">

                        <li>
                            <a href="{{ route('page.main') }}">
                                Home
                            </a>
                        </li>

                        <li>
                            <span class="fas fa-angle-right"></span>
                        </li>

                        <li>
                            Rooms
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         ROOMS PAGE
    ========================== -->

    <section class="sp-rooms-page">

        <div class="sp-rooms-container">


            <!-- =====================================================
                 DELUXE FAMILY ROOM
            ====================================================== -->

            <article class="sp-room-card">

                <!-- IMAGE ONLY -->

                <div class="sp-room-image">

                    <img
                        src="{{ asset('assets/images/resources/_DSC0697.JPG') }}"
                        alt="Deluxe Family Room">

                </div>


                <!-- CONTENT -->

                <div class="sp-room-content">

                    <div class="sp-room-top">

                        <h2 class="sp-room-title">

                            <a href="{{ route('page.roomdetails', 'family-room') }}">

                                Deluxe Family Room

                            </a>

                        </h2>


                        <a
                            href="{{ route('page.roomdetails', 'family-room') }}"
                            class="sp-room-view-btn">

                            View Details

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>


                    <!-- RATING -->

                    <div class="sp-room-rating">

                        <span class="sp-room-stars">
                            ★★★★★
                        </span>

                        <span class="sp-room-rating-text">
                            4.8 Based on 25 Reviews
                        </span>

                    </div>


                    <!-- OFFER + PRICE -->

                    <div class="sp-room-price">

                        <span class="sp-room-offer">
                            20% OFF
                        </span>

                        <span class="sp-room-old-price">
                            ₹3,125
                        </span>

                        <span class="sp-room-current-price">
                            ₹2,500
                        </span>

                        <span class="sp-room-night">
                            / night
                        </span>

                    </div>


                    <!-- DETAILS -->

                    <h4 class="sp-room-details-title">
                        Room Details:
                    </h4>


                    <ul class="sp-room-details">

                        <li class="sp-room-detail">

                            <i class="fas fa-expand"></i>

                            Room size:
                            <strong>35 sqm</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-user"></i>

                            Adults:
                            <strong>3</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-bed"></i>

                            Bed:
                            <strong>1 King Bed</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-users"></i>

                            Max Guests:
                            <strong>5</strong>

                        </li>

                    </ul>


                    <!-- DESCRIPTION -->

                    <p class="sp-room-description">

                        Spacious and comfortable family room with modern amenities,
                        a relaxing atmosphere and everything you need for a pleasant stay.

                    </p>


                    <!-- SERVICES -->

                    <div class="sp-room-services">

                        <span class="sp-room-service">

                            <i class="icon-wifi"></i>

                            Free WiFi

                        </span>


                        <span class="sp-room-service">

                            <i class="icon-television"></i>

                            1 TV

                        </span>


                        <span class="sp-room-service">

                            <i class="icon-coffee-cup"></i>

                            Breakfast

                        </span>

                    </div>

                </div>

            </article>



            <!-- =====================================================
                 DELUXE DOUBLE ROOM
            ====================================================== -->

            <article class="sp-room-card">

                <div class="sp-room-image">

                    <img
                        src="{{ asset('assets/images/fwddeluxedoubleroom/_DSC0794.jpg') }}"
                        alt="Deluxe Double Room">

                </div>


                <div class="sp-room-content">

                    <div class="sp-room-top">

                        <h2 class="sp-room-title">

                            <a href="{{ route('page.roomdetails', 'deluxe-double-room') }}">

                                Deluxe Double Room

                            </a>

                        </h2>


                        <a
                            href="{{ route('page.roomdetails', 'deluxe-double-room') }}"
                          
                           class="sp-room-view-btn">
                            View Details

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>


                    <div class="sp-room-rating">

                        <span class="sp-room-stars">
                            ★★★★★
                        </span>

                        <span class="sp-room-rating-text">
                            4.8 Based on 25 Reviews
                        </span>

                    </div>


                    <div class="sp-room-price">

                        <span class="sp-room-offer">
                            20% OFF
                        </span>

                        <span class="sp-room-old-price">
                            ₹2,000
                        </span>

                        <span class="sp-room-current-price">
                            ₹1,600
                        </span>

                        <span class="sp-room-night">
                            / night
                        </span>

                    </div>


                    <h4 class="sp-room-details-title">
                        Room Details:
                    </h4>


                    <ul class="sp-room-details">

                        <li class="sp-room-detail">

                            <i class="fas fa-expand"></i>

                            Room size:
                            <strong>35 sqm</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-user"></i>

                            Adults:
                            <strong>3</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-bed"></i>

                            Bed:
                            <strong>1 King Bed</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-users"></i>

                            Max Guests:
                            <strong>4</strong>

                        </li>

                    </ul>


                    <p class="sp-room-description">

                        Ideal for couples or two guests seeking extra comfort,
                        with modern amenities and a peaceful atmosphere.

                    </p>


                    <div class="sp-room-services">

                        <span class="sp-room-service">

                            <i class="icon-wifi"></i>

                            Free WiFi

                        </span>


                        <span class="sp-room-service">

                            <i class="icon-television"></i>

                            1 TV

                        </span>


                        <span class="sp-room-service">

                            <i class="icon-coffee-cup"></i>

                            Breakfast

                        </span>

                    </div>

                </div>

            </article>



            <!-- =====================================================
                 STANDARD ROOM
            ====================================================== -->

            <article class="sp-room-card">

                <div class="sp-room-image">

                    <img
                        src="{{ asset('assets/images/fwdstandardroom/_DSC0812.jpg') }}"
                        alt="Standard Room">

                </div>


                <div class="sp-room-content">

                    <div class="sp-room-top">

                        <h2 class="sp-room-title">

                           <a href="{{ route('page.roomdetails', 'standar-room') }}">

                                Standard Room

                            </a>

                        </h2>


                        <a
                            href="{{ route('page.roomdetails', 'standar-room') }}"
                            class="sp-room-view-btn">

                            View Details

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>


                    <div class="sp-room-rating">

                        <span class="sp-room-stars">
                            ★★★★★
                        </span>

                        <span class="sp-room-rating-text">
                            4.7 Based on 20 Reviews
                        </span>

                    </div>


                    <div class="sp-room-price">

                        <span class="sp-room-offer">
                            17% OFF
                        </span>

                        <span class="sp-room-old-price">
                            ₹1,800
                        </span>

                        <span class="sp-room-current-price">
                            ₹1,500
                        </span>

                        <span class="sp-room-night">
                            / night
                        </span>

                    </div>


                    <h4 class="sp-room-details-title">
                        Room Details:
                    </h4>


                    <ul class="sp-room-details">

                        <li class="sp-room-detail">

                            <i class="fas fa-expand"></i>

                            Room size:
                            <strong>33 sqm</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-user"></i>

                            Adults:
                            <strong>3</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-bed"></i>

                            Bed:
                            <strong>1 King Bed</strong>

                        </li>

                        <li class="sp-room-detail">

                            <i class="fas fa-users"></i>

                            Max Guests:
                            <strong>3</strong>

                        </li>

                    </ul>


                    <p class="sp-room-description">

                        A cozy and comfortable room for a relaxing stay,
                        designed with essential amenities for a pleasant visit.

                    </p>


                    <div class="sp-room-services">

                        <span class="sp-room-service">

                            <i class="icon-wifi"></i>

                            Free WiFi

                        </span>


                        <span class="sp-room-service">

                            <i class="icon-television"></i>

                            1 TV

                        </span>


                        <span class="sp-room-service">

                            <i class="icon-coffee-cup"></i>

                            Breakfast

                        </span>

                    </div>

                </div>

            </article>


        </div>

    </section>

@endsection


@section('js')
@endsection