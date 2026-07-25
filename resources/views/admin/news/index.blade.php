@extends('layouts.admin')

@section('title', 'News — Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-megaphone"></i> News & Announcements</h3>
    <a href="{{ route('admin.news.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add News</a>
</div>
@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table table-hover">
<thead><tr><th>Title</th><th>Date</th><th>Featured</th><th>Published</th><th>Actions</th></tr></thead>
<tbody>
@forelse ($news as $n)
<tr>
<td>{{ $n->title }}</td><td>{{ $n->published_at?->format('M d, Y') ?? '—' }}</td>
<td>{{ $n->is_featured ? '<i class="bi bi-star-fill text-warning"></i>' : '—' }}</td>
<td>{{ $n->is_published ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' }}</td>
<td>
<a href="{{ route('admin.news.edit', $n) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('admin.news.destroy', $n) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="5" class="text-center text-muted">No news yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $news->links() }}
@endsection
