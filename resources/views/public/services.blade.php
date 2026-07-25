@extends('layouts.app')

@section('title', 'Our Services — Kisan Khidmat Ghar Saaj')

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1><i class="bi bi-grid"></i> <span data-i18n="page.services.title">Our Services</span></h1>
        <p class="mb-0" style="color: rgba(255,255,255,0.9);" data-i18n="page.services.sub">Comprehensive agricultural services under one roof</p>
    </div>
</section>

<!-- Services Detail -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What We Offer</h2>
            <p class="section-subtitle">Four pillars of support for the farming community</p>
        </div>

        @foreach($services as $index => $service)
        <div class="row align-items-center g-4 mb-5 {{ $index % 2 === 1 ? 'flex-row-reverse' : '' }}">
            <div class="col-lg-4 text-center">
                <div class="icon-circle mx-auto" style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--kkg-green-light), var(--kkg-green-bright)); border-radius: 30px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi {{ $service->icon }}" style="font-size: 3.5rem; color: white;"></i>
                </div>
            </div>
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2" style="color: var(--kkg-green);">{{ $service->title }}</h3>
                <p class="text-muted lead fs-6">{{ $service->description }}</p>
                @if($service->details)
                <div class="mt-3">
                    {!! nl2br(e($service->details)) !!}
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: var(--kkg-cream);">
    <div class="container text-center">
        <h3 class="section-title">Need Help With Any Service?</h3>
        <p class="text-muted mb-4">Visit our center or contact us today</p>
        <a href="{{ route('contact') }}" class="btn btn-kkg btn-lg"><i class="bi bi-telephone"></i> Get in Touch</a>
    </div>
</section>

@endsection
