@extends('layouts.app')

@section('title', 'Contact Us — Kisan Khidmat Ghar Saaj')

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1><i class="bi bi-telephone"></i> <span data-i18n="page.contact.title">Contact Us</span></h1>
        <p class="mb-0" style="color: rgba(255,255,255,0.9);">We're here to help with all your agricultural needs</p>
    </div>
</section>

<!-- Flash Message -->
@if(session('success'))
<div class="container mt-4">
    <div class="alert alert-success-kkg d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-4"></i>
        <div>{{ session('success') }}</div>
    </div>
</div>
@endif

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <h2 class="section-title">Get in Touch</h2>
                <p class="text-muted mb-4">Visit our center or reach out to us through any of the channels below. We're here to serve you.</p>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="icon-circle flex-shrink-0" style="margin: 0; width: 50px; height: 50px;">
                        <i class="bi bi-geo-alt" style="font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--kkg-green);">Our Location</h6>
                        <p class="text-muted small mb-0">
                            <a href="https://www.google.com/maps/search/?api=1&query=33.42,74.35" target="_blank" style="text-decoration: none; color: inherit;">
                                <strong style="color: var(--kkg-green);">Kisan Khidmat Ghar</strong><br>
                                Saaj B, Near Elite Public Higher Secondary School<br>
                                Thanamandi, Rajouri, Jammu & Kashmir – 185212
                            </a>
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="icon-circle flex-shrink-0" style="margin: 0; width: 50px; height: 50px;">
                        <i class="bi bi-telephone" style="font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--kkg-green);">Phone</h6>
                        <p class="text-muted small mb-1"><a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone1'] ?? '+91 70065 96673') }}" class="text-decoration-none text-muted">{{ $settings['contact_phone1'] ?? '+91 70065 96673' }}</a></p>
                        <p class="text-muted small mb-1"><a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone2'] ?? '+91 70063 58079') }}" class="text-decoration-none text-muted">{{ $settings['contact_phone2'] ?? '+91 70063 58079' }}</a></p>
                        <p class="text-muted small mb-0"><a href="tel:{{ preg_replace('/\s+/', '', $settings['contact_phone3'] ?? '+91 91495 07884') }}" class="text-decoration-none text-muted">{{ $settings['contact_phone3'] ?? '+91 91495 07884' }}</a></p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="icon-circle flex-shrink-0" style="margin: 0; width: 50px; height: 50px; background: #25d366;">
                        <i class="bi bi-whatsapp" style="font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--kkg-green);">WhatsApp</h6>
                        <p class="text-muted small mb-0"><a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text=Hello%2C%20I%20would%20like%20to%20know%20more%20about%20Kisan%20Khidmat%20Ghar%20Saaj" target="_blank" class="text-decoration-none text-muted">{{ $settings['contact_phone2'] ?? '+91 70065 96673' }} — Chat with us on WhatsApp</a></p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="icon-circle flex-shrink-0" style="margin: 0; width: 50px; height: 50px;">
                        <i class="bi bi-envelope" style="font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--kkg-green);">Email</h6>
                        <p class="text-muted small mb-0"><a href="mailto:{{ $settings['contact_email'] ?? 'mehtabbhatti682@gmail.com' }}" class="text-decoration-none text-muted">{{ $settings['contact_email'] ?? 'mehtabbhatti682@gmail.com' }}</a></p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <div class="icon-circle flex-shrink-0" style="margin: 0; width: 50px; height: 50px;">
                        <i class="bi bi-clock" style="font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: var(--kkg-green);">Working Hours</h6>
                        <p class="text-muted small mb-0">{{ $settings['contact_hours'] ?? 'Mon–Sat: 9 AM – 5 PM' }}<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="fw-bold mb-4" style="color: var(--kkg-green);"><i class="bi bi-chat-dots"></i> Send Us a Message</h3>
                        <form action="{{ route('enquiry.submit') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="10-digit mobile number" pattern="[0-9]{10}" value="{{ old('phone') }}" required>
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" required placeholder="How can we help you?">{{ old('message') }}</textarea>
                                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-kkg btn-lg w-100"><i class="bi bi-send"></i> Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map Section -->
<section class="py-5" style="background: #f8faf6;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Find Us on Map</h2>
            <p class="text-muted">Saaj B, Near Elite Public Higher Secondary School, Thanamandi, Rajouri, Jammu & Kashmir – 185212</p>
        </div>
        <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.12); border: 3px solid var(--kkg-green);">
            <iframe
                src="https://www.google.com/maps?q=33.42,74.35&hl=en&z=14&output=embed"
                width="100%"
                height="450"
                style="border:0; display:block;"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
                title="KKG Saaj Location Map">
            </iframe>
        </div>
        <div class="text-center mt-3">
            <a href="https://www.google.com/maps/dir/?api=1&destination=33.42,74.35" target="_blank" rel="noopener"
               class="btn btn-kkg btn-lg">
                <i class="bi bi-navigation"></i> Get Directions
            </a>
        </div>
    </div>
</section>

@endsection
