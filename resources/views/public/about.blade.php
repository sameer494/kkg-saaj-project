@extends('layouts.app')

@section('title', 'About Us — Kisan Khidmat Ghar Saaj')

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1><i class="bi bi-info-circle"></i> <span data-i18n="page.about.title">About Us</span></h1>
        <p class="mb-0" style="color: rgba(255,255,255,0.9);">Dedicated to farmer welfare and agricultural development</p>
    </div>
</section>

<!-- About Intro -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="section-title">{{ $settings['about_title'] ?? 'Who We Are' }}</h2>
                <p class="text-muted">{{ $settings['about_p1'] ?? 'Kisan Khidmat Ghar (KKG) Saaj is a one-stop service center established under the Holistic Agriculture Development Programme (HADP) to provide farmers with a comprehensive range of services related to agriculture and allied sectors under one roof.' }}</p>
                <p class="text-muted">{{ $settings['about_p2'] ?? 'Run by Mehtab Bhatti, our center provides all kinds of seeds, pesticides, fertilizers, insecticides, and agricultural machinery & tools — available on 50% subsidy. We also offer online services including PM-KISAN registration, subsidy schemes, KCC loans, and more.' }}</p>
                <p class="text-muted">{{ $settings['about_p3'] ?? 'We bring together the services of the Agriculture Department and related departments — including Horticulture and Animal Husbandry — at one convenient location close to the farming community.' }}</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="feature-box d-flex align-items-center gap-3 text-start p-4">
                            <i class="bi bi-house-door feature-icon mb-0" style="font-size: 2.5rem;"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Under One Roof</h6>
                                <p class="small text-muted mb-0">All agriculture services available at a single location</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="feature-box d-flex align-items-center gap-3 text-start p-4">
                            <i class="bi bi-geo-alt feature-icon mb-0" style="font-size: 2.5rem;"></i>
                            <div>
                                <h6 class="fw-bold mb-1">At Your Doorstep</h6>
                                <p class="small text-muted mb-0">Services available at the Panchayat level — close to you</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="feature-box d-flex align-items-center gap-3 text-start p-4">
                            <i class="bi bi-people feature-icon mb-0" style="font-size: 2.5rem;"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Farmer-Centric</h6>
                                <p class="small text-muted mb-0">Designed to serve and empower the farming community</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-5" style="background: var(--kkg-cream);">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="icon-circle mb-3" style="margin: 0;">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h4 class="fw-bold" style="color: var(--kkg-green);">Our Vision</h4>
                        <p class="text-muted">To empower farmers by ensuring easy access to all agricultural services, government schemes, and modern farming knowledge — creating a prosperous and self-reliant farming community.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="icon-circle mb-3" style="margin: 0;">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h4 class="fw-bold" style="color: var(--kkg-green);">Our Mission</h4>
                        <p class="text-muted">To serve as a single-window service center at the Panchayat level, delivering quality agricultural inputs, facilitating scheme registrations, and providing expert technical guidance to every farmer.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Objectives -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Objectives</h2>
            <p class="section-subtitle">Working towards comprehensive farmer welfare</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-box h-100">
                    <i class="bi bi-shop feature-icon"></i>
                    <h6 class="fw-bold mt-2">One-Stop Centre</h6>
                    <p class="small text-muted">Provide all agriculture department and related services at one place at the Panchayat level.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box h-100">
                    <i class="bi bi-file-earmark-text feature-icon"></i>
                    <h6 class="fw-bold mt-2">Scheme Benefits</h6>
                    <p class="small text-muted">Provide information about government schemes and assist farmers in registering for them.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box h-100">
                    <i class="bi bi-seedling feature-icon"></i>
                    <h6 class="fw-bold mt-2">Agricultural Inputs</h6>
                    <p class="small text-muted">Provide good quality seeds, pesticides, and fertilizers locally at fair prices.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box h-100">
                    <i class="bi bi-cloud-sun feature-icon"></i>
                    <h6 class="fw-bold mt-2">Technical & Weather</h6>
                    <p class="small text-muted">Provide expert advice on crop maintenance, disease prevention, and weather forecasting.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5" style="background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-5">How Kisan Khidmat Ghar Works</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        <i class="bi bi-1-circle fs-1"></i>
                    </div>
                    <h6 class="fw-bold">Visit / Contact</h6>
                    <p class="small" style="color: rgba(255,255,255,0.85);">Visit our center or contact us via phone or WhatsApp</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        <i class="bi bi-2-circle fs-1"></i>
                    </div>
                    <h6 class="fw-bold">Register</h6>
                    <p class="small" style="color: rgba(255,255,255,0.85);">Fill out a simple registration form with your details</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        <i class="bi bi-3-circle fs-1"></i>
                    </div>
                    <h6 class="fw-bold">Get Assistance</h6>
                    <p class="small" style="color: rgba(255,255,255,0.85);">Our team guides you on schemes, inputs, and advice</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        <i class="bi bi-4-circle fs-1"></i>
                    </div>
                    <h6 class="fw-bold">Benefit</h6>
                    <p class="small" style="color: rgba(255,255,255,0.85);">Receive services, scheme benefits, and ongoing support</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
