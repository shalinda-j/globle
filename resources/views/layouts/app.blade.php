<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    @php
        $settings = \App\Models\SiteSetting::current();
        $siteName = $settings->site_name ?? 'Jayalath Global';
    @endphp

    <!-- SEO Meta -->
    <meta name="description" content="@yield('description', $settings->meta_description ?? 'Expert immigration, visa consulting, and workforce solutions.')"/>
    <meta name="keywords" content="@yield('keywords', $settings->meta_keywords ?? 'immigration, visa, consulting, workforce, recruitment')">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    @hasSection('og_title')
    <meta property="og:title" content="@yield('og_title')">
    @else
    <meta property="og:title" content="@yield('title', $siteName)">
    @endif
    <meta property="og:description" content="@yield('description', $settings->meta_description ?? 'Expert immigration, visa consulting, and workforce solutions.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($settings && $settings->about_image)
    <meta property="og:image" content="{{ asset($settings->about_image) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    @hasSection('og_title')
    <meta name="twitter:title" content="@yield('og_title')">
    @else
    <meta name="twitter:title" content="@yield('title', $siteName)">
    @endif
    <meta name="twitter:description" content="@yield('description', $settings->meta_description ?? 'Expert immigration, visa consulting, and workforce solutions.')">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SITE TITLE -->
    <title>@yield('title', $siteName . ' — Visa & Immigration Experts')</title>

    <!-- FAVICON -->
    @if($settings && $settings->favicon)
        <link rel="shortcut icon" href="{{ asset('storage/' . $settings->favicon) }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('storage/' . $settings->favicon) }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    @endif
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/apple-touch-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/apple-touch-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/apple-touch-icon-76x76.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- GOOGLE FONTS - Inter for Gen-Z feel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Muli:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- FONT ICONS -->
    <link href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('css/flaticon.css') }}" rel="stylesheet">

    <!-- PLUGINS STYLESHEET -->
    <link href="{{ asset('css/menu.css') }}" rel="stylesheet">
    <link id="effect" href="{{ asset('css/dropdown-effects/fade-down.css') }}" media="all" rel="stylesheet">
    <link href="{{ asset('css/tweenmax.css') }}" rel="stylesheet">
    <link href="{{ asset('css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/owl.theme.default.min.css') }}" rel="stylesheet">

    <!-- TEMPLATE CSS - Theme Color -->
    @php
        $themeColor = $settings->theme_color ?? 'red';
    @endphp
    <link href="{{ asset('css/' . $themeColor . '.css') }}" rel="stylesheet">

    <!-- RESPONSIVE CSS -->
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">

    <!-- Custom Gen-Z Enhancements -->
    <style>
        body { font-family: 'Inter', 'Muli', sans-serif; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Inter', sans-serif; font-weight: 700; }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            width: 56px;
            height: 56px;
            background: #25D366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 4px 20px rgba(37,211,102,0.4);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 28px rgba(37,211,102,0.55);
            color: #fff;
        }
        .whatsapp-float .wa-tooltip {
            position: absolute;
            right: 64px;
            background: #1a1a1a;
            color: #fff;
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }
        .whatsapp-float:hover .wa-tooltip { opacity: 1; }

        /* Alert styling */
        .alert { border-radius: 8px; font-size: 14px; }
        .alert-success { background: #d1fae5; border-color: #6ee7b7; color: #065f46; }
        .alert-danger { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }

        /* Input error state */
        input.input-error, textarea.input-error, select.input-error {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239,68,68,0.15) !important;
        }

        /* Search form in header */
        .header-search-form { display: flex; align-items: center; gap: 6px; }
        .header-search-form input {
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
            outline: none;
            width: 160px;
            transition: width 0.3s, border-color 0.2s;
        }
        .header-search-form input:focus { width: 220px; border-color: #dc2626; }
        .header-search-form button {
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            padding: 0;
        }
        .header-search-form button:hover { color: #dc2626; }

        /* Trust badge strip */
        .trust-badge-strip { background: #f8fafc; border-bottom: 1px solid #e5e7eb; padding: 8px 0; }
        .trust-badge-strip .badge-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin: 0 16px;
        }
        .trust-badge-strip .badge-item i { color: #dc2626; }

        /* Modern card hover */
        .hover-lift { transition: transform 0.2s, box-shadow 0.2s; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.12) !important; }

        /* Back to top */
        #backToTop {
            position: fixed;
            bottom: 95px;
            right: 30px;
            z-index: 9998;
            width: 42px;
            height: 42px;
            background: rgba(220,38,38,0.9);
            color: #fff;
            border: none;
            border-radius: 50%;
            font-size: 16px;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 12px rgba(220,38,38,0.3);
            transition: transform 0.2s;
        }
        #backToTop:hover { transform: translateY(-2px); }
    </style>

    @stack('styles')
    @yield('cta_styles')

    <!-- Google Analytics -->
    @if($settings && $settings->google_analytics_id)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings->google_analytics_id }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $settings->google_analytics_id }}');
    </script>
    @endif

    <!-- Facebook Pixel -->
    @if($settings && $settings->facebook_pixel_id)
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $settings->facebook_pixel_id }}');
        fbq('track', 'PageView');
    </script>
    @endif

    <!-- Custom Scripts -->
    @if($settings && $settings->custom_scripts)
        {!! $settings->custom_scripts !!}
    @endif
</head>

<body>

    <!-- PRELOADER SPINNER -->
    <div id="loader-wrapper">
        <div id="loader"><div class="cssload-box-loading"></div></div>
    </div>

    <!-- PAGE CONTENT -->
    <div id="page" class="page">

        @include('partials.header')

        <!-- FLASH MESSAGES -->
        @if(session('success') || session('error') || $errors->any())
        <div class="container" style="padding-top:16px; padding-bottom:4px;">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <ul class="mb-0 pl-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>
        @endif

        @yield('content')

        @include('partials.footer')

    </div><!-- END PAGE CONTENT -->

    <!-- BACK TO TOP -->
    <button id="backToTop" title="Back to top" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- WHATSAPP FLOATING BUTTON -->
    @if($settings && $settings->whatsapp_number)
    @php
        $waNumber = preg_replace('/[^0-9+]/', '', $settings->whatsapp_number);
        $waNumber = ltrim($waNumber, '+');
        $waMessage = urlencode('Hi! I found you on ' . ($settings->site_name ?? 'your website') . ' and would like to know more about your services.');
    @endphp
    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat on WhatsApp">
        <span class="wa-tooltip">Chat with us on WhatsApp</span>
        <i class="fab fa-whatsapp"></i>
    </a>
    @endif

    <!-- EXTERNAL SCRIPTS -->
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/modernizr.custom.js') }}"></script>
    <script src="{{ asset('js/jquery.easing.js') }}"></script>
    <script src="{{ asset('js/jquery.appear.js') }}"></script>
    <script src="{{ asset('js/menu.js') }}"></script>
    <script src="{{ asset('js/materialize.js') }}"></script>
    <script src="{{ asset('js/jquery.scrollto.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('js/jquery.validate.min.js') }}"></script>

    <!-- Form JS -->
    <script src="{{ asset('js/hero-request-form.js') }}"></script>
    <script src="{{ asset('js/contact-form.js') }}"></script>
    <script src="{{ asset('js/request-form.js') }}"></script>
    <script src="{{ asset('js/hero-register-form.js') }}"></script>

    <!-- Custom Script -->
    <script src="{{ asset('js/custom.js') }}"></script>

    <!-- Back To Top + Search -->
    <script>
        $(document).ready(function() {
            // Back to top
            var $btn = $('#backToTop');
            $(window).scroll(function() {
                if ($(this).scrollTop() > 400) {
                    $btn.css('display', 'flex');
                } else {
                    $btn.hide();
                }
            });
            $btn.click(function() {
                $('html, body').animate({ scrollTop: 0 }, 400);
            });
        });
    </script>

    @stack('scripts')

    <!--[if lt IE 9]>
        <script src="{{ asset('js/html5shiv.js') }}" type="text/javascript"></script>
        <script src="{{ asset('js/respond.min.js') }}" type="text/javascript"></script>
    <![endif]-->

</body>
</html>
