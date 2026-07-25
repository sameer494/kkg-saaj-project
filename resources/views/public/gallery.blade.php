@extends('layouts.app')

@section('title', 'Photo Gallery — Kisan Khidmat Ghar Saaj')

@section('content')

<section class="page-banner" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
    <div class="container">
        <h1><i class="bi bi-images"></i> <span data-i18n="page.gallery.title">Photo Gallery</span></h1>
        <p class="mb-0 text-white-50">Glimpses of our activities and community</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if ($media->count() > 0)
            <div class="row g-3">
                @foreach ($media as $item)
                    @if (str_starts_with($item->mime_type, 'image/'))
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="gallery-item">
                                <a href="{{ asset('storage/' . $item->file_path) }}" data-bs-toggle="modal" data-bs-target="#galleryModal" data-img="{{ asset('storage/' . $item->file_path) }}" data-title="{{ $item->title }}">
                                    <img src="{{ asset('storage/' . $item->file_path) }}" class="img-fluid rounded shadow-sm" alt="{{ $item->title }}" style="height: 200px; width: 100%; object-fit: cover;" loading="lazy">
                                </a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="mt-4">{{ $media->links() }}</div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-images" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No photos uploaded yet. Check back soon!</p>
            </div>
        @endif
    </div>
</section>

<!-- Image Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="galleryModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="galleryModalImg" src="" class="img-fluid rounded" alt="">
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('#galleryModal[data-bs-toggle] a, a[data-bs-target="#galleryModal"]').forEach(a => {
    a.addEventListener('click', function() {
        document.getElementById('galleryModalImg').src = this.dataset.img;
        document.getElementById('galleryModalTitle').textContent = this.dataset.title || '';
    });
});
</script>

@endsection
