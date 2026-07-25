@extends('layouts.admin')
@section('title', 'Edit News — Admin')
@section('content')
<h3><i class="bi bi-megaphone"></i> Edit News</h3>
<a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-12"><label class="form-label fw-bold">Title *</label><input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}" required></div>
<div class="col-12"><label class="form-label fw-bold">Short Summary</label><textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $news->excerpt) }}</textarea></div>
<div class="col-12"><label class="form-label fw-bold">Content *</label><textarea name="content" class="form-control" rows="8" required>{{ old('content', $news->content) }}</textarea></div>
<div class="col-md-6"><label class="form-label fw-bold">Image</label><input type="file" name="image" class="form-control" accept="image/*">@if($news->image)<br><img src="{{ asset('storage/'.$news->image) }}" style="height:60px" class="rounded">@endif</div>
<div class="col-md-6"><label class="form-label fw-bold">Publish Date</label><input type="date" name="published_at" class="form-control" value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}"></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_published" class="form-check-input" {{ old('is_published', $news->is_published) ? 'checked' : '' }}><label class="form-check-label">Published</label></div></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_featured" class="form-check-input" {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}><label class="form-check-label">Featured</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Update</button></div></div>
</form>
@endsection
