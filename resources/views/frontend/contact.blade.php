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
                 <h3>Contact</h3>
                 <div class="thm-breadcrumb__inner">
                     <ul class="thm-breadcrumb list-unstyled">
                         <li><a href="index.html">Home</a></li>
                         <li><span class="fas fa-angle-right"></span></li>
                         <li>Contact</li>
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
                 <!--Contact Two Single Start-->
                 <div class="col-xl-4 col-lg-6 wow fadeInLeft" data-wow-delay="100ms">
                     <div class="contact-info__single">
                         <div class="contact-info__icon">
                             <span class="icon-call"></span>
                         </div>
                         <p>Call Us</p>
                         <h5><a href="tel:558270575405">+91-9933272874</a></h5>
                         <h5><a href="tel:558270575405">+91-9933243567</a></h5>
                     </div>
                 </div>
                 <!--Contact Two Single End-->
                 <!--Contact Two Single Start-->
                 <div class="col-xl-4 col-lg-6 wow fadeInUp" data-wow-delay="200ms">
                     <div class="contact-info__single">
                         <div class="contact-info__icon">
                             <span class="icon-mail"></span>
                         </div>
                         <p>Mail Us</p>
                         <h5><a href="mailto:seapearlhomestay059@gmail.com">seapearlhomestay059@gmail.com</a></h5>
                         <h5><a href="nishahomestay4682@gmail.com">nishahomestay4682@gmail.com</a></h5>
                     </div>
                 </div>
                 <!--Contact Two Single End-->
                 <!--Contact Two Single Start-->
               
                 <!--Contact Two Single End-->
                 <!--Contact Two Single Start-->
                 <div class="col-xl-4 col-lg-6 wow fadeInRight" data-wow-delay="400ms">
                     <div class="contact-info__single">
                         <div class="contact-info__icon">
                             <span class="icon-pin"></span>
                         </div>
                         <p>Our Address</p>
                         <h5>Phonix Bay, road, opp. Mansha Palace, Marine Hill, Sri Vijaya Puram, Andaman and Nicobar Islands 744101
</h5>
                     </div>
                 </div>
                 <!--Contact Two Single End-->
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
                           
                                 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3907.254793667222!2d92.73237637481903!3d11.67634638853253!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3088959e9b1481eb%3A0x7eb8dd4f5f68adfe!2sMPGM%2BGXH%20Marine%20Dockyard%2C%20Cholunga%20Wharf%2C%20Phoenix%20Bay%2C%20Sri%20Vijaya%20Puram%2C%20Andaman%20and%20Nicobar%20Islands%20744101!5e0!3m2!1sen!2sin!4v1764423929080!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="google-map__one"></iframe>
                                 
                         </div>
                     </div>
                     <div class="col-xl-6">
                         <div class="contact-page__right">
                             <h3 class="contact-page__form-title">Get A Free Quote</h3>
                            <form class="contact-form-validated contact-page__form" action="#" method="POST">
    @csrf
    <input type="hidden" name="source" value="Contact Page">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6 col-md-6">
                                         <div class="contact-page__input-box">
                                             <input type="text" name="name" placeholder="Your name" required="">
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6 col-md-6">
                                         <div class="contact-page__input-box">
                                             <input type="email" name="email" placeholder="Your Email" required="">
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6 col-md-6">
                                         <div class="contact-page__input-box">
                                             <input type="text" placeholder="Phone" name="phone" required="">
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6 col-md-6">
                                         <div class="contact-page__input-box">
                                             <input type="text" placeholder="Subject" name="subject" required="">
                                         </div>
                                     </div>
                                     <div class="col-xl-12">
                                         <div class="contact-page__input-box text-message-box">
                                             <textarea name="message" placeholder="Messege" required="" name="message"></textarea>
                                         </div>
                                         <div class="contact-page__btn-box">
                                             <button type="submit" class="footer-widget__newsletter-btn thm-btn">Send
                                                 A Message</button>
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
 @endsection
