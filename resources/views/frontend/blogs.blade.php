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
                 <h3>Blogs</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="{{ route('page.main') }}">Home</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>Blogs</li>
                     </ul>
                 </div>
             </div>
         </div>
     </section>
     <!--Page Header End-->
<!--Blog Page Start-->
        <section class="blog-page blog-page-three">
            <div class="container">
                <div class="row">
                    <!--Blog Three Single Start-->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="assets/images/blog/blog-3-1.jpg" alt="">
                                </div>
                                <div class="blog-three__date">
                                    <p>15 <span>Jun</span></p>
                                </div>
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-user"></span>
                                        </div>
                                        <p>adam Smith</p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="far fa-comments"></span>
                                        </div>
                                        <p>01 comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title"><a href="blog-details.html">relaxing & travel in our
                                        hotel</a></h3>
                                <div class="blog-three__read-more">
                                    <a href="{{route('page.blogDetails')}}">read more<span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog Three Single End-->
                    <!--Blog Three Single Start-->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="assets/images/blog/blog-3-2.jpg" alt="">
                                </div>
                                <div class="blog-three__date">
                                    <p>22 <span>Feb</span></p>
                                </div>
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-user"></span>
                                        </div>
                                        <p>adam Smith</p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="far fa-comments"></span>
                                        </div>
                                        <p>01 comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title"><a href="blog-details.html">Enjoy your holidays</a></h3>
                                <div class="blog-three__read-more">
                                    <a href="{{route('page.blogDetails')}}">read more<span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog Three Single End-->
                    <!--Blog Three Single Start-->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="assets/images/blog/blog-3-3.jpg" alt="">
                                </div>
                                <div class="blog-three__date">
                                    <p>05 <span>Mar</span></p>
                                </div>
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-user"></span>
                                        </div>
                                        <p>adam Smith</p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="far fa-comments"></span>
                                        </div>
                                        <p>01 comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title"><a href="blog-details.html">Beautiful appointed suites</a>
                                </h3>
                                <div class="blog-three__read-more">
                                    <a href="{{route('page.blogDetails')}}">read more<span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog Three Single End-->
                    <!--Blog Three Single Start-->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="assets/images/blog/blog-3-4.jpg" alt="">
                                </div>
                                <div class="blog-three__date">
                                    <p>15 <span>Jun</span></p>
                                </div>
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-user"></span>
                                        </div>
                                        <p>adam Smith</p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="far fa-comments"></span>
                                        </div>
                                        <p>01 comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title"><a href="blog-details.html">Best Hotels for a Short
                                        Escape</a></h3>
                                <div class="blog-three__read-more">
                                    <a href="{{route('page.blogDetails')}}">read more<span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog Three Single End-->
                    <!--Blog Three Single Start-->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="assets/images/blog/blog-3-5.jpg" alt="">
                                </div>
                                <div class="blog-three__date">
                                    <p>22 <span>Feb</span></p>
                                </div>
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-user"></span>
                                        </div>
                                        <p>adam Smith</p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="far fa-comments"></span>
                                        </div>
                                        <p>01 comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title"><a href="blog-details.html">Find the Hotel That Fits
                                        You</a></h3>
                                <div class="blog-three__read-more">
                                    <a href="{{route('page.blogDetails')}}">read more<span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog Three Single End-->
                    <!--Blog Three Single Start-->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="blog-three__single">
                            <div class="blog-three__img-box">
                                <div class="blog-three__img">
                                    <img src="assets/images/blog/blog-3-6.jpg" alt="">
                                </div>
                                <div class="blog-three__date">
                                    <p>05 <span>Mar</span></p>
                                </div>
                            </div>
                            <div class="blog-three__content">
                                <ul class="blog-three__list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <span class="icon-user"></span>
                                        </div>
                                        <p>adam Smith</p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <span class="far fa-comments"></span>
                                        </div>
                                        <p>01 comment</p>
                                    </li>
                                </ul>
                                <h3 class="blog-three__title"><a href="blog-details.html">5-Star Experience on a
                                        Budget</a></h3>
                                <div class="blog-three__read-more">
                                    <a href="{{route('page.blogDetails')}}">read more<span class="icon-right-arrow"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Blog Three Single End-->
                </div>
            </div>
        </section>
        <!--Blog Page End-->
   
 @endsection
 @section('js')
 @endsection
