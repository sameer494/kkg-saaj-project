@extends('layouts.admin')

@section('title', 'Photos & Media')
@section('heading', 'Photos & Media')

@section('content')

<!-- Upload Form -->
<div class="table-card mb-4">
    <div class="card-header">
        <i class="bi bi-cloud-upload"></i> Upload New File
    </div>
    <div class="p-4">
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Choose File</label>
                    <input type="file" name="file" class="form-control" required accept="image/*,video/*">
                    <small class="text-muted">Images or videos, max 10MB</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Title (optional)</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Farm Field Photo">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category" class="form-select">
                        <option value="general">General</option>
                        <option value="hero">Hero Background</option>
                        <option value="gallery">Gallery</option>
                        <option value="service">Services</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-admin-primary w-100">
                        <i class="bi bi-upload"></i> Upload
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Category Filter -->
<div class="mb-3 d-flex gap-2 flex-wrap">
    @foreach ($categories as $value => $label)
        <a href="?category={{ $value }}" class="btn btn-sm {{ $category === $value ? 'btn-admin-primary' : 'btn-outline-secondary' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<!-- Media Grid -->
<div class="row g-3">
    @forelse ($media as $item)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100" style="border-radius: 12px; overflow: hidden;">
                @if ($item->is_image)
                    <img src="{{ $item->url }}" class="card-img-top" style="height: 160px; object-fit: cover;" alt="{{ $item->title }}" loading="lazy">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 160px; background: #e9ecef;">
                        <i class="bi bi-file-earmark-play" style="font-size: 3rem; color: #6c757d;"></i>
                    </div>
                @endif
                <div class="card-body p-3">
                    <h6 class="card-title text-truncate mb-1" title="{{ $item->title }}">{{ $item->title }}</h6>
                    <p class="card-text small text-muted mb-2">
                        {{ $item->formatted_size }} · {{ ucfirst($item->category) }}
                    </p>

                    <!-- Set as hero background -->
                    @if ($item->is_image)
                        <form action="{{ route('admin.media.set-hero', $item) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="type" value="image">
                            <button type="submit" class="btn btn-sm btn-outline-success" title="Set as hero poster image">
                                <i class="bi bi-image"></i> Set Poster
                            </button>
                        </form>
                    @elseif (str_starts_with($item->mime_type, 'video/'))
                        <form action="{{ route('admin.media.set-hero', $item) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="type" value="video">
                            <button type="submit" class="btn btn-sm btn-outline-success" title="Set as hero video background">
                                <i class="bi bi-film"></i> Set Video BG
                            </button>
                        </form>
                    @endif

                    <!-- Copy path -->
                    <button class="btn btn-sm btn-outline-secondary copy-path" data-path="{{ $item->file_path }}" title="Copy file path">
                        <i class="bi bi-clipboard"></i>
                    </button>

                    <!-- Delete -->
                    <form action="{{ route('admin.media.destroy', $item) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this file? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-images" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-2">No files uploaded yet. Use the form above to upload.</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-4 d-flex justify-content-center">
    {{ $media->withQueryString()->links() }}
</div>

<!-- Copy path toast -->
<script>
document.querySelectorAll('.copy-path').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var path = this.getAttribute('data-path');
        navigator.clipboard.writeText(path).then(function() {
            var original = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-lg"></i>';
            setTimeout(function() { btn.innerHTML = original; }, 1500);
        });
    });
});
</script>

@endsection
