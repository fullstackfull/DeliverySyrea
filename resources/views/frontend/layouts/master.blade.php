<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" @if(app()->getLocale() == 'ar') dir="rtl"@endif>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, minimum-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="shortcut icon" href="{{ settings()->favicon_image }}" type="image/x-icon">
    <title>@yield('title')</title>
    
    <!-- ===== Fonts (New Design) ===== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- ===== Bootstrap (Legacy - for existing sections) ===== -->
    <link rel="stylesheet" href="{{ static_asset('frontend/css/bootstrap.min.css') }}"/>
    
    <!-- ===== Font Awesome (Legacy) ===== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"/>
    
    <!-- ===== Legacy CSS (will be replaced section by section) ===== -->
    <link rel="stylesheet" href="{{ static_asset('frontend/css/style.css') }}"/> 
    <link rel="stylesheet" href="{{ static_asset('frontend/css/odometer.css') }}"/> 
    <link rel="stylesheet" href="{{ static_asset('frontend/css/swiper-bundle.min.css') }}"/>
    <link rel="stylesheet" href="{{ static_asset('backend/vendor') }}/toastr/toastr.min.css">
    
    <!-- ===== New Design CSS (Delivery Syria Theme) ===== -->
    <style>
        :root{
            /* ===== Legacy Variables (from settings) ===== */
            --bs-white: {{ settings()->text_color ?? '#191512' }}; 
            --bs-primary: {{ settings()->primary_color ?? '#F15A24' }};
            
            /* ===== New Design Variables ===== */
            --orange: #F15A24;
            --orange-deep: #D7440F;
            --orange-soft: #FEEFE8;
            --ink: #191512;
            --ink-2: #2A241F;
            --paper: #FBF8F5;
            --line: #EADFD6;
            --muted: #7A6F66;
            --radius: 14px;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        
        body {
            background: var(--paper);
            color: var(--ink);
            line-height: 1.75;
            font-family: 'IBM Plex Sans Arabic', sans-serif;
        }
        
        html[lang="en"] body {
            font-family: 'Inter', sans-serif;
            line-height: 1.7;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Alexandria', sans-serif;
            line-height: 1.4;
        }
        
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; }
        
        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 22px;
        }
        
        /* ===== Language Visibility ===== */
        html[lang="ar"] .lang-en { display: none !important; }
        html[lang="en"] .lang-ar { display: none !important; }
        
        /* ===== Eyebrow ===== */
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--orange-deep);
            letter-spacing: .04em;
            margin-bottom: 14px;
        }
        
        html[lang="en"] .eyebrow {
            text-transform: uppercase;
            letter-spacing: .07em;
        }
        
        .eyebrow::before {
            content: "";
            display: block;
            width: 34px;
            height: 3px;
            border-radius: 2px;
            background: linear-gradient(to left, var(--orange), transparent);
        }
        
        html[dir="ltr"] .eyebrow::before {
            background: linear-gradient(to right, var(--orange), transparent);
        }
        
        /* ===== Section ===== */
        .section { padding: 84px 0; }
        
        .section-head {
            max-width: 660px;
            margin-bottom: 46px;
        }
        
        .section-head h2 {
            font-size: clamp(1.5rem, 3.2vw, 2.12rem);
            font-weight: 700;
        }
        
        .section-head p {
            color: var(--muted);
            margin-top: 10px;
        }
        
        /* ===== Buttons ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--orange);
            color: #fff;
            font-weight: 600;
            font-family: 'Alexandria';
            padding: 11px 24px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            font-size: .9rem;
            transition: background .2s, transform .15s;
            white-space: nowrap;
        }
        
        .btn:hover {
            background: var(--orange-deep);
            transform: translateY(-1px);
        }
        
        .btn-ghost {
            background: transparent;
            color: var(--ink);
            border: 1.5px solid var(--line);
        }
        
        .btn-ghost:hover {
            background: #fff;
            border-color: var(--orange);
            color: var(--orange-deep);
        }
        
        /* ===== Language Switch ===== */
        .lang-switch {
            font-family: 'Alexandria';
            font-weight: 700;
            font-size: .84rem;
            border: 1.5px solid var(--line);
            background: #fff;
            color: var(--ink);
            padding: 9px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        
        .lang-switch:hover {
            border-color: var(--orange);
            color: var(--orange-deep);
        }
        
        /* ===== Speed Lines Motif ===== */
        .speedlines {
            position: relative;
            height: 10px;
            width: 38px;
            flex-shrink: 0;
        }
        
        .speedlines span {
            position: absolute;
            inset-inline-start: 0;
            height: 2.5px;
            border-radius: 3px;
            background: var(--orange);
        }
        
        .speedlines span:nth-child(1) { top: 0; width: 100%; }
        .speedlines span:nth-child(2) { top: 4px; width: 70%; }
        .speedlines span:nth-child(3) { top: 8px; width: 42%; }
        
        /* ===== Focus Visible ===== */
        :focus-visible {
            outline: 3px solid var(--orange);
            outline-offset: 2px;
            border-radius: 4px;
        }
        
        /* ===== Responsive ===== */
        @media (max-width: 760px) {
            .section { padding: 58px 0; }
        }
    </style>
    
    @stack('styles') 
</head>
<body>   
    @include('frontend.layouts.navbar')
    
    <main>
        @yield('content') 
    </main>
    
    @include('frontend.layouts.footer')
    
    <!-- ===== Legacy Scripts ===== -->
    <script src="{{ static_asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ static_asset('frontend/js/bootstrap.bundle.min.js') }}"></script> 
    <script src="{{ static_asset('frontend/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ static_asset('frontend/js/jquery.odometer.min.js') }}"></script>
    <script src="{{ static_asset('frontend/js/theme.js') }}"></script> 
    <script src="{{ static_asset('backend/vendor') }}/toastr/toastr.min.js"></script> 
    
    {!! Toastr::message() !!}
    
    <!-- ===== New Design Scripts ===== -->
    <script>
        // Language switcher (AR <-> EN)
        const root = document.documentElement;
        
        function setLang(lang) {
            root.setAttribute('lang', lang);
            root.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
            try { 
                history.replaceState(null, '', lang === 'en' ? '?lang=en' : location.pathname); 
            } catch(e) {}
        }
        
        // Initialize language from URL parameter
        if (new URLSearchParams(location.search).get('lang') === 'en') {
            setLang('en');
        }
        
        // Language switch button handler (if exists in navbar)
        document.addEventListener('DOMContentLoaded', function() {
            const langSwitch = document.getElementById('langSwitch');
            if (langSwitch) {
                langSwitch.addEventListener('click', () => {
                    setLang(root.getAttribute('lang') === 'ar' ? 'en' : 'ar');
                });
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>