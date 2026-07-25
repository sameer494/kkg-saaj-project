@extends('layouts.app')

@section('title', $article->title . ' — KKG Saaj')

@section('content')

<section class="page-banner" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
    <div class="container">
        <h1>{{ $article->title }}</h1>
        <p class="mb-0 text-white-50">{{ $article->published_at?->format('F d, Y') }}</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if ($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded mb-4 shadow-sm" alt="{{ $article->title }}" loading="lazy">
                @endif

                @if ($article->excerpt)
                    <p class="lead text-muted">{{ $article->excerpt }}</p>
                @endif

                <div class="article-content">
                    @foreach (explode("\n", $article->content) as $line)
                        @php
                            $line = trim($line);
                            if (str_starts_with($line, '**') && str_ends_with($line, '**')) {
                                echo '<h5 class="fw-bold mt-3" style="color: var(--kkg-green);">' . e(substr($line, 2, -2)) . '</h5>';
                            } elseif (str_starts_with($line, '- ')) {
                                echo '<p class="mb-1">• ' . e(substr($line, 2)) . '</p>';
                            } elseif ($line) {
                                echo '<p class="text-body">' . e($line) . '</p>';
                            }
                        @endphp
                    @endforeach
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('news') }}" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> All News</a>
                    <a href="https://wa.me/{{ $settings['contact_whatsapp'] ?? '917006596673' }}?text={{ urlencode('About: ' . $article->title) }}" target="_blank" class="btn btn-success">
                        <i class="bi bi-whatsapp"></i> Ask on WhatsApp
                    </a>
                </div>

                <!-- Related News -->
                @if ($related->count() > 0)
                    <h4 class="mt-5 mb-3" style="color: var(--kkg-green);">Related News</h4>
                    <div class="row g-3">
                        @foreach ($related as $item)
                            <div class="col-md-4">
                                <a href="{{ route('news.show', $item->slug) }}" class="text-decoration-none">
                                    <div class="card h-100 shadow-sm border-0">
                                        <div class="card-body">
                                            <span class="small text-muted">{{ $item->published_at?->format('M d') }}</span>
                                            <h6 class="fw-bold mt-1" style="color: var(--kkg-green);">{{ $item->title }}</h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
