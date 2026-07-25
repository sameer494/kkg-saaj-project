@extends('layouts.app')

@section('title', 'News & Announcements — Kisan Khidmat Ghar Saaj')

@section('content')

<section class="page-banner" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
    <div class="container">
        <h1><i class="bi bi-megaphone"></i> <span data-i18n="page.news.title">News & Announcements</span></h1>
        <p class="mb-0 text-white-50">Latest updates from KKG Saaj</p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <!-- Featured News -->
        @if ($featured->count() > 0)
            <h3 class="mb-3" style="color: var(--kkg-green);"><i class="bi bi-star"></i> Featured</h3>
            <div class="row g-4 mb-5">
                @foreach ($featured as $item)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $item->title }}" loading="lazy">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 180px; background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                                    <i class="bi bi-newspaper" style="font-size: 3rem; color: var(--kkg-green);"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <span class="badge bg-success mb-2">{{ $item->published_at?->format('M d, Y') }}</span>
                                <h5 class="fw-bold" style="color: var(--kkg-green);">{{ $item->title }}</h5>
                                <p class="text-muted small">{{ $item->excerpt }}</p>
                                <a href="{{ route('news.show', $item->slug) }}" class="btn btn-sm btn-outline-success">Read More →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- All News -->
        <h3 class="mb-3" style="color: var(--kkg-green);"><i class="bi bi-list-ul"></i> All Updates</h3>
        <div class="row g-4">
            @forelse ($news as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 news-card" style="transition: transform 0.3s;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-light text-success">{{ $item->published_at?->format('M d, Y') }}</span>
                                @if ($item->is_featured)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @endif
                            </div>
                            <h5 class="fw-bold mb-2" style="color: var(--kkg-green);">{{ $item->title }}</h5>
                            <p class="text-muted small">{{ $item->excerpt ?? Str::limit(strip_tags($item->content), 120) }}</p>
                            <a href="{{ route('news.show', $item->slug) }}" class="btn btn-sm btn-outline-success stretched-link">Read More →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-newspaper" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">No news yet. Check back soon!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $news->links() }}</div>
    </div>
</section>

@endsection
