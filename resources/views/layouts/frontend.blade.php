<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['site_name'] ?? 'Rixos') . ' - Luxury Hotel')</title>
    <meta name="keywords" content="{{ $settings['meta_keywords'] ?? '' }}">
    <meta name="description" content="{{ $settings['meta_description'] ?? '' }}">
    <link rel="shortcut icon" href="{{ asset($settings['site_favicon'] ?? 'assets/frontend/img/favicon.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Urbanist:wght@300;400;500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}" />
    
    <!-- Dynamic Branding Styles -->
    <style>
        :root {
            --primary-color: {{ $settings['primary_color'] ?? '#BD945A' }};
            --secondary-color: {{ $settings['secondary_color'] ?? '#aa8453' }};
        }
        
        /* Elements that should have the primary color as TEXT */
        .navbar .navbar-nav .nav-link.active,
        .footer .bottom .links ul li a:hover,
        .section-title span, .section-subtitle,
        .rooms-card .content .title a:hover,
        .calendar-icon, .price-amount,
        .contact-info .icon i {
            color: var(--primary-color) !important;
        }
        
        /* Elements that should have the primary color as BACKGROUND */
        .btn-1, .button, .navbar .navbar-nav .nav-link::after,
        .owl-theme .owl-dots .owl-dot.active span,
        .progress-wrap::after, .footer .top .social-icons ul li a:hover {
            background-color: var(--primary-color) !important;
        }

        /* Ensure TEXT and ICONS remain visible on buttons with primary background */
        .btn-1, .button, .btn-1 a, .button a, .btn-1 i, .button i {
            color: #fff !important; /* Force white text and icons on primary buttons */
            border-color: var(--primary-color) !important;
        }

        /* Progress wrap icon fix */
        .progress-wrap i {
            color: var(--primary-color) !important;
        }
        .progress-wrap::after {
            background-color: #f8f8f8 !important; /* Lighter background for the progress circle */
        }
    </style>
    @stack('styles')
</head>
<body>
    @if(($settings['maintenance_mode'] ?? '0') == '1' && !(auth()->check() && auth()->user()->isAdmin()))
        <div style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: #050505; z-index: 9999999; display: flex; align-items: center; justify-content: center; text-align: center; color: white; background-image: radial-gradient(circle at center, #111 0%, #050505 100%);">
            <style>body { overflow: hidden !important; }</style>
            <div style="max-width: 600px; padding: 50px; border: 1px solid rgba(189, 148, 90, 0.15); border-radius: 30px; background: rgba(10, 10, 10, 0.4); backdrop-filter: blur(15px); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                <div style="margin-bottom: 35px;">
                    <img src="{{ asset($settings['site_logo'] ?? 'assets/frontend/img/logo.png') }}" style="max-height: 80px; width: auto;" alt="Logo">
                </div>
                <h1 style="font-size: 38px; font-weight: bold; margin-bottom: 20px; font-family: 'Gilda Display', serif; color: var(--primary-color, #BD945A); letter-spacing: 1px;">Under Royal Renovation</h1>
                <p style="color: #888; margin-bottom: 40px; line-height: 1.8; font-size: 17px; font-family: 'Urbanist', sans-serif;">We are currently polishing our digital experience to match our world-class hospitality. We will be back shortly with more luxury.</p>
                <div style="display: inline-block; padding: 14px 45px; border: 1px solid var(--primary-color, #BD945A); border-radius: 0; color: var(--primary-color, #BD945A); text-transform: uppercase; letter-spacing: 5px; font-size: 13px; font-weight: 500; animation: pulse 2s infinite; font-family: 'Urbanist', sans-serif;">Coming Back Soon</div>
            </div>
        </div>
        <style>
            @keyframes pulse {
                0% { opacity: 1; }
                50% { opacity: 0.5; }
                100% { opacity: 1; }
            }
        </style>
    @endif

    @include('frontend.partials.preloader')

    <!-- Progress scroll totop -->
    <div class="progress-wrap cursor-pointer">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    @include('frontend.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('frontend.partials.footer')

    <!-- jQuery -->
    <script src="{{ asset('assets/frontend/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/jquery-migrate-3.4.1.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/modernizr-2.6.2.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/jquery.isotope.v3.0.2.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/scrollIt.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/YouTubePopUp.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/select2.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/datepicker.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom.js') }}"></script>
    @stack('scripts')
</body>
</html>
