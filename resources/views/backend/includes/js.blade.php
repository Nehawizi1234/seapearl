 <!-- Required vendors -->
 <script src="{{ asset('backend/vendor/global/global.min.js') }}"></script>
 <script src="{{ asset('backend/vendor/jquery-nice-select/js/jquery.nice-select.min.js') }}"></script>
 '
 <script src="{{ asset('backend/vendor/apexchart/apexchart.js') }}"></script>
 <script src="{{ asset('backend/vendor/raphael/raphael.min.js') }}"></script>
 <script src="{{ asset('backend/vendor/morris/morris.min.js') }}"></script>
 <script src="{{ asset('backend/js/plugins-init/morris-init.js') }}"></script>
 <script src="{{ asset('backend/vendor/chart.js/Chart.bundle.min.js') }}"></script>

 <!-- Dashboard 1 -->
 <script src="{{ asset('backend/js/dashboard/dashboard-1.js') }}"></script>

 <script src="{{ asset('backend/vendor/owl-carousel/owl.carousel.js') }}"></script>
 <script src="{{ asset('backend/vendor/bootstrap-datetimepicker/js/moment.js') }}"></script>
 <script src="{{ asset('backend/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js') }}"></script>
 <script src="{{ asset('assets/backend/vendor/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
 <script src="{{ asset('backend/js/custom.min.js') }}"></script>
 <script src="{{ asset('backend/js/dlabnav-init.js') }}"></script>
 <script src="{{ asset('backend/js/demo.js') }}"></script>
 <!-- DataTables CSS -->
 <!-- DataTables JS -->
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
 
 @yield('js')
 <script>
     function TravlCarousel() {
         jQuery('.front-view-slider').owlCarousel({
             loop: false,
             margin: 15,
             nav: true,
             autoplaySpeed: 3000,
             navSpeed: 3000,
             paginationSpeed: 3000,
             slideSpeed: 3000,
             smartSpeed: 3000,
             autoplay: false,
             animateOut: 'fadeOut',
             dots: true,
             navText: ['<i class="fas fa-arrow-left"></i>', '<i class="fas fa-arrow-right"></i>'],
             responsive: {
                 0: {
                     items: 1
                 },

                 768: {
                     items: 2
                 },

                 1400: {
                     items: 2
                 },
                 1600: {
                     items: 3
                 },
                 1750: {
                     items: 3
                 }
             }
         })
     }

     jQuery(window).on('load', function() {
         setTimeout(function() {
             TravlCarousel();
         }, 1000);
     });
 </script>
 <script>
     $(function() {
         $('#datetimepicker').datetimepicker({
             inline: true,
         });
     });
     $(document).ready(function() {
         $(".booking-calender .fa.fa-clock-o").removeClass(this);
         $(".booking-calender .fa.fa-clock-o").addClass('fa-clock');
     });
 </script>
