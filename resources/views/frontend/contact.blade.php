@extends('frontend.includes.layout')

@section('css')
    <style></style>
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
                <h3>{{ $page->field('banner.heading', 'Contact') }}</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li>
                            <a href="{{ route('page.main') }}">
                                {{ $page->field('banner.breadcrumb_home', 'Home') }}
                            </a>
                        </li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>{{ $page->field('banner.breadcrumb_cur', 'Contact') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!--Contact Info Start-->
    <section class="contact-info">
        <div class="container">
            <div class="row">

                {{-- Card 1 — Call Us --}}
                <div class="col-xl-4 col-lg-6 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <span class="{{ $page->field('info.card1_icon', 'icon-call') }}"></span>
                        </div>
                        <p>{{ $page->field('info.card1_label', 'Call Us') }}</p>

                        @php $phone1 = $page->field('info.card1_line1'); @endphp
                        @if ($phone1)
                            <h5><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone1) }}">{{ $phone1 }}</a></h5>
                        @endif

                        @php $phone2 = $page->field('info.card1_line2'); @endphp
                        @if ($phone2)
                            <h5><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone2) }}">{{ $phone2 }}</a></h5>
                        @endif
                    </div>
                </div>

                {{-- Card 2 — Mail Us --}}
                <div class="col-xl-4 col-lg-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <span class="{{ $page->field('info.card2_icon', 'icon-mail') }}"></span>
                        </div>
                        <p>{{ $page->field('info.card2_label', 'Mail Us') }}</p>

                        @php $email1 = $page->field('info.card2_line1'); @endphp
                        @if ($email1)
                            <h5><a href="mailto:{{ $email1 }}">{{ $email1 }}</a></h5>
                        @endif

                        @php $email2 = $page->field('info.card2_line2'); @endphp
                        @if ($email2)
                            <h5><a href="mailto:{{ $email2 }}">{{ $email2 }}</a></h5>
                        @endif
                    </div>
                </div>

                {{-- Card 3 — Our Address --}}
                <div class="col-xl-4 col-lg-6 wow fadeInRight" data-wow-delay="400ms">
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <span class="{{ $page->field('info.card3_icon', 'icon-pin') }}"></span>
                        </div>
                        <p>{{ $page->field('info.card3_label', 'Our Address') }}</p>
                        <h5>{{ $page->field('info.card3_line1') }}</h5>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--Contact Info End-->

    <!--Contact Page Start-->
    <section class="contact-page">
        <div class="container">
            <div class="contact-page__inner">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="contact-page__left">
                            @php $mapEmbed = $page->field('form.map_embed'); @endphp
                            @if ($mapEmbed)
                                <iframe src="{{ $mapEmbed }}"
                                        width="600" height="450"
                                        style="border:0;"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        class="google-map__one"></iframe>
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact-page__right">
                            <h3 class="contact-page__form-title">
                                {{ $page->field('form.form_title', 'Get A Free Quote') }}
                            </h3>

                            <form class="contact-form-validated contact-page__form"
                                  action="{{ route('send.contact') }}"
                                  method="POST"
                                  id="contactForm">
                                @csrf
                                <input type="hidden" name="source" value="Contact Page">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-page__input-box">
                                            <input type="text" name="name" placeholder="Your name" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-page__input-box">
                                            <input type="email" name="email" placeholder="Your Email" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-page__input-box">
                                            <input type="text" placeholder="Phone" name="phone" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                        <div class="contact-page__input-box">
                                            <input type="text" placeholder="Subject" name="subject" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="contact-page__input-box text-message-box">
                                            <textarea name="message" placeholder="Messege" required></textarea>
                                        </div>
                                        <div class="contact-page__btn-box">
                                            <button type="submit" class="footer-widget__newsletter-btn thm-btn">
                                                {{ $page->field('form.submit_text', 'Send A Message') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="result"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Page End-->
@endsection

@section('js')
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const resultDiv = form.querySelector('.result');
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerText;

            btn.disabled = true;
            btn.innerText = 'Sending...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            })
            .then(res => res.json())
            .then(data => {
                resultDiv.innerHTML = `<div class="alert alert-success mt-3">${data.message}</div>`;
                form.reset();
                btn.disabled = false;
                btn.innerText = originalText;
            })
            .catch(() => {
                resultDiv.innerHTML = '<div class="alert alert-danger mt-3">Something went wrong. Please try again.</div>';
                btn.disabled = false;
                btn.innerText = originalText;
            });
        });
    </script>
@endsection