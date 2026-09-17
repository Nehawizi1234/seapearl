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
         <div class="page-header__bg"
             style="background-image: url(assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg);">
         </div>
         <div class="container">
             <div class="page-header__inner">
                 <h3>Our Gallery</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="index.html">Home</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>Our Gallery</li>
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
                 <!--Gallery Two Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg') }}"
                                 alt="">
                             <div class="gallery-two__icon">
                                 <a href="assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0733.jpg"
                                     class="img-popup"><span class="icon-add"></span></a>
                             </div>
                             {{-- <div class="gallery-two__text">
                                 <h3><a href="gallery.html">Swimming Pool</a></h3>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <!--Gallery Two Single End-->
                 <!--Gallery Two Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg') }}"
                                 alt="">
                             <div class="gallery-two__icon">
                                 <a href="assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0734.jpg"
                                     class="img-popup"><span class="icon-add"></span></a>
                             </div>
                             {{-- <div class="gallery-two__text">
                                 <h3><a href="gallery.html">Spa</a></h3>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <!--Gallery Two Single End-->
                 <!--Gallery Two Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg') }}"
                                 alt="">
                             <div class="gallery-two__icon">
                                 <a href="assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0736.jpg"
                                     class="img-popup"><span class="icon-add"></span></a>
                             </div>
                             {{-- <div class="gallery-two__text">
                                 <h3><a href="gallery.html">Wedding Ceremony</a></h3>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <!--Gallery Two Single End-->
                 <!--Gallery Two Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg') }}"
                                 alt="">
                             <div class="gallery-two__icon">
                                 <a href="assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0741.jpg"
                                     class="img-popup"><span class="icon-add"></span></a>
                             </div>
                             {{-- <div class="gallery-two__text">
                                 <h3><a href="gallery.html">Restaurant</a></h3>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <!--Gallery Two Single End-->
                 <!--Gallery Two Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg') }}"
                                 alt="">
                             <div class="gallery-two__icon">
                                 <a href="assets/images/fwdphotosofreceptiondininglobbyandouterview/_DSC0746.jpg"
                                     class="img-popup"><span class="icon-add"></span></a>
                             </div>
                             {{-- <div class="gallery-two__text">
                                 <h3><a href="gallery.html">Restaurant</a></h3>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <!--Gallery Two Single End-->
                 <!--Gallery Two Single Start-->
                 <div class="col-xl-3 col-lg-6 col-md-6">
                     <div class="gallery-two__single">
                         <div class="gallery-two__image">
                             <img src="{{ asset('assets/images/fwdphotosofreceptiondininglobbyandouterview/ceb3d254d19cb2b879fe9d98b06ddc3e.png') }}"
                                 alt="">
                             <div class="gallery-two__icon">
                                 <a href="assets/images/fwdphotosofreceptiondininglobbyandouterview/ceb3d254d19cb2b879fe9d98b06ddc3e.png"
                                     class="img-popup"><span class="icon-add"></span></a>
                             </div>
                             {{-- <div class="gallery-two__text">
                                 <h3><a href="gallery.html">Room View</a></h3>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <!--Gallery Two Single End-->
                
             </div>
         </div>
     </section>
     <!--Gallery Two End-->
 @endsection
 @section('js')
 @endsection
