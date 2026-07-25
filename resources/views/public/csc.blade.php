@extends('layouts.app')

@section('title', 'Common Service Centre (CSC) — Kisan Khidmat Ghar Saaj')

@push('styles')
<style>
.csc-hero {
    background: linear-gradient(135deg, #1a3009, #2d5016, #4a7c2e);
    color: white;
    padding: 60px 0 50px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.csc-hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(212,160,23,0.15), transparent 70%);
}
.csc-hero::after {
    content: '';
    position: absolute;
    bottom: -30%; left: -5%;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(95,166,50,0.15), transparent 70%);
}
.csc-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 50px;
    padding: 8px 20px;
    color: white;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 1rem;
}
.csc-section-header {
    color: var(--kkg-green);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 3px solid var(--kkg-green-bright);
}
.csc-section-header .header-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.4rem;
    flex-shrink: 0;
}
.csc-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    transition: transform 0.3s, box-shadow 0.3s;
    height: 100%;
    overflow: hidden;
    position: relative;
}
.csc-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--kkg-green-light), var(--kkg-green-bright));
}
.csc-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}
.csc-card .csc-icon {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(74,124,46,0.1), rgba(95,166,50,0.1));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--kkg-green);
    flex-shrink: 0;
}
.csc-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 0;
    border-bottom: 1px dashed #eee;
    font-size: 0.85rem;
    color: #555;
}
.csc-item:last-child { border-bottom: none; }
.csc-item i { color: var(--kkg-green-bright); font-size: 0.8rem; }
</style>
@endpush

@section('content')

<!-- CSC Hero -->
<section class="csc-hero">
    <div class="container position-relative" style="z-index: 1;">
        <div class="csc-badge">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #5fa632; box-shadow: 0 0 8px #5fa632;"></span>
            A Key Component of Digital India
        </div>
        <h1 class="fw-bold mb-2"><i class="bi bi-globe-asia-west"></i> <span data-i18n="page.csc.title">Common Service Centre (CSC)</span></h1>
        <p style="color: rgba(255,255,255,0.85); max-width: 700px; margin: 0 auto;">
            We are proud to offer Common Service Centre (CSC) services at our center. Get access to <strong>50+ digital services</strong> — from government certificates to banking, bill payments, ticket booking, and more — all under one roof.
        </p>
    </div>
</section>

<!-- CSC Categories -->
<section class="py-5">
    <div class="container">

        @foreach($categories as $categoryName => $services)
        <div class="mb-5">
            <div class="csc-section-header">
                @php
                    $catIcons = [
                        'e-Governance Services' => 'bi-building-gear',
                        'Financial Services' => 'bi-bank',
                        'Education Services' => 'bi-mortarboard',
                        'Healthcare Services' => 'bi-heart-pulse',
                        'Other Services' => 'bi-grid-3x3-gap',
                    ];
                    $catIcon = $catIcons[$categoryName] ?? 'bi-gear';
                @endphp
                <div class="header-icon"><i class="bi {{ $catIcon }}"></i></div>
                <h3 class="mb-0">{{ $categoryName }}</h3>
            </div>

            <div class="row g-4">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="card csc-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="csc-icon">
                                    <i class="bi {{ $service->icon }}"></i>
                                </div>
                                <h5 class="fw-bold mb-0" style="color: var(--kkg-green);">{{ $service->title }}</h5>
                            </div>
                            <p class="text-muted small mb-2">{{ $service->description }}</p>

                            @if($service->items)
                            <div class="mt-2">
                                @foreach(explode(',', $service->items) as $item)
                                <div class="csc-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>{{ trim($item) }}</span>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

    </div>
</section>

<!-- Info Banner -->
<section class="py-4" style="background: var(--kkg-cream);">
    <div class="container">
        <div class="row align-items-center g-3 text-center">
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-motherboard" style="font-size: 2rem; color: var(--kkg-green);"></i>
                    <p class="small fw-semibold mt-2 mb-0">Digital Seva Portal</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-people" style="font-size: 2rem; color: var(--kkg-green);"></i>
                    <p class="small fw-semibold mt-2 mb-0">Run by Certified VLE</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-shield-check" style="font-size: 2rem; color: var(--kkg-green);"></i>
                    <p class="small fw-semibold mt-2 mb-0">Secure & Reliable</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <i class="bi bi-house-door" style="font-size: 2rem; color: var(--kkg-green);"></i>
                    <p class="small fw-semibold mt-2 mb-0">Available Locally</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Need Any CSC Service?</h2>
        <p class="lead mb-4" style="color: rgba(255,255,255,0.85);">Visit our center or contact us — we provide all Common Service Centre facilities.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('contact') }}" class="btn btn-kkg-gold btn-lg"><i class="bi bi-telephone"></i> Contact Us</a>
            <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=Hello%2C%20I%20need%20a%20CSC%20service" target="_blank" class="btn btn-outline-light btn-lg rounded-pill" style="background: rgba(255,255,255,0.1);"><i class="bi bi-whatsapp"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

@endsection
