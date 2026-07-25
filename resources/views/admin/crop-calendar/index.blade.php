@extends('layouts.admin')
@section('title', 'Crop Calendar — Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
<h3><i class="bi bi-calendar3"></i> Crop Calendar</h3>
<a href="{{ route('admin.crop-calendar.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add Entry</a>
</div>
@if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table table-hover">
<thead><tr><th>Month</th><th>Crop</th><th>Activity</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@forelse ($entries as $e)
<tr><td>{{ date('F', mktime(0,0,0,$e->month,1)) }}</td><td>{{ $e->crop_name }}</td><td>{{ $e->activity }}</td>
<td>{{ $e->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' }}</td>
<td>
<a href="{{ route('admin.crop-calendar.edit', $e) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('admin.crop-calendar.destroy', $e) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="5" class="text-center text-muted">No entries yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $entries->links() }}
@endsection
