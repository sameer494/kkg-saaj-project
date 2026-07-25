@extends('layouts.admin')
@section('title', 'FAQs — Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
<h3><i class="bi bi-question-circle"></i> FAQs</h3>
<a href="{{ route('admin.faqs.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add FAQ</a>
</div>
@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table table-hover">
<thead><tr><th>Category</th><th>Question</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@forelse ($faqs as $f)
<tr><td><span class="badge bg-light text-success">{{ $f->category }}</span></td>
<td>{{ Str::limit($f->question, 60) }}</td>
<td>{{ $f->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' }}</td>
<td>
<a href="{{ route('admin.faqs.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('admin.faqs.destroy', $f) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="4" class="text-center text-muted">No FAQs yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $faqs->links() }}
@endsection
