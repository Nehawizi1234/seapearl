 @extends('frontend.includes.layout')

 @section('css')
     <style>

     </style>
 @endsection
 @section('content')
     <!--Page Header Start-->
     <section class="page-header">
         <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
         </div>
         <div class="container">
             <div class="page-header__inner">
                 <h3>Blogs Details</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="{{ route('page.main') }}">Home</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>Blogs Details</li>
                     </ul>
                 </div>
             </div>
         </div>
     </section>
     <!--Page Header End-->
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
                                    <div class="sidebar__post-single">
                                        <div class="sidebar-post__img">
                                            <img src="assets/images/blog/recent-post-img-1.jpg" alt="">
                                        </div>
                                        <div class="sidebar__post-content-box">
                                            <h3><a href="#">Tips, Reviews & Stories to Make Your Stay Better</a>
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="sidebar__post-single">
                                        <div class="sidebar-post__img">
                                            <img src="assets/images/blog/recent-post-img-2.jpg" alt="">
                                        </div>
                                        <div class="sidebar__post-content-box">
                                            <h3><a href="#">Plan Like a Pro – Discover Must-Read Hotel Blogs</a>
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="sidebar__post-single">
                                        <div class="sidebar-post__img">
                                            <img src="assets/images/blog/recent-post-img-3.jpg" alt="">
                                        </div>
                                        <div class="sidebar__post-content-box">
                                            <h3><a href="#">Plan Like a Pro – Discover Must-Read Hotel Blogs</a>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--End Sidebar Single-->

                           

                        </div>
                    </div>
                    <!--End Sidebar-->
                    <div class="col-xl-8 col-lg-7">
                        <div class="blog-details__left">
                            <div class="blog-details__img-box-1">
                                <div class="blog-details__img">
                                    <img src="assets/images/blog/blog-details-img-1.jpg" alt="">
                                </div>
                                <div class="blog-details__date">
                                    <p>12<br><span>Nov</span></p>
                                </div>
                            </div>
                            <div class="blog-details__content">
                               
                                <h3 class="blog-details__title">Supervisor Disapproved of Latest Work.
                                </h3>
                                <p class="blog-details__text-1">Your team's brilliance, determination, and confidence
                                    will drive you to conquer new frontiers; greatness lies within you. greatnes lies
                                    within w ill driveYour team's brilliance, determination, and confidence will drive
                                    you to conquer new frontiers; greatness lies within you. greatnes lies within w ill
                                    driveYour team's brilliance, determination, and confidence will drive you to conquer
                                    new frontiers; greatness lies within you.</p>
                                <p class="blog-details__text-2">The wise man therefore always holds in these matters to
                                    this principle of selection. He rejects pleasures to secure other greater pleasures,
                                    or else he endures pains to avoid worse pains to the selection point.</p>
                                <div class="blog-details__author-box">
                                    <h4 class="blog-details__author-text">“Your team's brilliance, determination, and
                                        confidence will drive you to conquer new frontiers; greatness lies within you.
                                        greatnes lies within driveYour team's brilliance, determination, and confidence
                                        will drive you to conquer new frontiers; greatness lies within you”</h4>
                                    <p class="blog-details__author-name">Kane Williamson<span> / CEO</span></p>
                                </div>
                                <h3 class="blog-details__title-2">Real Guest Stories Unforgettable Stays at Hotelux</h3>
                                <p class="blog-details__text-3">Out enigma ad minim veniam, quis nostrud exercitation
                                    ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute inure dolor in
                                    the reprehenderit in voluptate velit esse cillum dolore eu fugiat null pariatur.
                                    Excepteur snit occaecat cupidatat non proident, sunt in culpa qui officia deserunt
                                    mollit anim id est laborum.</p>
                                <div class="blog-details__img-box">
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="blog-details__img-box-img">
                                                <img src="assets/images/blog/blog-details-img-box-img-1.jpg" alt="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="blog-details__img-box-img">
                                                <img src="assets/images/blog/blog-details-img-box-img-2.jpg" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                   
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
