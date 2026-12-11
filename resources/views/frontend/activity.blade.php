@extends('frontend.includes.layout')

@section('css')
    <style>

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
                <h3>{{ $page->field('banner.heading', 'Activity') }}</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li>
                            <a href="{{ route('page.main') }}">
                                {{ $page->field('banner.breadcrumb_home', 'Home') }}
                            </a>
                        </li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>{{ $page->field('banner.breadcrumb_cur', 'Activity') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <section class="services-one" style="padding-top:50px;">
        <div class="wow fadeInUp" data-wow-delay="300ms"></div>
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <span class="section-title__tagline">
                        {{ $page->field('main.tagline', 'Activities') }}
                    </span>
                </div>
                <h2 class="section-title__title title-animation">
                    {!! $page->field('main.heading', 'Our <span>Activities</span>') !!}
                </h2>
            </div>

            <div class="row">
                @forelse ($activities as $activity)
                    @php
                        $imgSrc = str_starts_with($activity->image, 'uploads/')
                            ? asset('storage/' . $activity->image)
                            : asset($activity->image);

                        $waNumber = '919933272874';
                        $waText = urlencode($activity->whatsapp_message ?? $activity->title);
                        $waLink = "https://wa.me/{$waNumber}?text={$waText}";
                    @endphp
                    <div class="col-md-4 mb-4">
                        <div class="services-one__single" style="position: relative;">

                            <div class="services-one__img-box" style="position: relative;">
                                @if ($activity->category_label)
                                    <div class="services-heading-overlay"
                                        style="
                                            position: absolute;
                                            top: 15px;
                                            left: 15px;
                                            background: rgba(0,0,0,0.6);
                                            color: #fff;
                                            padding: 6px 12px;
                                            font-size: 13px;
                                            font-weight: 600;
                                            border-radius: 5px;
                                            z-index: 10;">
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
                                        style="font-size:28px; color:#b19e87;"></i>
                                </div>
                                <h3 class="services-one__title">{{ $activity->title }}</h3>

                                @if ($activity->description)
                                    <p class="services-one__text">
                                        {{ $activity->description }}
                                    </p>
                                @endif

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
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No activities available.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@section('js')
@endsection
