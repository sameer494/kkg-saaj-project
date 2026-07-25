@extends('layouts.admin')
@section('title', 'Testimonials — Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
<h3><i class="bi bi-chat-heart"></i> Testimonials</h3>
<a href="{{ route('admin.testimonials.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add</a>
</div>
@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table table-hover">
<thead><tr><th>Farmer</th><th>Village</th><th>Crop</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@forelse ($testimonials as $t)
<tr><td>{{ $t->farmer_name }}</td><td>{{ $t->village ?? '—' }}</td><td>{{ $t->crop ?? '—' }}</td>
<td>@for($i=0;$i<$t->rating;$i++)⭐@endfor</td>
<td>{{ $t->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' }}</td>
<td>
<a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="6" class="text-center text-muted">No testimonials yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $testimonials->links() }}
@endsection
