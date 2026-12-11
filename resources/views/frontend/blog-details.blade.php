 @extends('frontend.includes.layout')

 @section('css')
     <style>
         .blog-details__content table {
             width: 100%;
             border-collapse: collapse;
             margin: 20px 0;
         }

         .blog-details__content table th,
         .blog-details__content table td {
             border: 1px solid #dee2e6;
             padding: 10px 14px;
         }

         .blog-details__content table th {
             background: #f8f9fa;
             font-weight: 600;
         }

         .blog-details__content img {
             max-width: 100%;
             height: auto;
             border-radius: 8px;
             margin: 15px 0;
         }

         .blog-details__content blockquote {
             border-left: 4px solid #b98432;
             padding: 10px 20px;
             background: #fdf9f3;
             margin: 20px 0;
             font-style: italic;
         }
     </style>
 @endsection
 @section('content')
     <!--Page Header Start-->
     <!--Page Header Start-->
     <section class="page-header">
         @php
             // Use blog's featured image as banner background
$bg =
    $blog->featured_image ??
    $page->field('banner.background', 'assets/images/backgrounds/page-header-bg.jpg');
$bgSrc = str_starts_with($bg, 'uploads/') ? asset('storage/' . $bg) : asset($bg);
         @endphp
         <div class="page-header__bg" style="background-image: url({{ $bgSrc }});"></div>
         <div class="container">
             <div class="page-header__inner">
                 {{-- Banner Heading = Blog Title --}}
                 <h3>{{ $blog->title }}</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li>
                             <a href="{{ route('page.main') }}">
                                 {{ $page->field('banner.breadcrumb_home', 'Home') }}
                             </a>
                         </li>
                         <li><span class="fas fa-angle-right"></span></li>
                         {{-- Blogs list link --}}
                         <li>
                             <a href="{{ route('page.blogs') }}">
                                 {{ $page->field('banner.breadcrumb_parent', 'Blogs') }}
                             </a>
                         </li>
                         <li><span class="fas fa-angle-right"></span></li>
                         {{-- Current blog title (truncated) --}}
                         <li>{{ \Illuminate\Support\Str::limit($blog->title, 40) }}</li>
                     </ul>
                 </div>
             </div>
         </div>
     </section>
     <!--Blog Details Start -->
     <section class="blog-details">
         <div class="container">
             <div class="row">
                 <!--Start Sidebar-->
                 <div class="col-xl-4 col-lg-5">
                     <div class="sidebar sidebar--four">
                         <!--Start Sidebar Single-->
                         <div class="sidebar__single sidebar__post wow fadeInUp" data-wow-delay=".1s">
                             <h3 class="sidebar__title">Recent Post</h3>
                             <div class="sidebar__post-box">
                                 @forelse ($recentPosts as $r)
                                     @php
                                         $rimg = str_starts_with($r->featured_image, 'uploads/')
                                             ? asset('storage/' . $r->featured_image)
                                             : asset($r->featured_image);
                                     @endphp
                                     <div class="sidebar__post-single">
                                         <div class="sidebar-post__img">
                                             <img src="{{ $rimg }}" alt="{{ $r->title }}">
                                         </div>
                                         <div class="sidebar__post-content-box">
                                             <h3>
                                                 <a href="{{ route('page.blogDetails', $r->slug) }}">
                                                     {{ \Illuminate\Support\Str::limit($r->title, 45) }}
                                                 </a>
                                             </h3>
                                             <p class="sidebar__post-desc">
                                                 {{ \Illuminate\Support\Str::limit($r->short_description ?? 'Read more about ' . $r->title, 80) }}
                                             </p>
                                         </div>
                                     </div>
                                 @empty
                                     <p class="text-muted" style="font-size:14px;">No recent posts.</p>
                                 @endforelse
                             </div>
                         </div>

                     </div>
                 </div>
                 <!--End Sidebar-->
                 <div class="col-xl-8 col-lg-7">
                     <div class="blog-details__left">
                         <div class="blog-details__img-box-1">
                             <div class="blog-details__img">
                                 @php
                                     $mainImg = str_starts_with($blog->featured_image, 'uploads/')
                                         ? asset('storage/' . $blog->featured_image)
                                         : asset($blog->featured_image);
                                 @endphp
                                 <img src="{{ $mainImg }}" alt="{{ $blog->title }}">
                             </div>
                             <div class="blog-details__date">
                                 <p>
                                     {{ $blog->published_at ? $blog->published_at->format('d') : '12' }}<br>
                                     <span>{{ $blog->published_at ? $blog->published_at->format('M') : 'Nov' }}</span>
                                 </p>
                             </div>
                         </div>

                         <div class="blog-details__content">
                             <h3 class="blog-details__title">{{ $blog->title }}</h3>

                             {!! $blog->content !!}

                          

                             @if ($blog->content_2)
                                 {!! $blog->content_2 !!}
                             @endif

                         </div>
                     </div>
                 </div>
             </div>
         </div>
         </div>
     </section>
     <!--Blog Details Start-->
 @endsection
 @section('js')
 @endsection
