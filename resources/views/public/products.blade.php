@extends('layouts.app')

@section('title', 'Agricultural Inputs — Kisan Khidmat Ghar Saaj')

@push('styles')
<style>
/* ===== INPUTS CATALOG ===== */
.catalog-hero {
    background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));
    color: #fff;
    padding: 60px 0 50px;
    text-align: center;
}
.catalog-hero h1 { font-weight: 700; text-shadow: 0 2px 20px rgba(0,0,0,0.2); }
.catalog-hero .rate-note {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(212,160,23,0.15);
    border: 1px solid rgba(212,160,23,0.3);
    color: var(--kkg-gold);
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 0.88rem;
    font-weight: 500;
    margin-top: 1rem;
}
.cat-filter-bar {
    background: #fff;
    padding: 1rem 0;
    border-bottom: 1px solid #e9ecef;
    position: sticky;
    top: 60px;
    z-index: 10;
}
.cat-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.4rem 1rem;
    border-radius: 50px;
    border: 1.5px solid #dee2e6;
    color: #495057;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
}
.cat-filter-btn:hover {
    border-color: var(--kkg-green-light);
    color: var(--kkg-green);
}
.cat-filter-btn.active {
    background: var(--kkg-green);
    border-color: var(--kkg-green);
    color: #fff;
}
[data-theme="dark"] .cat-filter-btn {
    border-color: #444;
    color: #ccc;
    background: transparent;
}
[data-theme="dark"] .cat-filter-btn.active {
    background: var(--kkg-green);
    color: #fff;
}
[data-theme="dark"] .cat-filter-bar { background: #1a1a1a; border-color: #333; }

.catalog-section { padding: 2.5rem 0; }
.catalog-section:nth-child(even) { background: rgba(74,124,46,0.03); }
[data-theme="dark"] .catalog-section:nth-child(even) { background: rgba(255,255,255,0.02); }
.catalog-section h2 {
    color: var(--kkg-green);
    font-weight: 700;
    margin-bottom: 0.25rem;
}
.catalog-section .cat-desc {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
}
.catalog-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.25s, box-shadow 0.25s;
    height: 100%;
    display: flex;
    flex-direction: column;
}
[data-theme="dark"] .catalog-card { background: #1e1e1e; border-color: #333; }
.catalog-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}
.catalog-photo {
    width: 100%;
    height: 160px;
    background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
[data-theme="dark"] .catalog-photo { background: linear-gradient(135deg, #1b3a1b, #1e3020); }
.catalog-photo i {
    font-size: 3rem;
    color: var(--kkg-green-light);
    opacity: 0.5;
}
.catalog-photo .edit-tag {
    position: absolute;
    top: 8px; left: 8px;
    background: rgba(212,160,23,0.9);
    color: var(--kkg-dark);
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.catalog-body {
    padding: 1rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}
.catalog-body h6 {
    font-weight: 700;
    color: var(--kkg-dark);
    margin-bottom: 0.3rem;
}
[data-theme="dark"] .catalog-body h6 { color: #eee; }
.catalog-body p {
    font-size: 0.82rem;
    color: #6c757d;
    margin-bottom: 0;
    flex-grow: 1;
}
[data-theme="dark"] .catalog-body p { color: #999; }
.catalog-card .wa-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: #25d366;
    color: #fff;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.5rem;
    text-decoration: none;
    transition: background 0.2s;
}
.catalog-card .wa-btn:hover {
    background: #1da851;
    color: #fff;
}
.ask-card {
    border: 2px dashed var(--kkg-green-light) !important;
    background: rgba(74,124,46,0.04) !important;
}
.ask-card .ask-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 1.5rem 1rem;
    height: 100%;
}
.ask-card .ask-body i {
    font-size: 2.5rem;
    color: var(--kkg-green-light);
    margin-bottom: 0.5rem;
}
.ask-card .ask-body h6 {
    color: var(--kkg-green);
    margin-bottom: 0.25rem;
}
.ask-card .ask-body a {
    background: var(--kkg-green);
    color: #fff;
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
}
.ask-card .ask-body a:hover { background: var(--kkg-green-light); }
</style>
@endpush

@section('content')

<!-- Hero -->
<section class="catalog-hero">
    <div class="container">
        <h1><i class="bi bi-basket"></i> <span data-i18n="page.products.title">Agricultural Inputs</span></h1>
        <p class="mb-0" data-i18n="page.services.sub">Quality seeds, fertilizers, pesticides, tools & feed — all under one roof</p>
        <div class="rate-note">
            <i class="bi bi-info-circle"></i>
            <span data-i18n="page.products.rate_notice">Latest rates available at the shop or on WhatsApp.</span>
        </div>
    </div>
</section>

<!-- Category Filter -->
<div class="cat-filter-bar">
    <div class="container">
        <div class="d-flex gap-2 overflow-auto pb-1">
            <a href="{{ route('products') }}" class="cat-filter-btn {{ $selectedCategory === 'all' ? 'active' : '' }}"><i class="bi bi-grid"></i> All</a>
            @foreach ($catalog as $key => $cat)
                <a href="{{ route('products', ['category' => $key]) }}" class="cat-filter-btn {{ $selectedCategory === $key ? 'active' : '' }}">
                    <i class="bi {{ $cat['icon'] }}"></i> {{ $cat['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Catalog Sections -->
@foreach ($catalog as $catKey => $cat)
<section class="catalog-section">
    <div class="container">
        <div class="d-flex align-items-center gap-3 mb-1">
            <span class="badge bg-success p-2 rounded-3"><i class="bi {{ $cat['icon'] }} fs-5"></i></span>
            <div>
                <h2 class="mb-0">{{ $cat['label'] }}</h2>
                <p class="cat-desc mb-0">{{ $cat['desc'] }}</p>
            </div>
        </div>

        <div class="row g-3 mt-1">
            @foreach ($cat['items'] as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="catalog-card">
                    <div class="catalog-photo">
                        <span class="edit-tag">Sample</span>
                        <i class="bi {{ $cat['icon'] }}"></i>
                    </div>
                    <div class="catalog-body">
                        <h6>{{ $item['name'] }}</h6>
                        <p>{{ $item['desc'] }}</p>
                    </div>
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Assalamualaikum, I want to know the price and availability of: ' . $item['name'] . ' (' . $cat['label'] . ')') }}"
                       target="_blank" class="wa-btn">
                        <i class="bi bi-whatsapp"></i> <span data-i18n="page.products.ask_whatsapp">Ask price on WhatsApp</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endforeach

<!-- "Item not listed? Ask us" card -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="catalog-card ask-card">
                    <div class="ask-body">
                        <i class="bi bi-search"></i>
                        <h6 data-i18n="page.products.not_listed_title">Item not listed?</h6>
                        <p class="text-muted small mb-3" data-i18n="page.products.not_listed_desc">If you need something that's not shown here, just ask us — we'll help you find it.</p>
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Assalamualaikum, I am looking for an agricultural input that is not listed on your website. Can you help?') }}" target="_blank">
                            <i class="bi bi-whatsapp"></i> Ask us on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
