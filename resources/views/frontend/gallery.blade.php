 @extends('frontend.includes.layout')

 @section('css')
     <style>
         .gallery-two__image img {
             height: 300px !important;
             object-fit: cover;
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

     <!--Gallery Two Start-->
     <section class="gallery-two gallery-page">
         <div class="container">
             <div class="row">
                 @forelse ($galleries as $g)
                     @php
                         $imgSrc = str_starts_with($g->image, 'uploads/')
                             ? asset('storage/' . $g->image)
                             : asset($g->image);
                     @endphp

                     <div class="col-xl-3 col-lg-6 col-md-6">
                         <div class="gallery-two__single">
                             <div class="gallery-two__image">
                                 <img src="{{ $imgSrc }}" alt="{{ $g->title ?? 'Gallery' }}">

                                 <div class="gallery-two__icon">
                                     <a href="{{ $imgSrc }}" class="img-popup">
                                         <span class="icon-add"></span>
                                     </a>
                                 </div>
                             </div>
                         </div>
                     </div>
                 @empty
                     <div class="col-12 text-center py-5">
                         <p class="text-muted">No images in gallery yet.</p>
                     </div>
                 @endforelse
             </div>
         </div>
     </section>
     <!--Gallery Two End-->
 @endsection
 @section('js')
 @endsection
