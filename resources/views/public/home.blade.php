@extends('layouts.app')

@section('title', 'Kisan Khidmat Ghar Saaj — One-Stop Farmer Service Center')

@push('styles')
<!-- Three.js + 3D UI Styles -->
<style>
/* ===== CINEMATIC HERO ===== */
.hero-video-wrap {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    overflow: hidden;
    z-index: 0;
}
.hero-bg-video {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 1.2s ease-in-out;
    will-change: transform, opacity;
}
.hero-bg-video.active {
    opacity: 1;
}
.hero-poster {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    z-index: 0;
    transition: opacity 0.5s ease-out;
}
.hero-poster.hide {
    opacity: 0;
    pointer-events: none;
}
.hero-video-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(135deg,
        rgba(10,30,5,0.92) 0%,
        rgba(15,38,10,0.78) 35%,
        rgba(20,48,14,0.55) 65%,
        rgba(26,48,9,0.45) 100%);
    z-index: 2;
}
.hero-3d {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: radial-gradient(ellipse at 50% 100%, #1a3009 0%, #2d5016 35%, #4a7c2e 100%);
}
.hero-3d::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 200px;
    background: linear-gradient(to bottom, transparent, var(--kkg-cream));
    z-index: 3;
    pointer-events: none;
}
.hero-3d-content {
    position: relative;
    z-index: 5;
    animation: heroFadeIn 1.2s ease-out;
}
@keyframes heroFadeIn {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
.hero-3d h1 {
    text-shadow: 0 4px 30px rgba(0,0,0,0.5), 0 0 80px rgba(212,160,23,0.3);
    line-height: 1.15;
}
.hero-3d .hero-subtitle {
    text-shadow: 0 2px 20px rgba(0,0,0,0.4);
}
.hero-badge-3d {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 50px;
    padding: 8px 20px;
    color: white;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
    animation: badgePulse 3s ease-in-out infinite;
}
@keyframes badgePulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(95,166,50,0.4); }
    50% { box-shadow: 0 0 0 12px rgba(95,166,50,0); }
}
.hero-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(2px);
    z-index: 1;
    pointer-events: none;
}
.scroll-indicator {
    position: absolute;
    bottom: 60px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 5;
    color: rgba(255,255,255,0.6);
    text-align: center;
    animation: scrollBounce 2s ease-in-out infinite;
}
.scroll-indicator i { font-size: 1.8rem; }
@keyframes scrollBounce {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(10px); }
}

/* ===== 3D GLASS STAT CARDS ===== */
.stat-3d-wrapper { perspective: 1000px; }
.stat-card-3d {
    transform-style: preserve-3d;
    transition: transform 0.4s cubic-bezier(0.23,1,0.32,1);
    background: linear-gradient(145deg, rgba(45,80,22,0.95), rgba(74,124,46,0.95));
    border: 1px solid rgba(255,255,255,0.1);
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}
.stat-card-3d:hover {
    transform: translateY(-8px) rotateX(10deg) scale(1.03);
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
}
.stat-card-3d h2 {
    transform: translateZ(30px);
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

/* ===== 3D TILT SERVICE CARDS ===== */
.tilt-card {
    transform-style: preserve-3d;
    transition: transform 0.15s ease-out, box-shadow 0.3s;
    will-change: transform;
}
.tilt-card .tilt-inner {
    transform-style: preserve-3d;
}
.tilt-card .tilt-icon {
    transform: translateZ(40px);
}
.tilt-card .tilt-title {
    transform: translateZ(25px);
}
.tilt-card .tilt-text {
    transform: translateZ(15px);
}
.tilt-card .tilt-glow {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    border-radius: 15px;
    background: radial-gradient(circle at var(--mx,50%) var(--my,50%), rgba(95,166,50,0.15), transparent 60%);
    opacity: 0;
    transition: opacity 0.3s;
    pointer-events: none;
}
.tilt-card:hover .tilt-glow { opacity: 1; }

/* ===== PARALLAX LAYERS ===== */
.parallax-section { position: relative; overflow: hidden; }
.parallax-bg-shape {
    position: absolute;
    border-radius: 50%;
    z-index: 0;
    pointer-events: none;
}

/* ===== FLOATING ANIMATION ===== */
@keyframes float3d {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-15px) rotate(3deg); }
}
.float-anim { animation: float3d 5s ease-in-out infinite; }
.float-anim-delay { animation: float3d 5s ease-in-out 1.5s infinite; }

/* ===== GLASS CARDS ===== */
.glass-card {
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.6);
    box-shadow: 0 8px 32px rgba(0,0,0,0.06);
    border-radius: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 40px rgba(0,0,0,0.1);
}

/* ===== SCROLL REVEAL ===== */
.reveal {
    opacity: 0;
    transform: translateY(50px);
    transition: opacity 0.8s ease, transform 0.8s ease;
}
.reveal.visible {
    opacity: 1;
    transform: translateY(0);
}
.reveal-delay-1 { transition-delay: 0.1s; }
.reveal-delay-2 { transition-delay: 0.2s; }
.reveal-delay-3 { transition-delay: 0.3s; }
.reveal-delay-4 { transition-delay: 0.4s; }

/* ===== 3D SCHEME CARDS ===== */
.scheme-3d-card {
    transform-style: preserve-3d;
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}
.scheme-3d-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--kkg-green-light), var(--kkg-green-bright), var(--kkg-gold));
    border-radius: 12px 12px 0 0;
}
.scheme-3d-card:hover {
    transform: perspective(800px) rotateY(-5deg) translateY(-5px);
    box-shadow: -15px 15px 40px rgba(0,0,0,0.1);
}

/* ===== HERO WEATHER BADGE ===== */
.hero-weather-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(10, 30, 5, 0.55);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    padding: 7px 16px;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    cursor: pointer;
    white-space: nowrap;
    line-height: 1.3;
}
.hero-weather-badge:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    border-color: rgba(255, 255, 255, 0.4);
    color: #fff;
    text-decoration: none;
}
.hero-weather-badge .wx-icon { font-size: 1.1rem; line-height: 1; }
.hero-weather-badge .wx-temp { font-weight: 600; }
.hero-weather-badge .wx-cond { opacity: 0.85; font-size: 0.75rem; }
.hero-weather-badge .wx-live-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #00ff88;
    animation: wxLivePulse 2s ease-in-out infinite;
    flex-shrink: 0;
}
.hero-weather-badge .wx-live-text {
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.7;
}
@keyframes wxLivePulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 5px #00ff88; }
    50% { opacity: 0.4; box-shadow: 0 0 0px #00ff88; }
}
/* Shimmer placeholder */
.hero-weather-badge .wx-shimmer {
    display: inline-block;
    width: 90px; height: 14px;
    border-radius: 8px;
    background: linear-gradient(90deg,
        rgba(255,255,255,0.08) 25%,
        rgba(255,255,255,0.2) 50%,
        rgba(255,255,255,0.08) 75%);
    background-size: 200% 100%;
    animation: wxShimmer 1.5s infinite;
}
@keyframes wxShimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
/* Mobile: shrink to icon + temp only */
@media (max-width: 768px) {
    .hero-weather-badge .wx-cond,
    .hero-weather-badge .wx-live-text { display: none !important; }
    .hero-weather-badge {
        padding: 6px 14px !important;
        font-size: 0.8rem !important;
        top: 12px !important;
        right: 14px !important;
    }
    .hero-weather-badge .wx-temp { font-size: 0.85rem; }
}
/* Top bar weather text */
.topbar-weather {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-left: 6px;
    font-size: 0.85rem;
}

/* ===== 3D CTA ===== */
.cta-3d {
    position: relative;
    overflow: hidden;
    background: radial-gradient(ellipse at 30% 50%, #2d5016, #1a3009);
}

/* ===== HERO MOBILE OPTIMIZATION (≤576px) ===== */
@media (max-width: 576px) {
    .hero-3d {
        min-height: 90vh;
        padding: 60px 0 80px;
    }
    .hero-3d h1.display-4 {
        font-size: 1.85rem !important;
        line-height: 1.2;
    }
    .hero-badge-3d {
        font-size: 0.72rem !important;
        padding: 6px 14px !important;
        margin-bottom: 1rem !important;
    }
    .hero-3d .hero-subtitle {
        font-size: 0.95rem !important;
        max-height: 5.5em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
    }
    /* Stack hero buttons full-width */
    .hero-3d .d-flex.gap-3 {
        flex-direction: column !important;
        gap: 10px !important;
    }
    .hero-3d .d-flex.gap-3 .btn {
        width: 100%;
        min-height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .scroll-indicator { display: none !important; }
    .hero-3d::after { height: 100px; }
    .hero-badge-short { display: inline; }
    .hero-badge-full { display: none; }
}
@media (min-width: 577px) {
    .hero-badge-short { display: none; }
    .hero-badge-full { display: inline; }
}
}
.cta-3d::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(95,166,50,0.2), transparent 70%);
    animation: ctaPulse 4s ease-in-out infinite;
}
@keyframes ctaPulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.3); opacity: 0.8; }
}
.cta-3d-btn {
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.3s, box-shadow 0.3s;
}
.cta-3d-btn:hover {
    transform: perspective(400px) rotateX(5deg) scale(1.05);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* ===== COMPACT TESTIMONIAL CAROUSEL ===== */
.t-carousel { position: relative; padding: 0 44px; }
.t-carousel-viewport { overflow: hidden; border-radius: 16px; }
.t-carousel-track {
    display: flex; gap: 16px;
    transition: transform 0.55s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    will-change: transform;
}
.t-card { flex: 0 0 33.333%; min-width: 0; }
@media (max-width: 768px) {
    .t-card { flex: 0 0 100%; }
    .t-carousel { padding: 0 12px; }
}
.t-card-inner {
    background: #fff;
    border-radius: 14px;
    padding: 1.1rem 1.3rem;
    box-shadow: 0 3px 18px rgba(0,0,0,0.07);
    border: 1px solid rgba(45,80,22,0.06);
    height: 100%;
    min-height: 210px;
    max-height: 210px;
    position: relative;
    display: flex; flex-direction: column;
    transition: box-shadow 0.3s, transform 0.3s;
}
.t-card-inner:hover {
    box-shadow: 0 6px 28px rgba(0,0,0,0.12);
    transform: translateY(-3px);
}
.t-quote-icon {
    position: absolute; top: 8px; right: 14px;
    font-size: 2.5rem; color: rgba(212,160,23,0.13);
    line-height: 1; pointer-events: none;
}
[dir="rtl"] .t-quote-icon { right: auto; left: 14px; }
.t-stars { font-size: 0.78rem; color: var(--kkg-gold); margin-bottom: 0.5rem; white-space: nowrap; }
.t-stars .bi-star-fill { margin-right: 1px; }
.t-stars .text-warning-opacity { color: rgba(212,160,23,0.25); }
.t-text {
    font-size: 0.85rem; color: #555; line-height: 1.5;
    margin-bottom: auto; cursor: pointer;
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;
    overflow: hidden; transition: -webkit-line-clamp 0s;
}
.t-text::after {
    content: '…more';
    color: var(--kkg-green); font-weight: 600; font-size: 0.8rem;
    display: inline; margin-left: 2px;
}
.t-text.t-text-expanded {
    -webkit-line-clamp: unset; max-height: 400px; overflow: visible;
}
.t-text.t-text-expanded::after { content: ' …less'; }
.t-person { display: flex; align-items: center; gap: 10px; margin-top: 0.7rem; }
.t-avatar {
    width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));
    color: #fff; font-weight: 700; font-size: 1rem;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--kkg-gold);
    box-shadow: 0 2px 8px rgba(45,80,22,0.2);
}
.t-person-info { min-width: 0; }
.t-name { font-size: 0.88rem; font-weight: 700; color: var(--kkg-green); margin: 0; }
.t-meta { font-size: 0.75rem; color: #888; margin: 0; }

.t-share-card { text-align: center; justify-content: center; align-items: center; background: linear-gradient(135deg, #f0f7e8, #e8f5e0); }
.t-share-card .btn { min-height: 36px; }

/* Arrows */
.t-arrow {
    position: absolute; top: 40%; transform: translateY(-50%);
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--kkg-green); color: #fff; border: none;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 1rem; z-index: 5;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    transition: background 0.2s, transform 0.2s;
}
.t-arrow:hover { background: var(--kkg-green-light); transform: translateY(-50%) scale(1.1); }
.t-arrow:active { transform: translateY(-50%) scale(0.95); }
.t-arrow-prev { left: 4px; }
.t-arrow-next { right: 4px; }
[dir="rtl"] .t-arrow-prev { left: auto; right: 4px; }
[dir="rtl"] .t-arrow-next { right: auto; left: 4px; }

/* Dots */
.t-dots { display: flex; justify-content: center; gap: 8px; margin-top: 1rem; }
.t-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: rgba(45,80,22,0.25); border: none; padding: 0;
    cursor: pointer; transition: all 0.3s;
}
.t-dot.active {
    background: var(--kkg-gold); width: 24px; border-radius: 4px;
}
</style>
@endpush

@section('content')

<!-- ===== CINEMATIC HERO SECTION ===== -->
<section class="hero-3d">
    <!-- Background video: 3 clips crossfading -->
    <div class="hero-video-wrap">
        <img class="hero-poster" id="heroPoster" src="{{ ($settings['hero_poster'] ?? '') ? asset('storage/' . $settings['hero_poster']) : asset('videos/hero-poster.jpg') }}" alt="Aerial view of green farm fields" loading="eager">
        <video class="hero-bg-video active" id="heroVideo0" autoplay muted playsinline preload="auto" playsinline>
            <source src="{{ ($settings['hero_video'] ?? '') ? asset('storage/' . $settings['hero_video']) : asset('videos/hero-clips/clip1.mp4') }}" type="video/mp4">
        </video>
        <video class="hero-bg-video" id="heroVideo1" muted playsinline preload="auto">
            <source src="{{ ($settings['hero_video2'] ?? '') ? asset('storage/' . $settings['hero_video2']) : asset('videos/hero-clips/clip2.mp4') }}" type="video/mp4">
        </video>
        <video class="hero-bg-video" id="heroVideo2" muted playsinline preload="auto">
            <source src="{{ ($settings['hero_video3'] ?? '') ? asset('storage/' . $settings['hero_video3']) : asset('videos/hero-clips/clip3.mp4') }}" type="video/mp4">
        </video>
    </div>
    <div class="hero-video-overlay"></div>

    <!-- Hero weather badge (top-right) -->
    <a href="{{ route('weather') }}" class="hero-weather-badge" id="heroWeatherBadge"
       style="position: absolute; top: 100px; right: 24px; z-index: 6;" title="View full forecast & advisory" data-bs-toggle="tooltip" data-bs-placement="left">
        <span class="wx-shimmer" id="wxShimmer"></span>
    </a>

    <div class="container hero-3d-content">
        <div class="row align-items-center">
            <div class="col-lg-8 text-center text-lg-start mx-auto mx-lg-0">
                <div class="hero-badge-3d">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #5fa632; box-shadow: 0 0 8px #5fa632;"></span>
                    <span class="hero-badge-full" data-i18n="hero.hadp_full">{{ $settings['hero_badge'] ?? 'Under HADP — Holistic Agriculture Development Programme' }}</span>
                    <span class="hero-badge-short" data-i18n="hero.hadp_short">HADP Programme</span>
                </div>
                <h1 class="display-4 fw-bold mb-3 text-white" dir="auto" data-i18n="hero.title">{{ $settings['hero_title'] ?? 'Kisan Khidmat Ghar, Saaj' }}</h1>
                <p class="lead hero-subtitle mb-4 mx-auto mx-lg-0" style="color: rgba(255,255,255,0.85); max-width: 600px;" dir="auto" data-i18n="hero.subtitle">{{ $settings['hero_subtitle'] ?? 'A one-stop agricultural service centre at the Panchayat level — providing farmers with quality seeds, fertilizers, government schemes, expert advice, and market access under one roof.' }}</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap">
                    <a href="{{ $settings['hero_btn1_link'] ?? route('schemes') }}" class="btn btn-kkg-gold btn-lg cta-3d-btn"><i class="bi bi-person-plus"></i> <span data-i18n="hero.btn1">{{ $settings['hero_btn1_text'] ?? 'Register Now' }}</span></a>
                    <a href="{{ $settings['hero_btn2_link'] ?? route('services') }}" class="btn btn-outline-light btn-lg rounded-pill cta-3d-btn" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.1);"><span data-i18n="hero.btn2">{{ $settings['hero_btn2_text'] ?? 'Our Services' }}</span></a>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-indicator" style="z-index: 5;">
        <div class="small mb-1" data-i18n="hero.scroll">Scroll to explore</div>
        <i class="bi bi-chevron-double-down"></i>
    </div>
</section>

<!-- ===== MARQUEE TICKER ===== -->
<div class="marquee-section">
    <div class="marquee-track" id="tickerTrack">
        <span class="marquee-item"><i class="bi bi-cloud-sun"></i> <span data-i18n="ticker.loading">Loading weather…</span></span>
    </div>
</div>
@push('scripts')
<script>
window.KKG_ANNOUNCEMENTS = @json($announcements);
window.KKG_WHATSAPP = '{{ $settings["contact_whatsapp"] ?? "917006596673" }}';
window.KKG_WMO = {
    0: ['☀️', { en: 'Clear sky', ur: 'صاف آسمان', hi: 'साफ आसमान' }],
    1: ['🌤️', { en: 'Mainly clear', ur: 'زیادہ تر صاف', hi: 'अधिकतर साफ' }],
    2: ['⛅', { en: 'Partly cloudy', ur: 'جزوی بدل', hi: 'आंशिक बादल' }],
    3: ['☁️', { en: 'Overcast', ur: 'مٹیال', hi: 'बादल' }],
    45: ['🌫️', { en: 'Foggy', ur: 'دھند', hi: 'कोहरा' }],
    48: ['🌫️', { en: 'Rime fog', ur: 'تری دھند', hi: 'ओलावृष्टि कोहरा' }],
    51: ['🌦️', { en: 'Light drizzle', ur: 'ہلکی بونداباشی', hi: 'हल्की बूंदाबांदी' }],
    53: ['🌦️', { en: 'Moderate drizzle', ur: 'درمیانی بونداباشی', hi: 'मध्यम बूंदाबांदी' }],
    55: ['🌧️', { en: 'Dense drizzle', ur: 'گھنی بونداباشی', hi: 'घनी बूंदाबांदी' }],
    61: ['🌧️', { en: 'Slight rain', ur: 'ہلکی بارش', hi: 'हल्की बारिश' }],
    63: ['🌧️', { en: 'Moderate rain', ur: 'درمیانی بارش', hi: 'मध्यम बारिश' }],
    65: ['🌧️', { en: 'Heavy rain', ur: 'تیز بارش', hi: 'भारी बारिश' }],
    66: ['🌧️', { en: 'Freezing rain', ur: 'منجمد بارش', hi: 'जमती बारिश' }],
    67: ['🌧️', { en: 'Freezing rain', ur: 'منجمد بارش', hi: 'जमती बारिश' }],
    71: ['🌨️', { en: 'Slight snow', ur: 'ہلکی برف', hi: 'हल्की बर्फ' }],
    73: ['🌨️', { en: 'Moderate snow', ur: 'درمیانی برف', hi: 'मध्यम बर्फ' }],
    75: ['❄️', { en: 'Heavy snow', ur: 'تیز برف', hi: 'भारी बर्फ' }],
    77: ['❄️', { en: 'Snow grains', ur: 'برف کے دانے', hi: 'बर्फ के दाने' }],
    80: ['🌧️', { en: 'Slight rain', ur: 'ہلکی بارش', hi: 'हल्की बारिश' }],
    81: ['🌧️', { en: 'Moderate rain', ur: 'درمیانی بارش', hi: 'मध्यम बारिश' }],
    82: ['⛈️', { en: 'Violent rain', ur: 'تیز بارش', hi: 'तेज़ बारिश' }],
    85: ['🌨️', { en: 'Snow showers', ur: 'برف کی پھوار', hi: 'बर्फबारी' }],
    86: ['❄️', { en: 'Heavy snow showers', ur: 'تیز برف', hi: 'भारी बर्फबारी' }],
    95: ['⛈️', { en: 'Thunderstorm', ur: 'گوجا', hi: 'आंधी' }],
    96: ['⛈️', { en: 'Thunderstorm + hail', ur: 'گوجا و اولہ', hi: 'ओले सहित आंधी' }],
    99: ['⛈️', { en: 'Severe thunderstorm', ur: 'شدید گوجا', hi: 'भारी आंधी' }],
};
window.KKG_LAT = 33.42;
window.KKG_LON = 74.35;

function buildTickerFn() {
    var track = document.getElementById('tickerTrack');
    if (!track) return;
    var lang = (function(){ try { return JSON.parse(localStorage.getItem('kkg_lang') || '"en"'); } catch(e){ return 'en'; } })();
    if (lang === null) lang = 'en';
    var items = [];

    // Weather + tomorrow from Open-Meteo
    fetch('https://api.open-meteo.com/v1/forecast?latitude=' + window.KKG_LAT + '&longitude=' + window.KKG_LON + '&current=temperature_2m,weather_code&daily=temperature_2m_max,temperature_2m_min,weather_code&timezone=auto&forecast_days=2')
        .then(function(r){ return r.json(); })
        .then(function(data){
            items = [];
            var curTemp = data.current ? Math.round(data.current.temperature_2m) : '--';
            var curCode = data.current ? data.current.weather_code : 0;
            var wInfo = window.KKG_WMO[curCode] || window.KKG_WMO[0];
            var curCond = wInfo[1][lang] || wInfo[1].en;
            var advisoryEn = curCode >= 51 && curCode < 80 ? '☔ Rain expected — avoid spraying today'
                          : (data.current && data.current.wind_speed_10m > 25 ? '💨 Windy — secure loose items'
                          : '✅ Good day for field work');
            var advisory = lang === 'ur' ? (curCode >= 51 && curCode < 80 ? '☔ بارش متوقع — آج اسپرے نہ کریں' : '✅ کھیت کے کام کے لیے اچھا دن')
                         : lang === 'hi' ? (curCode >= 51 && curCode < 80 ? '☔ बारिश संभावित — आज स्प्रे न करें' : '✅ खेत के काम के लिए अच्छा दिन')
                         : advisoryEn;

            // Today
            items.push('<span class="marquee-item"><i class="bi bi-geo-alt"></i> Saaj: <strong dir="auto">' + wInfo[0] + ' ' + curTemp + '°C, ' + curCond + '</strong></span>');
            // Tomorrow
            if (data.daily && data.daily.temperature_2m_max) {
                var tomTemp = Math.round(data.daily.temperature_2m_max[1] || data.daily.temperature_2m_max[0]);
                var tomCode = data.daily.weather_code ? data.daily.weather_code[1] : 0;
                var tomInfo = window.KKG_WMO[tomCode] || window.KKG_WMO[0];
                var tomCond = tomInfo[1][lang] || tomInfo[1].en;
                var tomLabel = lang === 'ur' ? 'کل' : lang === 'hi' ? 'कल' : 'Tomorrow';
                items.push('<span class="marquee-item"><i class="bi bi-calendar-day"></i> ' + tomLabel + ': <strong dir="auto">' + tomInfo[0] + ' ' + tomTemp + '°C, ' + tomCond + '</strong></span>');
            }
            // Advisory
            items.push('<span class="marquee-item"><i class="bi bi-info-circle"></i> ' + advisory + '</span>');

            // WhatsApp mandi rates link (no prices)
            var waRates = 'https://wa.me/' + window.KKG_WHATSAPP + '?text=' + encodeURIComponent('Aaj ka mandi rate kya hai? Crop: ');
            var ratesText = lang === 'ur' ? '📈 روزانہ مینڈی ریٹیں بدلتی ہیں — آج کی ریٹ کے لیے واٹس ایپ پر ٹیپ کریں'
                           : lang === 'hi' ? '📈 मंडी दरें रोज़ बदलती हैं — आज की दर के लिए व्हाट्सएप पर टैप करें'
                           : "📈 Mandi rates change daily — tap for today's rate on WhatsApp";
            items.push('<span class="marquee-item"><a href="' + waRates + '" target="_blank" style="color:inherit;text-decoration:none;">' + ratesText + '</a></span>');

            // Admin announcements
            if (window.KKG_ANNOUNCEMENTS) {
                window.KKG_ANNOUNCEMENTS.forEach(function(a){
                    var ic = a.icon || 'bi-megaphone';
                    items.push('<span class="marquee-item"><i class="bi ' + ic + '"></i> <span dir="auto">' + (a.text || '') + '</span></span>');
                });
            }

            track.innerHTML = items.join('\n');
        })
        .catch(function(){
            // Fallback: just rates + announcements
            items = [];
            var waRates = 'https://wa.me/' + window.KKG_WHATSAPP + '?text=' + encodeURIComponent('Aaj ka mandi rate kya hai? Crop: ');
            var ratesText = lang === 'ur' ? '📈 روزانہ مینڈی ریٹیں بدلتی ہیں — آج کی ریٹ کے لیے واٹس ایپ پر ٹیپ کریں'
                           : lang === 'hi' ? '📈 मंडी दरें रोज़ बदलती हैं — आज की दर के लिए व्हाट्सएप पर टैप करें'
                           : "📈 Mandi rates change daily — tap for today's rate on WhatsApp";
            items.push('<span class="marquee-item"><a href="' + waRates + '" target="_blank" style="color:inherit;text-decoration:none;">' + ratesText + '</a></span>');
            if (window.KKG_ANNOUNCEMENTS) {
                window.KKG_ANNOUNCEMENTS.forEach(function(a){
                    items.push('<span class="marquee-item"><i class="bi ' + (a.icon||'bi-megaphone') + '"></i> <span dir="auto">' + (a.text||'') + '</span></span>');
                });
            }
            track.innerHTML = items.join('\n');
        });
}

// Initial load
buildTickerFn();

// Rebuild ticker when language changes (no reload — avoids API rate-limit)
window.addEventListener('kkg-lang-change', function(e){
    var track = document.getElementById('tickerTrack');
    if (track) {
        track.innerHTML = '<span class="marquee-item"><i class="bi bi-arrow-clockwise"></i> <span data-i18n="ticker.loading">Updating…</span></span>';
    }
    // Re-run buildTicker in the new language (re-reads localStorage)
    if (typeof buildTickerFn === 'function') {
        buildTickerFn();
    }
});
</script>
@endpush
<section class="py-5 parallax-section" style="background: var(--kkg-cream);">
    <div class="parallax-bg-shape" style="width: 250px; height: 250px; top: -80px; right: 5%; background: radial-gradient(circle, rgba(74,124,46,0.08), transparent 70%);" data-speed="0.3"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row g-4">
            <div class="col-md-3 col-6 stat-3d-wrapper reveal">
                <div class="stat-card-3d rounded-4 p-4 text-center text-white">
                    <i class="bi bi-grid fs-1 mb-2" style="color: var(--kkg-gold); transform: translateZ(20px);"></i>
                    <h2 class="fw-bold"><span class="counter" data-target="{{ preg_replace('/\D/', '', $settings['stat1_number'] ?? '5') }}">0</span>{{ preg_replace('/[0-9]/', '', $settings['stat1_number'] ?? '5') }}</h2>
                    <p class="mb-0" style="transform: translateZ(15px);" data-i18n="stat.core_services">{{ $settings['stat1_label'] ?? 'Core Services' }}</p>
                </div>
            </div>
            <div class="col-md-3 col-6 stat-3d-wrapper reveal reveal-delay-1">
                <div class="stat-card-3d rounded-4 p-4 text-center text-white">
                    <i class="bi bi-bank fs-1 mb-2" style="color: var(--kkg-gold); transform: translateZ(20px);"></i>
                    <h2 class="fw-bold"><span class="counter" data-target="{{ preg_replace('/\D/', '', $settings['stat2_number'] ?? '6') }}">0</span>{{ preg_replace('/[0-9]/', '', $settings['stat2_number'] ?? '6+') }}</h2>
                    <p class="mb-0" style="transform: translateZ(15px);" data-i18n="stat.govt_schemes">{{ $settings['stat2_label'] ?? 'Govt. Schemes' }}</p>
                </div>
            </div>
            <div class="col-md-3 col-6 stat-3d-wrapper reveal reveal-delay-2">
                <div class="stat-card-3d rounded-4 p-4 text-center text-white">
                    <i class="bi bi-patch-check fs-1 mb-2" style="color: var(--kkg-gold); transform: translateZ(20px);"></i>
                    <h2 class="fw-bold"><span class="counter" data-target="{{ preg_replace('/\D/', '', $settings['stat3_number'] ?? '50') }}">0</span>{{ preg_replace('/[0-9]/', '', $settings['stat3_number'] ?? '50%') }}</h2>
                    <p class="mb-0" style="transform: translateZ(15px);" data-i18n="stat.subsidy">{{ $settings['stat3_label'] ?? 'Subsidy on Inputs' }}</p>
                </div>
            </div>
            <div class="col-md-3 col-6 stat-3d-wrapper reveal reveal-delay-3">
                <div class="stat-card-3d rounded-4 p-4 text-center text-white">
                    <i class="bi bi-house-door fs-1 mb-2" style="color: var(--kkg-gold); transform: translateZ(20px);"></i>
                    <h2 class="fw-bold" style="font-size: 2rem;" data-i18n="stat.one_stop">One-Stop</h2>
                    <p class="mb-0" style="transform: translateZ(15px);" data-i18n="stat.one_stop_label">{{ $settings['stat4_label'] ?? 'For All Farmer Needs' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== 3D TILT SERVICES SECTION ===== -->
<section class="py-5 parallax-section">
    <div class="parallax-bg-shape float-anim" style="width: 180px; height: 180px; top: 10%; left: 3%; background: radial-gradient(circle, rgba(212,160,23,0.1), transparent 70%);"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title" data-i18n="section.our_services">{{ $settings['services_title'] ?? 'Our Core Services' }}</h2>
            <p class="section-subtitle" data-i18n="section.our_services_sub">{{ $settings['services_subtitle'] ?? 'Everything a farmer needs, under one roof' }}</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($services as $service)
            <div class="col-lg-3 col-md-6 reveal reveal-delay-{{ min($loop->iteration, 4) }}">
                <div class="card card-service tilt-card h-100 text-center p-3 position-relative">
                    <div class="tilt-glow"></div>
                    <div class="tilt-inner">
                        <div class="icon-circle tilt-icon">
                            <i class="bi {{ $service->icon }}"></i>
                        </div>
                        <h5 class="fw-bold mb-2 tilt-title" style="color: var(--kkg-green);" data-i18n-match>{{ $service->title }}</h5>
                        <p class="text-muted small tilt-text" data-i18n-match>{{ $service->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4 reveal">
            <a href="{{ route('services') }}" class="btn btn-kkg" data-i18n="section.view_all_services">View All Services <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ===== GLASS VISION SECTION ===== -->
<section class="py-5 parallax-section" style="background: linear-gradient(135deg, #f0f4e8, #e8f0dd);">
    <div class="parallax-bg-shape" style="width: 300px; height: 300px; bottom: -100px; right: 10%; background: radial-gradient(circle, rgba(74,124,46,0.06), transparent 70%);" data-speed="0.2"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <h2 class="section-title" data-i18n="section.vision_mission">Our Vision & Mission</h2>
                <p class="text-muted" data-i18n="section.vision_desc">The Kisan Khidmat Ghar project aims to empower farmers by providing comprehensive agricultural services at the grassroots level.</p>
                <ul class="list-unstyled mt-4">
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <span class="badge rounded-pill bg-success-subtle text-success p-2 mt-1"><i class="bi bi-check-lg"></i></span>
                        <span data-i18n="obj.1">One-stop service centre for all agriculture-related services at the Panchayat level</span>
                    </li>
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <span class="badge rounded-pill bg-success-subtle text-success p-2 mt-1"><i class="bi bi-check-lg"></i></span>
                        <span data-i18n="obj.2">Easy access to government schemes and registration assistance</span>
                    </li>
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <span class="badge rounded-pill bg-success-subtle text-success p-2 mt-1"><i class="bi bi-check-lg"></i></span>
                        <span data-i18n="obj.3">Quality agricultural inputs — seeds, fertilizers, and pesticides locally</span>
                    </li>
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <span class="badge rounded-pill bg-success-subtle text-success p-2 mt-1"><i class="bi bi-check-lg"></i></span>
                        <span data-i18n="obj.4">Technical advice on crop management, disease prevention & weather forecasts</span>
                    </li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-kkg mt-2" data-i18n="section.learn_more">Learn More About Us</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 reveal reveal-delay-1">
                        <div class="glass-card p-4 text-center float-anim h-100">
                            <i class="bi bi-people feature-icon" style="font-size: 2.5rem; color: var(--kkg-green-light);"></i>
                            <h6 class="fw-bold mt-2" data-i18n="vision.farmer_first">Farmer First</h6>
                            <p class="small text-muted mb-0" data-i18n="vision.farmer_first_desc">Every service designed around farmer needs</p>
                        </div>
                    </div>
                    <div class="col-6 reveal reveal-delay-2">
                        <div class="glass-card p-4 text-center float-anim-delay h-100">
                            <i class="bi bi-shield-check feature-icon" style="font-size: 2.5rem; color: var(--kkg-green-light);"></i>
                            <h6 class="fw-bold mt-2" data-i18n="vision.trusted_quality">Trusted Quality</h6>
                            <p class="small text-muted mb-0" data-i18n="vision.trusted_quality_desc">Genuine products from authorized sources</p>
                        </div>
                    </div>
                    <div class="col-6 reveal reveal-delay-3">
                        <div class="glass-card p-4 text-center float-anim-delay h-100">
                            <i class="bi bi-globe-asia-west feature-icon" style="font-size: 2.5rem; color: var(--kkg-green-light);"></i>
                            <h6 class="fw-bold mt-2" data-i18n="vision.grassroots">Grassroots Reach</h6>
                            <p class="small text-muted mb-0" data-i18n="vision.grassroots_desc">Services available at your Panchayat level</p>
                        </div>
                    </div>
                    <div class="col-6 reveal reveal-delay-4">
                        <div class="glass-card p-4 text-center float-anim h-100">
                            <i class="bi bi-lightbulb feature-icon" style="font-size: 2.5rem; color: var(--kkg-green-light);"></i>
                            <h6 class="fw-bold mt-2" data-i18n="vision.expert">Expert Guidance</h6>
                            <p class="small text-muted mb-0" data-i18n="vision.expert_desc">Technical advice from agricultural experts</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== 3D SCHEMES SECTION ===== -->
@if($schemes->count() > 0)
<section class="py-5 parallax-section">
    <div class="parallax-bg-shape float-anim" style="width: 200px; height: 200px; top: 5%; right: -50px; background: radial-gradient(circle, rgba(95,166,50,0.08), transparent 70%);"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title" data-i18n="section.govt_schemes">{{ $settings['schemes_title'] ?? 'Government Schemes' }}</h2>
            <p class="section-subtitle" data-i18n="section.govt_schemes_sub">{{ $settings['schemes_subtitle'] ?? 'Register for government schemes and avail benefits' }}</p>
        </div>
        <div class="row g-4">
            @foreach($schemes as $scheme)
            <div class="col-lg-4 col-md-6 reveal reveal-delay-{{ min($loop->iteration, 3) }}">
                <div class="card scheme-3d-card h-100" style="border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-success-subtle text-success" data-i18n-match>Government Scheme</span>
                        </div>
                        <h5 class="fw-bold" style="color: var(--kkg-green);" data-i18n-match>{{ $scheme->title }}</h5>
                        <p class="text-muted small scheme-clamp" data-i18n-match>{{ $scheme->description }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="{{ route('schemes') }}" class="btn btn-sm btn-kkg" data-i18n-match>Learn More & Register</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4 reveal">
            <a href="{{ route('schemes') }}" class="btn btn-outline-success rounded-pill" data-i18n="section.view_all_schemes">View All Schemes</a>
        </div>
    </div>
</section>
@endif

<!-- ===== SCHEME ELIGIBILITY CHECKER ===== -->
<section class="py-5" style="background: #f0f7e8;">
    <div class="container">
        <div class="text-center mb-4 reveal">
            <h2 class="section-title"><i class="bi bi-clipboard-check"></i> <span data-i18n="section.eligibility">Scheme Eligibility Checker</span></h2>
            <p class="text-muted" data-i18n="section.eligibility_sub">Answer 4 quick questions to find which schemes you qualify for</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow" id="eligibilityCard">
                    <div class="card-body p-4">
                        <div id="eligibilityWizard">
                            <div id="eligStep1" class="elig-step">
                                <h5 class="mb-3" data-i18n="elig.q1">Q1: How much land do you own?</h5>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-success elig-opt" data-q="land" data-a="small"><span data-i18n="elig.q1a">Less than 2 hectares (5 acres)</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="land" data-a="medium"><span data-i18n="elig.q1b">2 to 5 hectares</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="land" data-a="large"><span data-i18n="elig.q1c">More than 5 hectares</span></button>
                                </div>
                            </div>
                            <div id="eligStep2" class="elig-step" style="display:none">
                                <h5 class="mb-3" data-i18n="elig.q2">Q2: What do you primarily grow?</h5>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-success elig-opt" data-q="crop" data-a="food"><span data-i18n="elig.q2a">Wheat, Maize, Paddy (Food grains)</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="crop" data-a="horticulture"><span data-i18n="elig.q2b">Apple, Walnut (Horticulture)</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="crop" data-a="mixed"><span data-i18n="elig.q2c">Mixed farming / Vegetables</span></button>
                                </div>
                            </div>
                            <div id="eligStep3" class="elig-step" style="display:none">
                                <h5 class="mb-3" data-i18n="elig.q3">Q3: Do you have a Kisan Credit Card?</h5>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-success elig-opt" data-q="kcc" data-a="yes"><span data-i18n="elig.q3a">Yes, I have one</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="kcc" data-a="no"><span data-i18n="elig.q3b">No, I don't have one</span></button>
                                </div>
                            </div>
                            <div id="eligStep4" class="elig-step" style="display:none">
                                <h5 class="mb-3" data-i18n="elig.q4">Q4: What's your annual income from farming?</h5>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-success elig-opt" data-q="income" data-a="low"><span data-i18n="elig.q4a">Less than ₹1 lakh</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="income" data-a="mid"><span data-i18n="elig.q4b">₹1–3 lakh</span></button>
                                    <button class="btn btn-outline-success elig-opt" data-q="income" data-a="high"><span data-i18n="elig.q4c">More than ₹3 lakh</span></button>
                                </div>
                            </div>
                            <div id="eligResult" class="elig-step" style="display:none">
                                <h4 style="color: var(--kkg-green);"><i class="bi bi-check-circle"></i> <span data-i18n="elig.recommended">Recommended Schemes</span></h4>
                                <div id="eligResultList" class="mt-3"></div>
                                <button class="btn btn-success mt-3" onclick="resetEligibility()"><i class="bi bi-arrow-repeat"></i> <span data-i18n="elig.check_again">Check Again</span></button>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;"><div id="eligProgress" class="progress-bar bg-success" style="width: 25%"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== NEWS SECTION ===== -->
@if ($news->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 reveal">
            <h2 class="section-title mb-0"><i class="bi bi-megaphone"></i> <span data-i18n="section.latest_news">Latest News</span></h2>
            <a href="{{ route('news') }}" class="btn btn-sm btn-outline-success" data-i18n="section.view_all_news">View All →</a>
        </div>
        <div class="row g-4">
            @foreach ($news as $item)
                <div class="col-md-4 reveal">
                    <div class="card h-100 shadow-sm border-0" style="transition: transform 0.3s;">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">{{ $item->published_at?->format('M d, Y') }}</span>
                            <h5 class="fw-bold mb-2" style="color: var(--kkg-green);">{{ $item->title }}</h5>
                            <p class="text-muted small">{{ $item->excerpt }}</p>
                            <a href="{{ route('news.show', $item->slug) }}" class="btn btn-sm btn-outline-success" data-i18n="btn.read_more">Read More →</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ===== TESTIMONIALS SECTION ===== -->
@if ($testimonials->count() > 0)
<section class="py-5" style="background: #f0f7e8;">
    <div class="container">
        <div class="text-center mb-4 reveal">
            <h2 class="section-title"><i class="bi bi-chat-heart"></i> <span data-i18n="section.testimonials">Farmer Testimonials</span></h2>
            <p class="text-muted" data-i18n="section.testimonials_sub">What farmers say about us</p>
        </div>

        {{-- Compact auto-sliding carousel --}}
        <div class="t-carousel reveal" id="testiCarousel">
            <div class="t-carousel-viewport" id="testiViewport">
                <div class="t-carousel-track" id="testiTrack">
                    @foreach($testimonials as $t)
                        <div class="t-card">
                            <div class="t-card-inner">
                                <span class="t-quote-icon"><i class="bi bi-quote"></i></span>
                                <div class="t-stars">
                                    @for($i = 0; $i < $t->rating; $i++)<i class="bi bi-star-fill"></i>@endfor
                                    @for($i = $t->rating; $i < 5; $i++)<i class="bi bi-star text-warning-opacity"></i>@endfor
                                </div>
                                <p class="t-text" onclick="this.classList.toggle('t-text-expanded')">{{ $t->testimonial }}</p>
                                <div class="t-person">
                                    <div class="t-avatar">{{ strtoupper(substr($t->farmer_name, 0, 1)) }}</div>
                                    <div class="t-person-info">
                                        <h6 class="t-name">{{ $t->farmer_name }}</h6>
                                        <p class="t-meta">{{ $t->village ?? '' }}@if($t->crop) · {{ $t->crop }}@endif</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{-- Share-your-experience card at end --}}
                    <div class="t-card">
                        <div class="t-card-inner t-share-card">
                            <i class="bi bi-whatsapp" style="font-size: 2.2rem; color: #25D366;"></i>
                            <h6 class="fw-bold mt-2 mb-1" style="color: var(--kkg-green);">Aap bhi apna experience bhejein</h6>
                            <p class="small text-muted mb-3">Share your experience — it helps other farmers.</p>
                            <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text={{ rawurlencode('My experience with Kisan Khidmat Ghar Saaj: ') }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                <i class="bi bi-whatsapp"></i> Share on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Arrows --}}
            <button class="t-arrow t-arrow-prev" id="testiPrev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
            <button class="t-arrow t-arrow-next" id="testiNext" aria-label="Next"><i class="bi bi-chevron-right"></i></button>

            {{-- Dots --}}
            <div class="t-dots" id="testiDots"></div>
        </div>

        {{-- Small button below section --}}
        <div class="text-center mt-3 reveal">
            <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text={{ rawurlencode('My experience with Kisan Khidmat Ghar Saaj: ') }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill">
                <i class="bi bi-whatsapp"></i> Aap bhi apna experience bhejein
            </a>
        </div>
    </div>
</section>
@endif

<!-- ===== 3D CTA SECTION ===== -->
<section class="cta-3d pb-0 pt-5" style="position: relative; overflow: hidden; background: radial-gradient(ellipse at 30% 50%, #2d5016, #1a3009);">
    <div class="container text-center text-white position-relative pb-5" style="z-index: 1;">
        <h2 class="fw-bold mb-3 reveal" data-i18n="section.contact_us">{{ $settings['cta_title'] ?? 'Ready to Get Started?' }}</h2>
        <p class="lead mb-4 reveal reveal-delay-1" style="color: rgba(255,255,255,0.85);" data-i18n="section.contact_us_text">Visit our centre or register online to access all services and government schemes.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap reveal reveal-delay-2">
            <a href="{{ $settings['cta_btn_link'] ?? route('schemes') }}" class="btn btn-kkg-gold btn-lg cta-3d-btn"><i class="bi bi-person-plus"></i> <span data-i18n="cta.register">{{ $settings['cta_btn_text'] ?? 'Register Now' }}</span></a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg rounded-pill cta-3d-btn" style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.1);"><i class="bi bi-telephone"></i> <span data-i18n="btn.get_in_touch">Contact Us</span></a>
        </div>
    </div>
</section>

@push('scripts')
<!-- ===== HERO CROSSFADE + PARALLAX ===== -->
<script>
(function() {
    var hero = document.querySelector('.hero-3d');
    if (!hero) return;

    var videos = [
        document.getElementById('heroVideo0'),
        document.getElementById('heroVideo1'),
        document.getElementById('heroVideo2')
    ].filter(function(v) { return v !== null; });

    var poster = document.getElementById('heroPoster');
    var currentIdx = 0;

    // ---- Poster hide when first video is ready ----
    if (videos.length > 0 && poster) {
        var firstVideo = videos[0];
        var hidePoster = function() {
            poster.classList.add('hide');
        };
        if (firstVideo.readyState >= 2) {
            setTimeout(hidePoster, 300);
        } else {
            firstVideo.addEventListener('loadeddata', function() {
                setTimeout(hidePoster, 300);
            });
        }
    }

    // ---- Detect mobile / save-data → use poster only ----
    var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection || {};
    var isMobile = window.matchMedia('(max-width: 768px)').matches;
    var slowConn = conn.effectiveType && (conn.effectiveType.indexOf('2g') !== -1 || conn.saveData);

    if (isMobile || slowConn) {
        // Hide all videos, keep poster as static image
        videos.forEach(function(v) { v.style.display = 'none'; });
        if (poster) {
            poster.classList.remove('hide');
            poster.style.opacity = '1';
        }
        return; // no crossfade logic
    }

    // ---- Crossfade between clips ----
    function switchClip() {
        var nextIdx = (currentIdx + 1) % videos.length;
        var currentVid = videos[currentIdx];
        var nextVid = videos[nextIdx];

        // Reset next video to start
        nextVid.currentTime = 0;
        nextVid.play().catch(function() {});

        // Crossfade
        nextVid.classList.add('active');
        setTimeout(function() {
            currentVid.classList.remove('active');
        }, 100);

        currentIdx = nextIdx;
    }

    // When the current video ends, switch to next
    videos.forEach(function(v) {
        v.addEventListener('ended', switchClip);
    });

    // Also loop from last back to first automatically
    // (handled by modular arithmetic in switchClip)

    // ---- Parallax on scroll ----
    var activeVideo = function() {
        return videos[currentIdx];
    };

    window.addEventListener('scroll', function() {
        var scrolled = window.pageYOffset;
        if (scrolled < hero.offsetHeight) {
            var offset = scrolled * 0.35;
            videos.forEach(function(v) {
                v.style.transform = 'translateY(' + offset + 'px) scale(1.06)';
            });
        }
    }, { passive: true });
})();
</script>

<!-- ===== 3D TILT CARD EFFECT ===== -->
<script>
(function() {
    document.querySelectorAll('.tilt-card').forEach(function(card) {
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -12;
            const rotateY = ((x - centerX) / centerX) * 12;

            card.style.transform = 'perspective(800px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) scale(1.05)';
            card.style.boxShadow = (rotateY < 0 ? '' : '-') + Math.abs(rotateY) * 0.8 + 'px ' + Math.abs(rotateX) * 0.8 + 'px 30px rgba(0,0,0,0.15)';

            // Glow position
            card.style.setProperty('--mx', (x / rect.width * 100) + '%');
            card.style.setProperty('--my', (y / rect.height * 100) + '%');
        });

        card.addEventListener('mouseleave', function() {
            card.style.transform = '';
            card.style.boxShadow = '';
        });
    });
})();
</script>

<!-- ===== SCROLL REVEAL + COUNTER ANIMATION ===== -->
<script>
(function() {
    // Reveal on scroll
    const revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach(function(el) {
        revealObserver.observe(el);
    });

    // Counter animation
    const counterObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-target'));
                const duration = 1500;
                const start = Date.now();

                function updateCounter() {
                    const elapsed = Date.now() - start;
                    const progress = Math.min(elapsed / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
                    el.textContent = Math.floor(eased * target);
                    if (progress < 1) requestAnimationFrame(updateCounter);
                    else el.textContent = target;
                }

                updateCounter();
                counterObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.counter').forEach(function(el) {
        counterObserver.observe(el);
    });

    // Parallax background shapes
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        document.querySelectorAll('.parallax-bg-shape[data-speed]').forEach(function(el) {
            const speed = parseFloat(el.getAttribute('data-speed'));
            el.style.transform = 'translateY(' + (scrolled * speed) + 'px)';
        });
    });
})();
</script>

<!-- Scheme Eligibility Checker -->
<script>
var eligAnswers = {};
var eligStep = 1;
var eligSteps = 4;

document.querySelectorAll('.elig-opt').forEach(function(btn) {
    btn.addEventListener('click', function() {
        eligAnswers[this.dataset.q] = this.dataset.a;
        // Highlight selected
        this.parentElement.querySelectorAll('.elig-opt').forEach(function(b) { b.classList.remove('btn-success'); b.classList.add('btn-outline-success'); });
        this.classList.remove('btn-outline-success');
        this.classList.add('btn-success');

        // Move to next step
        var currentStepEl = document.getElementById('eligStep' + eligStep);
        currentStepEl.style.display = 'none';
        eligStep++;

        if (eligStep <= eligSteps) {
            document.getElementById('eligStep' + eligStep).style.display = '';
            document.getElementById('eligProgress').style.width = (eligStep / (eligSteps + 1) * 100) + '%';
        } else {
            showEligibilityResults();
        }
    });
});

function showEligibilityResults() {
    var schemes = [];

    // PM-KISAN
    if (eligAnswers.land === 'small' || eligAnswers.land === 'medium') {
        schemes.push({ name: 'PM-KISAN', desc: '₹6,000/year income support — you qualify as a farmer family with land up to 2 hectares.' });
    }

    // KCC
    if (eligAnswers.kcc === 'no') {
        schemes.push({ name: 'Kisan Credit Card (KCC)', desc: 'Loans at just 4% interest — you should apply! We handle the entire process free of charge.' });
    }

    // PMFBY (crop insurance)
    schemes.push({ name: 'PMFBY (Crop Insurance)', desc: 'Protect your crops from natural calamities at very low premium (1.5-2%).' });

    // Soil Health Card
    schemes.push({ name: 'Soil Health Card', desc: 'Free soil testing + personalized nutrient recommendations. Available at our centre.' });

    // Machinery subsidy
    if (eligAnswers.income === 'mid' || eligAnswers.income === 'high') {
        schemes.push({ name: 'Farm Machinery Subsidy', desc: '50% subsidy on power tillers, brush cutters, and spray pumps under SMAM.' });
    }

    // Sub-Mission on Agricultural Mechanization
    if (eligAnswers.crop === 'food' || eligAnswers.crop === 'mixed') {
        schemes.push({ name: 'Sub-Mission on Agri Mechanization', desc: 'Subsidized farm machinery and equipment for food grain farmers.' });
    }

    var resultHTML = '';
    schemes.forEach(function(s) {
        resultHTML += '<div class="card mb-2 border-0 shadow-sm"><div class="card-body p-3"><h6 class="fw-bold mb-1" style="color: var(--kkg-green);">✅ ' + s.name + '</h6><p class="small text-muted mb-0">' + s.desc + '</p></div></div>';
    });
    resultHTML += '<div class="alert alert-success mt-3"><i class="bi bi-telephone"></i> Visit our centre or call <strong>{{ $settings['contact_phone1'] ?? '+91 70065 96673' }}</strong> to register for any of these schemes.</div>';

    document.getElementById('eligResultList').innerHTML = resultHTML;
    document.getElementById('eligResult').style.display = '';
    document.getElementById('eligProgress').style.width = '100%';
}

function resetEligibility() {
    eligAnswers = {};
    eligStep = 1;
    document.querySelectorAll('.elig-step').forEach(function(el) { el.style.display = 'none'; });
    document.getElementById('eligStep1').style.display = '';
    document.getElementById('eligProgress').style.width = '25%';
    document.querySelectorAll('.elig-opt').forEach(function(b) { b.classList.remove('btn-success'); b.classList.add('btn-outline-success'); });
}

/* ============================================================
   Hero Weather Badge — shared fetch with /weather page
   Same Open-Meteo API, Saaj coordinates, refresh every 10 min
   ============================================================ */
(function() {
    var lat = 33.42;
    var lon = 74.35;

    var codeMap = {
        0: '☀️', 1: '🌤️', 2: '⛅', 3: '☁️',
        45: '🌫️', 48: '🌫️',
        51: '🌦️', 53: '🌦️', 55: '🌧️',
        61: '🌧️', 63: '🌧️', 65: '⛈️',
        71: '🌨️', 73: '🌨️', 75: '❄️',
        80: '🌧️', 81: '🌧️', 82: '⛈️',
        95: '⛈️', 96: '⛈️', 99: '⛈️',
    };
    var codeDesc = {
        0: 'Clear sky', 1: 'Mainly clear', 2: 'Partly cloudy', 3: 'Overcast',
        45: 'Fog', 48: 'Fog',
        51: 'Light drizzle', 53: 'Drizzle', 55: 'Heavy drizzle',
        61: 'Light rain', 63: 'Rain', 65: 'Heavy rain',
        71: 'Light snow', 73: 'Snow', 75: 'Heavy snow',
        80: 'Rain showers', 81: 'Rain showers', 82: 'Violent showers',
        95: 'Thunderstorm', 96: 'Thunderstorm', 99: 'Thunderstorm',
    };

    // Use translation engine if available for condition text
    function getConditionText(code) {
        if (window.kkgI18n) {
            var translated = window.kkgI18n.t('wcond.' + code);
            if (translated && translated !== 'wcond.' + code) return translated;
        }
        return codeDesc[code] || 'Unknown';
    }

    function updateWeatherUI(icon, temp, code) {
        var desc = getConditionText(code);
        var liveLabel = window.kkgI18n ? window.kkgI18n.t('wx.live') : 'Live';
        var badge = document.getElementById('heroWeatherBadge');
        if (badge) {
            badge.innerHTML =
                '<span class="wx-icon">' + icon + '</span>' +
                '<span class="wx-temp">' + temp + '°C</span>' +
                '<span class="wx-cond">' + desc + '</span>' +
                '<span class="wx-live-dot"></span>' +
                '<span class="wx-live-text">' + liveLabel + '</span>';
        }
        var topbar = document.getElementById('topbarWeather');
        if (topbar) {
            topbar.textContent = '| ' + icon + ' ' + temp + '°C · Saaj';
        }
    }

    async function fetchWeather() {
        try {
            var url = 'https://api.open-meteo.com/v1/forecast?latitude=' + lat +
                '&longitude=' + lon +
                '&current=temperature_2m,weather_code';
            var res = await fetch(url);
            var data = await res.json();
            var code = data.current.weather_code;
            var icon = codeMap[code] || '🌡️';
            var temp = Math.round(data.current.temperature_2m);
            updateWeatherUI(icon, temp, code);
        } catch(e) {
            var badge = document.getElementById('heroWeatherBadge');
            if (badge) {
                badge.innerHTML = '<span class="wx-icon">⛅</span><span class="wx-temp">--°</span>';
            }
        }
    }

    // Fetch after page has rendered
    function initBadge() {
        // Initialize tooltip on weather badge
        var badge = document.getElementById('heroWeatherBadge');
        if (badge && window.bootstrap) {
            try {
                new bootstrap.Tooltip(badge);
            } catch(e) {}
        }
        // Ensure tooltip title persists after content update
        if (badge) {
            badge.setAttribute('data-bs-original-title', 'View full forecast & advisory');
        }
        fetchWeather();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBadge);
    } else {
        initBadge();
    }
    // Refresh every 10 minutes
    setInterval(fetchWeather, 600000);

    // Re-render badge when language changes
    window.addEventListener('kkg-lang-change', function() { fetchWeather(); });
})();
</script>

<!-- ===== COMPACT TESTIMONIAL CAROUSEL ===== -->
<script>
(function() {
    var carousel = document.getElementById('testiCarousel');
    if (!carousel) return;

    var track = document.getElementById('testiTrack');
    var viewport = document.getElementById('testiViewport');
    var cards = track.querySelectorAll('.t-card');
    var totalCards = cards.length;
    var dotsContainer = document.getElementById('testiDots');
    var prevBtn = document.getElementById('testiPrev');
    var nextBtn = document.getElementById('testiNext');
    var currentIndex = 0;
    var timer = null;
    var SLIDE_MS = 5000;
    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // How many cards visible based on viewport width
    function getVisibleCount() {
        return window.innerWidth <= 768 ? 1 : 3;
    }

    // Total slide positions (can't scroll past the last set)
    function getMaxIndex() {
        var visible = getVisibleCount();
        return Math.max(0, totalCards - visible);
    }

    function updateView() {
        var visible = getVisibleCount();
        var maxIndex = getMaxIndex();
        if (currentIndex > maxIndex) currentIndex = 0; // loop

        // Calculate the slide offset as a percentage of the track width
        var cardPercent = 100 / visible;
        // Account for gap (16px) — convert gap to percentage of card slot
        var trackWidth = track.scrollWidth;
        var gapPercent = (16 / trackWidth) * 100;
        var offset = currentIndex * (cardPercent + gapPercent * visible);
        track.style.transform = 'translateX(-' + offset + '%)';

        // Update dots
        dotsContainer.querySelectorAll('.t-dot').forEach(function(dot, i) {
            dot.classList.toggle('active', i === currentIndex);
        });
    }

    function buildDots() {
        dotsContainer.innerHTML = '';
        var maxIndex = getMaxIndex();
        for (var i = 0; i <= maxIndex; i++) {
            (function(idx) {
                var dot = document.createElement('button');
                dot.className = 't-dot' + (idx === 0 ? ' active' : '');
                dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
                dot.addEventListener('click', function() {
                    currentIndex = idx;
                    updateView();
                    restartTimer();
                });
                dotsContainer.appendChild(dot);
            })(i);
        }
    }

    function next() {
        var maxIndex = getMaxIndex();
        currentIndex = (currentIndex >= maxIndex) ? 0 : currentIndex + 1;
        updateView();
    }

    function prev() {
        var maxIndex = getMaxIndex();
        currentIndex = (currentIndex <= 0) ? maxIndex : currentIndex - 1;
        updateView();
    }

    function startTimer() {
        if (prefersReducedMotion || totalCards <= getVisibleCount()) return;
        stopTimer();
        timer = setInterval(next, SLIDE_MS);
    }

    function stopTimer() {
        if (timer) { clearInterval(timer); timer = null; }
    }

    function restartTimer() {
        stopTimer();
        startTimer();
    }

    // Arrow buttons
    nextBtn.addEventListener('click', function() { next(); restartTimer(); });
    prevBtn.addEventListener('click', function() { prev(); restartTimer(); });

    // Pause on hover (desktop)
    carousel.addEventListener('mouseenter', stopTimer);
    carousel.addEventListener('mouseleave', startTimer);

    // Pause on touch (mobile)
    carousel.addEventListener('touchstart', stopTimer, { passive: true });
    carousel.addEventListener('touchend', startTimer, { passive: true });

    // Touch / swipe support
    var touchStartX = null;
    carousel.addEventListener('touchstart', function(e) {
        touchStartX = e.touches[0].clientX;
    }, { passive: true });
    carousel.addEventListener('touchend', function(e) {
        if (touchStartX === null) return;
        var touchEndX = e.changedTouches[0].clientX;
        var diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 40) {
            if (diff > 0) next(); else prev();
            restartTimer();
        }
        touchStartX = null;
    }, { passive: true });

    // Rebuild on resize
    var resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            buildDots();
            updateView();
            restartTimer();
        }, 200);
    });

    // Init
    buildDots();
    updateView();
    startTimer();
})();
</script>
@endpush

@endsection
