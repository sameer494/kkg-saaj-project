<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <meta name="description" content="@yield('meta_description', 'Kisan Khidmat Ghar Saaj — One-stop agricultural service center at the Panchayat level providing government schemes, quality seeds, fertilizers, technical advice, and weather information. Run by Mehtab Bhatti, Saaj, Rajouri, J&K.')">
    <meta name="keywords" content="Kisan Khidmat Ghar, KKG Saaj, farmer services, PM-KISAN, KCC, agricultural inputs, seeds, fertilizers, subsidy, Rajouri, Jammu Kashmir, HADP">
    <meta name="author" content="Kisan Khidmat Ghar Saaj">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Kisan Khidmat Ghar Saaj')">
    <meta property="og:description" content="One-stop agricultural service center — government schemes, seeds, fertilizers, and technical advice for farmers in Saaj, Rajouri, J&K.">
    <meta property="og:image" content="@yield('og_image', asset('images/kkg-logo.png'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Kisan Khidmat Ghar Saaj">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Kisan Khidmat Ghar Saaj')">
    <meta name="twitter:description" content="One-stop agricultural service center for farmers in Saaj, Rajouri, J&K.">

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#2d5016">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="KKG Saaj">

    <!-- Structured Data -->
    @verbatim
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Kisan Khidmat Ghar, Saaj B",
        "description": "One-stop agricultural service center providing government schemes, seeds, fertilizers, and technical advice.",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Saaj B, Near Elite Public Higher Secondary School",
            "addressLocality": "Thanamandi",
            "addressRegion": "Rajouri, Jammu & Kashmir",
            "postalCode": "185212",
            "addressCountry": "IN"
        },
        "telephone": "+91 70065 96673",
        "openingHours": "Mo-Sa 09:00-17:00"
    }
    </script>
    @endverbatim

    <title>@yield('title', 'Kisan Khidmat Ghar Saaj')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="{{ asset('js/translations.js') }}"></script>
    <style>
        :root {
            --kkg-green: #2d5016;
            --kkg-green-light: #4a7c2e;
            --kkg-green-bright: #5fa632;
            --kkg-gold: #d4a017;
            --kkg-cream: #f8f9f4;
            --kkg-dark: #1a3009;
            --kkg-bg: #ffffff;
            --kkg-text: #333333;
            --kkg-card-bg: #ffffff;
        }

        /* Dark Mode */
        [data-theme="dark"] {
            --kkg-green: #4a7c2e;
            --kkg-green-light: #5fa632;
            --kkg-cream: #1a1a1a;
            --kkg-bg: #121212;
            --kkg-text: #e0e0e0;
            --kkg-card-bg: #1e1e1e;
        }
        [data-theme="dark"] body { color: var(--kkg-text); background: var(--kkg-bg); }
        [data-theme="dark"] .text-muted { color: #999 !important; }
        [data-theme="dark"] .card { background: var(--kkg-card-bg); border-color: #333; }
        [data-theme="dark"] .page-banner { filter: brightness(0.8); }
        [data-theme="dark"] .section-title { color: var(--kkg-green-bright) !important; }
        [data-theme="dark"] input, [data-theme="dark"] textarea, [data-theme="dark"] select {
            background: #2a2a2a; border-color: #444; color: #e0e0e0;
        }
        [data-theme="dark"] .btn-outline-success { color: var(--kkg-green-bright); border-color: var(--kkg-green-bright); }
        [data-theme="dark"] .table { color: #e0e0e0; }
        [data-theme="dark"] .table > :not(caption) > * > * { background-color: transparent; }

        /* Loading Skeletons */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s infinite;
            border-radius: 4px;
        }
        @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        .skeleton-card .skeleton-img { height: 200px; margin-bottom: 1rem; }
        .skeleton-card .skeleton-line { height: 1rem; margin-bottom: 0.5rem; }
        .skeleton-card .skeleton-line.short { width: 60%; }

        /* WhatsApp quick menu hover */
        .hover-bg-light:hover { background: #f0f7e8; }
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            overflow-x: hidden;
        }
        /* ===== Urdu mode: Noto Nastaliq with increased line-height ===== */
        body.lang-urdu {
            font-family: 'Noto Naskh Arabic', 'Poppins', sans-serif;
        }
        body.lang-urdu h1, body.lang-urdu h2, body.lang-urdu h3,
        body.lang-urdu h4, body.lang-urdu h5, body.lang-urdu h6,
        body.lang-urdu .nav-link, body.lang-urdu .btn,
        body.lang-urdu p, body.lang-urdu span, body.lang-urdu small,
        body.lang-urdu .kkg-chat-msg, body.lang-urdu .card-body {
            font-family: 'Noto Nastaliq Urdu', 'Noto Naskh Arabic', serif !important;
            line-height: 2.2 !important;
        }
        body.lang-urdu .hero-3d h1 { line-height: 1.8 !important; }
        body.lang-urdu .navbar-kkg { font-size: 0.82rem; }
        body.lang-urdu .display-4 { font-size: 1.7rem !important; }
        body.lang-urdu input, body.lang-urdu textarea {
            font-family: 'Noto Naskh Arabic', sans-serif;
            line-height: 1.8;
        }
        /* ===== Hindi mode: Noto Devanagari ===== */
        body.lang-hindi {
            font-family: 'Noto Sans Devanagari', 'Poppins', sans-serif;
        }
        /* ===== Bidi fix: isolate mixed-direction text ===== */
        [dir="rtl"] [data-i18n],
        [dir="rtl"] .mixed-text,
        [dir="rtl"] .hero-badge-full,
        [dir="rtl"] .hero-badge-short,
        [dir="rtl"] .ticker-item,
        [dir="rtl"] .stat-card-3d,
        [dir="rtl"] .addr-full,
        [dir="rtl"] .addr-short {
            unicode-bidi: plaintext;
        }
        /* Ensure Latin text inside RTL stays LTR */
        [dir="rtl"] .latin-text {
            direction: ltr;
            unicode-bidi: isolate;
            display: inline-block;
        }
        /* ===== GLOBAL MOBILE RULES ===== */
        @media (max-width: 768px) {
            /* Ensure no horizontal scroll */
            html, body { max-width: 100vw; }
            /* Ensure all interactive elements are tappable */
            .btn, .nav-link, .dropdown-item,
            .kkg-float-btn, .card-service, .scheme-card,
            .faq-item a, .gallery-item a {
                min-height: 44px;
            }
            /* Prevent wide tables from causing scroll */
            .table { max-width: 100%; overflow-x: auto; display: block; }
            /* Prevent Bootstrap gutter overflow on mobile */
            .row { --bs-gutter-x: 1.5rem; }
            /* Page banners: smaller padding on mobile */
            .page-banner { padding: 35px 0 !important; }
            .page-banner h1 { font-size: 1.5rem !important; }
            /* Section spacing tighter */
            .py-5 { padding-top: 2rem !important; padding-bottom: 2rem !important; }
            /* Cards: full width, comfortable padding */
            .section-subtitle { font-size: 0.9rem; margin-bottom: 1.5rem !important; }
            /* Forms: larger inputs */
            .form-control, .form-select { min-height: 44px; font-size: 16px; }
            /* Modal images fit screen */
            .modal-body img { max-width: 100%; }
        }
        /* ===== HEADER WRAPPER ===== */
        .header-wrapper {
            position: sticky;
            top: 0;
            z-index: 1035;
        }
        .header-wrapper.scrolled .navbar-kkg {
            background: rgba(26,48,9,0.97);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.3);
            padding: 0.35rem 0;
        }

        /* ===== NAVBAR ===== */
        .navbar-kkg {
            background: linear-gradient(135deg, var(--kkg-green) 0%, var(--kkg-green-light) 100%);
            box-shadow: 0 2px 20px rgba(0,0,0,0.15);
            transition: all 0.35s ease;
            padding: 0.65rem 0;
        }
        .navbar-kkg .navbar-brand {
            font-weight: 700;
            color: #fff;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-badge {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--kkg-gold), #e6b335);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(212,160,23,0.4);
            transition: transform 0.3s;
        }
        .navbar-brand:hover .brand-badge {
            transform: rotate(-8deg) scale(1.05);
        }
        .brand-badge i {
            font-size: 1.5rem;
            color: var(--kkg-dark);
        }
        .brand-text { line-height: 1.1; }
        .brand-text .brand-main {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .brand-text .brand-sub {
            font-size: 0.72rem;
            color: var(--kkg-gold);
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .navbar-kkg .nav-link {
            color: rgba(255,255,255,0.85);
            font-weight: 500;
            font-size: 0.88rem;
            padding: 0.5rem 0.7rem !important;
            border-radius: 8px;
            position: relative;
            transition: all 0.2s;
        }
        .navbar-kkg .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }
        .navbar-kkg .nav-link.active {
            color: var(--kkg-gold);
            background: rgba(212,160,23,0.12);
        }
        .navbar-kkg .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: var(--kkg-gold);
            border-radius: 2px;
        }
        .navbar-kkg .nav-register-btn {
            background: var(--kkg-gold) !important;
            color: var(--kkg-dark) !important;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            padding: 0.38rem 1.1rem !important;
            border-radius: 50px !important;
            box-shadow: 0 4px 15px rgba(212,160,23,0.4);
            transition: all 0.25s;
        }
        .navbar-kkg .nav-register-btn:hover {
            background: #e6b335 !important;
            color: var(--kkg-dark) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212,160,23,0.5);
        }
        /* ===== Force hamburger below 1200px (was 992px) ===== */
        @media (min-width: 992px) and (max-width: 1199px) {
            .navbar-kkg .navbar-brand { margin-right: auto; }
            .navbar-kkg .navbar-collapse { display: none !important; }
            .navbar-kkg .navbar-toggler { display: flex !important; }
        }

        /* ===== Clean hamburger border (no boxy outline) ===== */
        .navbar-kkg .navbar-toggler {
            border: 1px solid rgba(255,255,255,0.15);
            padding: 6px 10px;
            border-radius: 8px;
        }
        .navbar-kkg .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(212,160,23,0.25);
            outline: none;
        }
        .navbar-kkg .navbar-toggler-icon {
            filter: invert(1);
            width: 1.3em;
            height: 1.3em;
        }

        /* ===== MOBILE MENU (≤1199px) ===== */
        @media (max-width: 1199px) {
            .navbar-kkg .navbar-collapse {
                background: rgba(26,48,9,0.98);
                border-radius: 12px;
                margin-top: 0.6rem;
                padding: 1rem;
            }
            .navbar-kkg .nav-link {
                padding: 0.75rem 1rem !important;
                border-radius: 8px;
                min-height: 44px;
                display: flex;
                align-items: center;
            }
            .navbar-kkg .nav-link.active::after {
                display: none;
            }
            /* Address at top of mobile menu */
            .mobile-menu-address {
                display: flex !important;
                align-items: center;
                gap: 8px;
                padding: 0.6rem 0.8rem;
                border-radius: 50px;
                background: rgba(212,160,23,0.12);
                border: 1px solid rgba(212,160,23,0.25);
                margin-bottom: 0.75rem;
                text-decoration: none;
                color: var(--kkg-gold);
                font-size: 0.85rem;
                font-weight: 600;
            }
            .mobile-menu-address i { color: var(--kkg-gold); flex-shrink: 0; }
            /* Horizontal row for search/lang/dark below Register */
            .mobile-tools-row {
                display: flex !important;
                align-items: center;
                justify-content: space-around;
                gap: 10px;
                padding-top: 0.75rem;
                margin-top: 0.5rem;
                border-top: 1px solid rgba(255,255,255,0.1);
            }
            .mobile-tools-row .nav-search-wrap { display: flex !important; }
            .mobile-tools-row .nav-search-input {
                width: 100px !important;
                opacity: 1 !important;
                padding: 0.35rem 0.7rem !important;
            }
            .mobile-tools-row .lang-dropdown { display: flex !important; }
            /* Hide desktop address badge in mobile menu (we use the dedicated one above) */
            .nav-address-badge { display: none !important; }
            /* Register button */
            .nav-register-btn {
                display: block;
                text-align: center;
                margin-top: 0.5rem;
                min-height: 44px;
            }
        }
        /* Desktop: hide mobile-only elements */
        @media (min-width: 1200px) {
            .mobile-menu-address { display: none !important; }
            .mobile-tools-row { display: none !important; }
        }
        /* Remove stray dropdown caret (yellow dot) on mobile */
        @media (max-width: 1199px) {
            .navbar-kkg .dropdown-toggle::after { display: none !important; }
        }
        /* Ensure About/Contact visible on mobile */
        @media (max-width: 1399px) {
            .nav-about-contact-lg { display: list-item !important; }
        }
        @media (min-width: 1400px) {
            .nav-about-contact-more { display: none !important; }
        }
        .nav-address-badge {
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            background: rgba(212,160,23,0.1);
            border: 1px solid rgba(212,160,23,0.15);
            white-space: nowrap;
        }
        /* ===== LANGUAGE DROPDOWN (compact) ===== */
        .lang-dropdown .lang-dd-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(0,0,0,0.2);
            color: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 50px;
            padding: 0.3rem 0.7rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .lang-dropdown .lang-dd-btn:hover {
            background: rgba(0,0,0,0.35);
            color: #fff;
            border-color: rgba(255,255,255,0.3);
        }
        .lang-dropdown .lang-dd-btn i { font-size: 0.85rem; }
        .lang-dropdown .dropdown-menu {
            min-width: 120px;
            background: rgba(26,48,9,0.97);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 4px;
        }
        .lang-dropdown .dropdown-item {
            color: rgba(255,255,255,0.8);
            border-radius: 6px;
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
            cursor: pointer;
        }
        .lang-dropdown .dropdown-item:hover {
            background: rgba(212,160,23,0.15);
            color: var(--kkg-gold);
        }
        .lang-dropdown .dropdown-item.active-lang {
            background: rgba(212,160,23,0.2);
            color: var(--kkg-gold);
        }

        /* ===== EXPANDABLE SEARCH ===== */
        .nav-search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .nav-search-icon {
            width: 38px; height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.15);
            background: rgba(0,0,0,0.2);
            color: rgba(255,255,255,0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            flex-shrink: 0;
        }
        .nav-search-icon:hover {
            background: rgba(0,0,0,0.35);
            color: #fff;
        }
        .nav-search-input {
            width: 0;
            opacity: 0;
            border: none;
            border-radius: 50px;
            padding: 0;
            margin-right: 0;
            background: rgba(255,255,255,0.95);
            color: #333;
            font-size: 0.85rem;
            transition: width 0.35s ease, opacity 0.25s ease, padding 0.35s ease;
            outline: none;
        }
        .nav-search-wrap.active .nav-search-input {
            width: 140px;
            opacity: 1;
            padding: 0.4rem 0.9rem;
            margin-right: 6px;
        }
        .nav-search-wrap.active .nav-search-icon {
            border-color: var(--kkg-gold);
        }

        /* ===== GOLD HOVER UNDERLINE (slide-in) ===== */
        .navbar-kkg .nav-link:not(.nav-register-btn)::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--kkg-gold);
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        .navbar-kkg .nav-link:not(.nav-register-btn):hover::after,
        .navbar-kkg .nav-link.active:not(.nav-register-btn)::after {
            width: 24px;
        }

        /* ===== REGISTER glow on hover ===== */
        .navbar-kkg .nav-register-btn:hover {
            background: #e6b335 !important;
            color: var(--kkg-dark) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(212,160,23,0.6);
        }

        /* ===== RESPONSIVE: address pill — shortens progressively ===== */
        /* Full address: "Saaj B, Thanamandi, Rajouri" (1400px+) */
        /* Short: "Saaj B, Rajouri" (1200-1399px) */
        /* Icon only (below 1200px, handled by hamburger collapse) */
        @media (max-width: 1399px) and (min-width: 1200px) {
            .nav-address-badge .addr-full { display: none; }
            .nav-address-badge .addr-short { display: inline !important; }
        }
        @media (max-width: 1199px) {
            .nav-address-badge .addr-full,
            .nav-address-badge .addr-short { display: none !important; }
        }
        /* ===== Shrink brand text at 1200-1399px ===== */
        @media (max-width: 1399px) and (min-width: 1200px) {
            .brand-text .brand-main { font-size: 0.95rem; }
            .brand-badge { width: 40px; height: 40px; }
        }
        /* ===== Hide About & Contact below 1400px (in More dropdown) ===== */
        @media (max-width: 1399px) {
            .nav-about-contact-lg { display: none !important; }
            .nav-about-contact-more { display: list-item !important; }
        }
        @media (min-width: 1400px) {
            .nav-about-contact-more { display: none !important; }
        }

        /* ===== RTL SUPPORT ===== */
        [dir="rtl"] .navbar-kkg .navbar-nav { flex-direction: row-reverse; }
        [dir="rtl"] .navbar-kkg .ms-auto { margin-right: auto !important; margin-left: 0 !important; }
        [dir="rtl"] .nav-search-wrap.active .nav-search-input { margin-right: 0; margin-left: 6px; }
        /* ===== MARQUEE TICKER ===== */
        .marquee-section {
            background: var(--kkg-green);
            color: #fff;
            overflow: hidden;
            padding: 10px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .marquee-track {
            display: inline-flex;
            align-items: center;
            gap: 3rem;
            white-space: nowrap;
            animation: marqueeScroll 30s linear infinite;
        }
        .marquee-section:hover .marquee-track { animation-play-state: paused; }
        .marquee-item { font-size: 0.85rem; font-weight: 500; }
        .marquee-item i { color: var(--kkg-gold); margin-right: 6px; }
        @keyframes marqueeScroll {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        /* ===== SCHEME CARD TEXT CLAMP ===== */
        .scheme-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: 4.2em;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--kkg-green) 0%, var(--kkg-green-light) 60%, var(--kkg-green-bright) 100%);
            color: white;
            padding: 80px 0 100px;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80"><path d="M40 10 Q35 25 40 30 Q45 25 40 10 M30 30 Q25 45 30 50 Q35 45 30 30 M50 30 Q45 45 50 50 Q55 45 50 30 M40 35 Q35 50 40 55 Q45 50 40 35" fill="rgba(255,255,255,0.06)"/></svg>');
            opacity: 0.5;
        }
        .hero-section .container {
            position: relative;
            z-index: 1;
        }
        .section-title {
            color: var(--kkg-green);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .section-subtitle {
            color: #666;
            margin-bottom: 2.5rem;
        }
        .card-service {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        .card-service:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        .card-service .icon-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--kkg-green-light), var(--kkg-green-bright));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.5rem auto 1rem;
        }
        .card-service .icon-circle i {
            font-size: 2rem;
            color: white;
        }
        .btn-kkg {
            background: var(--kkg-green);
            color: white;
            border: none;
            font-weight: 500;
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-kkg:hover {
            background: var(--kkg-dark);
            color: var(--kkg-gold);
            transform: translateY(-2px);
        }
        .btn-kkg-gold {
            background: var(--kkg-gold);
            color: var(--kkg-dark);
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-kkg-gold:hover {
            background: #e6b335;
            color: var(--kkg-dark);
            transform: translateY(-2px);
        }
        .scheme-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .scheme-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .footer-kkg {
            background: var(--kkg-dark);
            color: rgba(255,255,255,0.8);
            padding: 50px 0 20px;
        }
        .footer-kkg h5 {
            color: var(--kkg-gold);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .footer-kkg a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-kkg a:hover {
            color: var(--kkg-gold);
        }
        .whatsapp-float {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999;
            background: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            transition: transform 0.3s;
        }
        .whatsapp-float:hover {
            color: white;
            transform: scale(1.1);
        }
        .page-banner {
            background: linear-gradient(135deg, var(--kkg-green) 0%, var(--kkg-green-light) 100%);
            color: white;
            padding: 50px 0;
            text-align: center;
        }
        .page-banner h1 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .feature-box {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: var(--kkg-cream);
            transition: transform 0.3s;
        }
        .feature-box:hover {
            transform: translateY(-5px);
        }
        .feature-box .feature-icon {
            font-size: 2.5rem;
            color: var(--kkg-green-light);
            margin-bottom: 1rem;
        }
        .stat-box {
            background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));
            color: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
        }
        .stat-box h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .alert-success-kkg {
            background: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 10px;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--kkg-green-light);
            box-shadow: 0 0 0 0.2rem rgba(74, 124, 46, 0.15);
        }
        .form-label {
            font-weight: 500;
            color: var(--kkg-green);
        }
    </style>
    @stack('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<!-- ===== HEADER WRAPPER (navbar only) ===== -->
<div class="header-wrapper" id="headerWrapper">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-kkg" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="brand-badge"><img src="{{ asset('images/kkg-logo.png') }}" alt="KKG Saaj Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;"></div>
            <div class="brand-text">
                <div class="brand-main">Kisan Khidmat Ghar</div>
                <div class="brand-sub">Saaj</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <!-- Mobile-only address pill at top of menu -->
            <a href="https://www.google.com/maps/search/?api=1&query=33.42,74.35" target="_blank" class="mobile-menu-address" data-i18n="address.menu" dir="auto">
                <i class="bi bi-geo-alt-fill"></i>
                Saaj B, Thanamandi, Rajouri
            </a>
            <!-- Desktop-only address badge (hidden on mobile) -->
            <div class="mx-lg-auto my-2 my-lg-0 d-flex align-items-center gap-2 nav-address-badge">
                <a href="https://www.google.com/maps/search/?api=1&query=33.42,74.35" target="_blank"
                   data-bs-toggle="tooltip" data-bs-placement="bottom"
                   title="Near Elite Public Higher Secondary School, Thanamandi, Rajouri, J&K – 185212"
                   style="text-decoration:none; display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-geo-alt-fill" style="color: var(--kkg-gold);"></i>
                    <span class="addr-full" data-i18n="address.full" dir="auto" style="color: var(--kkg-gold); font-weight: 600; font-size: 0.85rem;">Saaj B, Thanamandi, Rajouri</span>
                    <span class="addr-short" style="color: var(--kkg-gold); font-weight: 600; font-size: 0.85rem; display:none;">Saaj B, Rajouri</span>
                </a>
            </div>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door d-lg-none"></i> <span data-i18n="nav.home">Home</span></a></li>
                <li class="nav-item"><a class="nav-link mobile-nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}"><i class="bi bi-grid d-lg-none"></i> <span data-i18n="nav.services">Services</span></a></li>
                <li class="nav-item"><a class="nav-link mobile-nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}"><i class="bi bi-flower1 d-lg-none"></i> <span data-i18n="nav.inputs">Inputs</span></a></li>
                <li class="nav-item"><a class="nav-link mobile-nav-link {{ request()->routeIs('schemes') ? 'active' : '' }}" href="{{ route('schemes') }}"><i class="bi bi-bank d-lg-none"></i> <span data-i18n="nav.schemes">Schemes</span></a></li>
                <li class="nav-item"><a class="nav-link mobile-nav-link {{ request()->routeIs('news') ? 'active' : '' }}" href="{{ route('news') }}"><i class="bi bi-newspaper d-lg-none"></i> <span data-i18n="nav.news">News</span></a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs(['crop-calendar','faq','weather','gallery','csc']) ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-info-circle d-lg-none"></i> <span data-i18n="nav.more">More</span></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('crop-calendar') }}"><i class="bi bi-calendar3"></i> <span data-i18n="nav.cropCalendar">Crop Calendar</span></a></li>
                        <li><a class="dropdown-item" href="{{ route('weather') }}"><i class="bi bi-cloud-sun"></i> <span data-i18n="nav.weather">Weather</span></a></li>
                        <li><a class="dropdown-item" href="{{ route('csc') }}"><i class="bi bi-globe"></i> <span data-i18n="nav.csc">CSC Services</span></a></li>
                        <li><a class="dropdown-item" href="{{ route('gallery') }}"><i class="bi bi-images"></i> <span data-i18n="nav.gallery">Gallery</span></a></li>
                        <li><a class="dropdown-item" href="{{ route('faq') }}"><i class="bi bi-question-circle"></i> <span data-i18n="nav.faq">FAQ</span></a></li>
                        <!-- About + Contact shown in More dropdown at medium widths -->
                        <li class="nav-about-contact-more" style="display:none;"><hr class="dropdown-divider"></li>
                        <li class="nav-about-contact-more" style="display:none;"><a class="dropdown-item" href="{{ route('about') }}"><i class="bi bi-info-circle"></i> <span data-i18n="nav.about">About</span></a></li>
                        <li class="nav-about-contact-more" style="display:none;"><a class="dropdown-item" href="{{ route('contact') }}"><i class="bi bi-telephone"></i> <span data-i18n="nav.contact">Contact</span></a></li>
                    </ul>
                </li>
                <!-- About + Contact: visible on mobile (≤1199) and desktop (≥1400) -->
                <li class="nav-item nav-about-contact-lg"><a class="nav-link mobile-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><i class="bi bi-info-circle d-lg-none"></i> <span data-i18n="nav.about">About</span></a></li>
                <li class="nav-item nav-about-contact-lg"><a class="nav-link mobile-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><i class="bi bi-telephone d-lg-none"></i> <span data-i18n="nav.contact">Contact</span></a></li>
                <li class="nav-item ms-lg-1"><a class="nav-link nav-register-btn mobile-nav-link" href="{{ route('schemes') }}"><i class="bi bi-person-plus-fill"></i> <span data-i18n="nav.register">Register</span></a></li>
            </ul>
            <!-- Mobile tools row: search, language, dark mode -->
            <div class="mobile-tools-row">
                <div class="nav-search-wrap" id="navSearchWrapMobile">
                    <input type="text" class="nav-search-input" id="navSearchInputMobile" placeholder="Search…" autocomplete="off" style="width:100px;opacity:1;padding:0.35rem 0.7rem;" data-i18n-placeholder="nav.search">
                    <button type="button" class="nav-search-icon" id="navSearchToggleMobile"><i class="bi bi-search"></i></button>
                </div>
                <div class="lang-dropdown" style="position:relative;">
                    <button type="button" class="lang-dd-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe2"></i>
                        <span class="lang-label-mobile">EN</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item lang-opt-mobile active-lang" data-lang="en">🇬🇧 EN</a></li>
                        <li><a class="dropdown-item lang-opt-mobile" data-lang="ur">🇵🇰 اردو</a></li>
                        <li><a class="dropdown-item lang-opt-mobile" data-lang="hi">🇮🇳 हिन्दी</a></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-sm btn-outline-light" onclick="toggleDarkMode()" title="Dark mode" style="border-radius:50%;width:38px;height:38px;padding:0;display:flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;">
                    <i class="bi bi-moon-stars" id="darkModeIconMobile"></i>
                </button>
            </div>
            <!-- Desktop-only search, language, dark mode -->
            <ul class="navbar-nav align-items-lg-center gap-lg-1 d-none d-xl-flex" id="desktopTools">
                <li class="nav-item d-flex align-items-center">
                    <div class="nav-search-wrap" id="navSearchWrap">
                        <input type="text" class="nav-search-input" id="navSearchInput" placeholder="Search…" autocomplete="off" data-i18n-placeholder="nav.search">
                        <button type="button" class="nav-search-icon" id="navSearchToggle"><i class="bi bi-search"></i></button>
                    </div>
                </li>
                <li class="nav-item dropdown lang-dropdown">
                    <button type="button" class="lang-dd-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe2"></i>
                        <span id="langCurrentLabel">EN</span>
                        <i class="bi bi-chevron-down" style="font-size:0.6rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item active-lang" data-lang="en"><span class="me-2">🇬🇧</span> English</a></li>
                        <li><a class="dropdown-item" data-lang="ur"><span class="me-2">🇵🇰</span> اردو</a></li>
                        <li><a class="dropdown-item" data-lang="hi"><span class="me-2">🇮🇳</span> हिन्दी</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <button type="button" class="btn btn-sm btn-outline-light" id="darkModeToggle" onclick="toggleDarkMode()" title="Toggle dark mode" style="border-radius:50%;width:38px;height:38px;padding:0;flex-shrink:0;">
                        <i class="bi bi-moon-stars" id="darkModeIcon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
(function() {
    var header = document.getElementById('headerWrapper');
    if (!header) return;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 40) header.classList.add('scrolled');
        else header.classList.remove('scrolled');
    });
})();
</script>
</div><!-- /.header-wrapper -->

<!-- Search + Language toggle logic -->
<script>
(function() {
    try {
        // ===== Initialize Bootstrap tooltips =====
        var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipTriggerList.forEach(function(el) {
            try { new bootstrap.Tooltip(el); } catch(_) {}
        });

        // ===== Expandable Search =====
        var searchWrap = document.getElementById('navSearchWrap');
        var searchToggle = document.getElementById('navSearchToggle');
        var searchInput = document.getElementById('navSearchInput');

        if (searchToggle && searchWrap) {
            searchToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                searchWrap.classList.toggle('active');
                if (searchWrap.classList.contains('active') && searchInput) {
                    setTimeout(function() { try { searchInput.focus(); } catch(_) {} }, 200);
                }
            });
        }
        if (searchInput) {
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && searchInput.value.trim()) {
                    window.location.href = '{{ route("schemes") }}?q=' + encodeURIComponent(searchInput.value.trim());
                }
            });
        }
        document.addEventListener('click', function(e) {
            if (searchWrap && !searchWrap.contains(e.target)) {
                searchWrap.classList.remove('active');
            }
        });

        // ===== Language Dropdown =====
        var langLabel = document.getElementById('langCurrentLabel');
        var langItems = document.querySelectorAll('.lang-dropdown .dropdown-item[data-lang]');
        var langMap = { en: 'EN', ur: 'اردو', hi: 'हिन्दी' };

        langItems.forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                var lang = item.getAttribute('data-lang');
                langItems.forEach(function(i) { i.classList.remove('active-lang'); });
                item.classList.add('active-lang');
                if (langLabel) langLabel.textContent = langMap[lang] || 'EN';
                try { localStorage.setItem('kkg-lang', lang); } catch(_) {}
                if (window.kkgI18n) window.kkgI18n.apply(lang);
            });
        });

        var savedLang = null;
        try { savedLang = localStorage.getItem('kkg-lang'); } catch(_) {}
        if (savedLang && langMap[savedLang]) {
            if (langLabel) langLabel.textContent = langMap[savedLang];
            langItems.forEach(function(i) {
                i.classList.toggle('active-lang', i.getAttribute('data-lang') === savedLang);
            });
        }

        // ===== Mobile search =====
        var searchInputMobile = document.getElementById('navSearchInputMobile');
        if (searchInputMobile) {
            searchInputMobile.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && searchInputMobile.value.trim()) {
                    window.location.href = '{{ route("schemes") }}?q=' + encodeURIComponent(searchInputMobile.value.trim());
                }
            });
        }

        // ===== Mobile language dropdown =====
        var langItemsMobile = document.querySelectorAll('.lang-opt-mobile');
        var langLabelMobile = document.querySelector('.lang-label-mobile');
        langItemsMobile.forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                var lang = item.getAttribute('data-lang');
                langItemsMobile.forEach(function(i) { i.classList.remove('active-lang'); });
                item.classList.add('active-lang');
                var shortMap = { en: 'EN', ur: 'اردو', hi: 'हिन्दी' };
                if (langLabelMobile) langLabelMobile.textContent = shortMap[lang] || 'EN';
                // Also update desktop label
                if (langLabel) langLabel.textContent = langMap[lang] || 'EN';
                langItems.forEach(function(i) {
                    i.classList.toggle('active-lang', i.getAttribute('data-lang') === lang);
                });
                try { localStorage.setItem('kkg-lang', lang); } catch(_) {}
                if (window.kkgI18n) window.kkgI18n.apply(lang);
            });
        });
        // Restore saved lang on mobile label
        if (savedLang && langLabelMobile && langMap[savedLang]) {
            langLabelMobile.textContent = langMap[savedLang];
            langItemsMobile.forEach(function(i) {
                i.classList.toggle('active-lang', i.getAttribute('data-lang') === savedLang);
            });
        }

        // ===== Mobile menu auto-close on link tap =====
        var mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
        var navCollapse = document.getElementById('navMain');
        mobileNavLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                if (navCollapse && navCollapse.classList.contains('show') && window.bootstrap) {
                    try {
                        var bsCollapse = bootstrap.Collapse.getInstance(navCollapse) || new bootstrap.Collapse(navCollapse, {toggle:false});
                        bsCollapse.hide();
                    } catch(_) {}
                }
            });
        });
    } catch(err) {
        console.warn('Header JS error (non-fatal):', err.message);
    }
})();
</script>

<!-- ===== MAIN CONTENT ===== -->
@yield('content')

<!-- Footer -->
<footer class="footer-kkg">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5><img src="{{ asset('images/kkg-logo.png') }}" alt="KKG Saaj" style="width: 32px; height: 32px; border-radius: 8px;"> <span data-i18n="footer.brand">Kisan Khidmat Ghar Saaj</span></h5>
                <p class="small" data-i18n="footer.about">A one-stop agricultural service center empowering farmers with quality inputs, government schemes, technical advice, and market information — all under one roof.</p>
            </div>
            <div class="col-lg-2 col-6">
                <h5 data-i18n="footer.quickLinks">Quick Links</h5>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('home') }}" data-i18n="nav.home">Home</a></li>
                    <li class="mb-1"><a href="{{ route('services') }}" data-i18n="nav.services">Services</a></li>
                    <li class="mb-1"><a href="{{ route('csc') }}" data-i18n="nav.csc">CSC Services</a></li>
                    <li class="mb-1"><a href="{{ route('schemes') }}" data-i18n="nav.schemes">Schemes</a></li>
                    <li class="mb-1"><a href="{{ route('about') }}" data-i18n="footer.aboutUs">About Us</a></li>
                    <li class="mb-1"><a href="{{ route('contact') }}" data-i18n="nav.contact">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <h5 data-i18n="footer.ourServices">Our Services</h5>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('products') }}" data-i18n="footer.agriInputs">Agricultural Inputs</a></li>
                    <li class="mb-1"><a href="{{ route('schemes') }}" data-i18n="footer.govtSchemes">Government Schemes</a></li>
                    <li class="mb-1"><a href="{{ route('services') }}" data-i18n="footer.techAdvice">Technical Advice</a></li>
                    <li class="mb-1"><a href="{{ route('weather') }}" data-i18n="footer.weatherMarket">Weather & Market Info</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5 data-i18n="footer.contactUs">Contact Us</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="bi bi-geo-alt" style="color: var(--kkg-gold);"></i>
                        <a href="https://www.google.com/maps/search/?api=1&query=33.42,74.35" target="_blank" style="text-decoration:none; color: inherit;">
                            <span style="color: var(--kkg-gold); font-weight: 600;" data-i18n="footer.kkg" dir="auto">Kisan Khidmat Ghar</span><br>
                            <span style="color: var(--kkg-gold);" data-i18n="footer.addrLine2" dir="auto">Saaj B, Near Elite Public Higher Secondary School</span><br>
                            <span style="color: var(--kkg-gold);" data-i18n="footer.addrLine3" dir="auto">Thanamandi, Rajouri, Jammu & Kashmir – 185212</span>
                        </a>
                        <br>
                        <a href="https://www.google.com/maps/search/?api=1&query=33.42,74.35" target="_blank" style="color: var(--kkg-green-light); font-size: 0.8rem; text-decoration: none;" data-i18n="footer.getDirections">Get directions →</a>
                    </li>
                    <li class="mb-1"><i class="bi bi-telephone"></i> <a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone1'] ?? '+917006596673') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.7);" dir="auto">{{ $settings['contact_phone1'] ?? '+91 70065 96673' }}</a></li>
                    <li class="mb-1"><i class="bi bi-telephone"></i> <a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone2'] ?? '+917006596673') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.7);" dir="auto">{{ $settings['contact_phone2'] ?? '+91 70065 96673' }}</a></li>
                    <li class="mb-1"><i class="bi bi-telephone"></i> <a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone3'] ?? '+919149507884') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.7);" dir="auto">{{ $settings['contact_phone3'] ?? '+91 91495 07884' }}</a></li>
                    <li class="mb-2"><i class="bi bi-envelope"></i> <a href="mailto:{{ $settings['contact_email'] ?? 'mehtabbhatti682@gmail.com' }}" class="text-decoration-none" style="color: rgba(255,255,255,0.7);" dir="auto">{{ $settings['contact_email'] ?? 'mehtabbhatti682@gmail.com' }}</a></li>
                    <li class="mb-2"><i class="bi bi-clock"></i> <span data-i18n="footer.hours" dir="auto">{{ $settings['contact_hours'] ?? 'Mon-Sat: 9 AM - 5 PM' }}</span></li>
                </ul>
            </div>
        </div>
        <hr class="my-3" style="border-color: rgba(255,255,255,0.15);">
        <div class="text-center small">
            <p class="mb-1" style="color: var(--kkg-gold); font-style: italic;" dir="auto" data-i18n="footer.tagline_quote">"{{ $settings['footer_tagline'] ?? 'Aapka Vishwas, Hamari Pehchaan' }}"</p>
            <p class="mb-0" dir="auto"><span data-i18n="footer.copyright_line">&copy; {{ date('Y') }} Kisan Khidmat Ghar Saaj — Run by Mehtab Bhatti. All rights reserved.</span></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dark Mode -->
<script>
function toggleDarkMode() {
    try {
        var html = document.documentElement;
        var current = html.getAttribute('data-theme');
        var newTheme = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', newTheme);
        try { localStorage.setItem('kkg-theme', newTheme); } catch(_) {}
        var icon = document.getElementById('darkModeIcon');
        if (icon) icon.className = newTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
    } catch(err) {
        console.warn('Dark mode toggle error (non-fatal):', err.message);
    }
}
(function() {
    try {
        var saved = localStorage.getItem('kkg-theme');
        if (saved === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            var icon = document.getElementById('darkModeIcon');
            if (icon) icon.className = 'bi bi-sun';
        }
    } catch(err) {
        console.warn('Dark mode init error (non-fatal):', err.message);
    }
})();
</script>

<!-- PWA Service Worker -->
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js').catch(function(e) {});
    });
}
</script>

@stack('scripts')
{{-- Floating shortcuts (Call + WhatsApp + Chatbot) and chatbot widget --}}
@include('partials.floating-shortcuts')
@include('partials.chatbot')
</body>
</html>
