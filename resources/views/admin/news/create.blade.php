@extends('layouts.admin')
@section('title', 'Add News — Admin')
@section('content')
<h3><i class="bi bi-megaphone"></i> Add News Article</h3>
<a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-12"><label class="form-label fw-bold">Title *</label><input type="text" name="title" class="form-control" required></div>
<div class="col-12"><label class="form-label fw-bold">Short Summary</label><textarea name="excerpt" class="form-control" rows="2"></textarea></div>
<div class="col-12"><label class="form-label fw-bold">Content *</label><textarea name="content" class="form-control" rows="8" required></textarea>
<small class="text-muted">Use **text** for headings, lines starting with - for bullet points.</small></div>
<div class="col-md-6"><label class="form-label fw-bold">Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
<div class="col-md-6"><label class="form-label fw-bold">Publish Date</label><input type="date" name="published_at" class="form-control" value="{{ date('Y-m-d') }}"></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_published" class="form-check-input" checked><label class="form-check-label">Published</label></div></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_featured" class="form-check-input"><label class="form-check-label">Featured (show on homepage)</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Save</button></div></div>
</form>
@endsection
