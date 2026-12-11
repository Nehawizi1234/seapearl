 @extends('frontend.includes.layout')

 @section('css')
     <style>

     </style>
 @endsection
 @section('content')
     <!--Page Header Start-->
     <!--Page Header Start-->
     <section class="page-header">
         @php
             $bg = $page->field('banner.background', 'assets/images/backgrounds/page-header-bg.jpg');
             $bgSrc = str_starts_with($bg, 'uploads/') ? asset('storage/' . $bg) : asset($bg);
         @endphp
         <div class="page-header__bg" style="background-image: url({{ $bgSrc }});"></div>
         <div class="container">
             <div class="page-header__inner">
                 <h3>{{ $page->field('banner.heading', 'Blogs') }}</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="{{ route('page.main') }}">{{ $page->field('banner.breadcrumb_home', 'Home') }}</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>{{ $page->field('banner.breadcrumb_cur', 'Blogs') }}</li>
                     </ul>
                 </div>
             </div>
         </div>
     </section>
     <!--Page Header End-->
     <!--Page Header End-->
     <!--Blog Page Start-->
     <!--Blog Page Start-->
     <section class="blog-page blog-page-three">
         <div class="container">
             <div class="row">
                 @forelse ($blogs as $b)
                     @php
                         $imgSrc = str_starts_with($b->featured_image, 'uploads/')
                             ? asset('storage/' . $b->featured_image)
                             : asset($b->featured_image);
                     @endphp

                     <div class="col-xl-4 col-lg-4 col-md-6">
                         <div class="blog-three__single">
                             <div class="blog-three__img-box">
                                 <div class="blog-three__img">
                                     <img src="{{ $imgSrc }}" alt="{{ $b->title }}">
                                 </div>
                                 <div class="blog-three__date">
                                     <p>
                                         {{ $b->published_at ? $b->published_at->format('d') : '01' }}
                                         <span>{{ $b->published_at ? $b->published_at->format('M') : 'Jan' }}</span>
                                     </p>
                                 </div>
                             </div>
                             <div class="blog-three__content">
                               
                                 <h3 class="blog-three__title">
                                     <a href="{{ route('page.blogDetails', $b->slug) }}">{{ $b->title }}</a>
                                 </h3>
                                 <div class="blog-three__read-more">
                                     <a href="{{ route('page.blogDetails', $b->slug) }}">
                                         read more<span class="icon-right-arrow"></span>
                                     </a>
                                 </div>
                             </div>
                         </div>
                     </div>
                 @empty
                     <div class="col-12 text-center py-5">
                         <p class="text-muted">No blogs yet.</p>
                     </div>
                 @endforelse
             </div>
         </div>
     </section>
     <!--Blog Page End-->
     <!--Blog Page End-->
 @endsection
 @section('js')
 @endsection
