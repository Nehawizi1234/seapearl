  <script src="{{ asset('assets/js/jquery-latest.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/jarallax.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.ajaxchimp.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.appear.min.js') }}"></script>
  <script src="{{ asset('assets/js/swiper.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('assets/js/wNumb.min.js') }}"></script>
  <script src="{{ asset('assets/js/wow.js') }}"></script>
  <script src="{{ asset('assets/js/isotope.js') }}"></script>
  <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
  <script src="{{ asset('assets/js/marquee.min.js') }}"></script>
  <script src="{{ asset('assets/js/countdown.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery-sidebar-content.js') }}"></script>
  <script src="{{ asset('assets/js/aos.js') }}"></script>
  <script src="{{ asset('assets/js/odometer.min.js') }}"></script>
  <script src="{{ asset('assets/js/vegas.min.js') }}"></script>
  <script src="{{ asset('assets/js/gsap/gsap.js') }}"></script>
  <script src="{{ asset('assets/js/gsap/ScrollTrigger.js') }}"></script>
  <script src="{{ asset('assets/js/gsap/SplitText.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- template js -->
  <script src="{{ asset('assets/js/script.js') }}"></script>
  <script>
      document.addEventListener("DOMContentLoaded", function() {
          // Slug from Laravel
          const slug = "{{ $slug ?? '' }}";

          if (!slug) return;

          const tabId = "#" + slug;

          // Remove all active classes
          document.querySelectorAll(".tab").forEach(t => t.classList.remove("active-tab"));
          document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active-btn"));

          // Open correct tab
          const activeTab = document.querySelector(tabId);
          if (activeTab) activeTab.classList.add("active-tab");

          // Highlight correct button
          const activeBtn = document.querySelector(`[data-tab="${tabId}"]`);
          if (activeBtn) activeBtn.classList.add("active-btn");
      });
  </script>
  {{-- <script>
      const modal = document.getElementById("qrModal");
      const btn = document.getElementById("payBtn");
      const span = document.getElementsByClassName("close")[0];

      btn.onclick = function(e) {
          e.preventDefault();
          modal.style.display = "block";
      }

      span.onclick = function() {
          modal.style.display = "none";
      }

      window.onclick = function(event) {
          if (event.target == modal) {
              modal.style.display = "none";
          }
      }
  </script> --}}
  <script>
      const modal = document.getElementById("payModal");
      const btn = document.getElementById("payBtn");
      const closeBtn = document.querySelector(".close");

      btn.onclick = function(e) {
          e.preventDefault();
          modal.style.display = "block";
      }

      closeBtn.onclick = function() {
          modal.style.display = "none";
      }

      window.onclick = function(e) {
          if (e.target === modal) {
              modal.style.display = "none";
          }
      }
  </script>
   <script>
document.addEventListener("DOMContentLoaded", function () {
    // Read room name from URL
    const params = new URLSearchParams(window.location.search);
    const room = params.get("room");

    if (room) {
        // For normal <select>
        const select = document.querySelector("select[name='room_type']") 
                     || document.querySelector(".selectmenu");

        if (!select) return;

        // Set value in <select>
        Array.from(select.options).forEach(option => {
            if (option.text.trim().toLowerCase() === room.trim().toLowerCase()) {
                option.selected = true;
            }
        });

        // If using "nice-select" plugin → update UI text
        const niceSelect = document.querySelector(".nice-select .current");
        if (niceSelect) {
            niceSelect.textContent = room;
        }
    }
});
</script>

