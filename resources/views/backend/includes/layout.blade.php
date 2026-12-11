<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no">

    <title>Sea Pearl Admin</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('backend/images/favicon.png') }}" />
    @include('backend.includes.css')
    @yield('css')
    <style>
                /* ============== NOTIFICATION DROPDOWN SCROLL ============== */
        .notification_dropdown .dropdown-menu {
            padding: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
            border: 1px solid #eef1f6;
        }

        .notification_dropdown .widget-media {
            scrollbar-width: thin;
            scrollbar-color: #c58a2b #f1f3f5;
        }

        .notification_dropdown .widget-media::-webkit-scrollbar {
            width: 6px;
        }

        .notification_dropdown .widget-media::-webkit-scrollbar-track {
            background: #f1f3f5;
            border-radius: 4px;
        }

        .notification_dropdown .widget-media::-webkit-scrollbar-thumb {
            background: #c58a2b;
            border-radius: 4px;
        }

        .notification_dropdown .widget-media::-webkit-scrollbar-thumb:hover {
            background: #a96f18;
        }

        /* Remove bullets from timeline in dropdown */
        .notification_dropdown .timeline {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .notification_dropdown .timeline > li {
            list-style: none;
            margin-bottom: 10px;
        }

        .notification_dropdown .timeline-panel {
            display: flex;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            transition: background 0.15s;
        }

        .notification_dropdown .timeline-panel:hover {
            background: #fafbfc;
        }

        /* View all link */
        .notification_dropdown .all-notification {
            display: block;
            text-align: center;
            padding: 12px;
            border-top: 1px solid #eef1f6;
            font-size: 12.5px;
            font-weight: 600;
            color: #b98432;
            text-decoration: none;
            transition: background 0.15s;
        }

        .notification_dropdown .all-notification:hover {
            background: #fdf9f3;
            color: #a96f18;
        }
        /* ============================================
       SIDEBAR — SAFE CUSTOM SCROLL
       ============================================ */

        /* Sidebar itself — fixed height, scrollable */
        .dlabnav {
            height: calc(100vh - 90px) !important;
            /* Header height minus */
            max-height: calc(100vh - 90px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-bottom: 20px !important;
        }

        /* Inner scroll wrapper */
        .dlabnav-scroll {
            max-height: 100% !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-bottom: 30px !important;
        }

        /* Custom scrollbar */
        .dlabnav::-webkit-scrollbar,
        .dlabnav-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .dlabnav::-webkit-scrollbar-track,
        .dlabnav-scroll::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
        }

        .dlabnav::-webkit-scrollbar-thumb,
        .dlabnav-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.35);
            border-radius: 10px;
        }

        .dlabnav::-webkit-scrollbar-thumb:hover,
        .dlabnav-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.55);
        }

        /* Footer/copyright always visible at bottom */
        .dlabnav .copyright {
            padding: 15px 10px 5px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 15px;
        }
    </style>
    <script>
        // Dummy PerfectScrollbar — theme JS crash nahi karega
        // Lekin CSS-based scroll kaam karega
        window.PerfectScrollbar = function() {
            return {
                destroy: function() {},
                update: function() {},
                updateHandlerA: function() {}
            };
        };
    </script>
</head>

<body>

    <!--*******************
  Preloader start
 ********************-->
    <div id="preloader">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div>
    <!--*******************
  Preloader end
 ********************-->

    <!--**********************************
  Main wrapper start
 ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
   Nav header start
  ***********************************-->
        <div class="nav-header">
            <a href="{{ route('page.main') }}" class="brand-logo">
                <img src="{{ asset('assets/images/resources/origsea.png') }}" alt="" style="height: 82px;">
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
   Nav header end
  ***********************************-->

        <!--**********************************
   Header start
  ***********************************-->
        @include('backend.includes.header')
        <!--**********************************
   Header end ti-comment-alt
  ***********************************-->

        <!--**********************************
   Sidebar start
  ***********************************-->
        @include('backend.includes.sidebar')
        <!--**********************************
   Sidebar end
  ***********************************-->

        <!--**********************************
   Content body start
  ***********************************-->
        <div class="content-body">
            @yield('content')
        </div>
        <!--**********************************
   Content body end
  ***********************************-->



        <!--**********************************
   Footer start
  ***********************************-->
        @includes('backend.includes.footer')
        <!--**********************************
   Footer end
  ***********************************-->

        <!--**********************************
  Support ticket button start
  ***********************************-->

        <!--**********************************
  Support ticket button end
  ***********************************-->


    </div>
    <!--**********************************
  Main wrapper end
 ***********************************-->

    <!--**********************************
  Scripts
 ***********************************-->
    @include('backend.includes.js')
    @yield('script')
</body>

</html>
