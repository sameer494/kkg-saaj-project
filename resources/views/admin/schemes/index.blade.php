@extends('layouts.admin')

@section('heading', 'Manage Schemes')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="bi bi-bank"></i> Government Schemes</h5>
    <a href="{{ route('admin.schemes.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg"></i> Add Scheme</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schemes as $scheme)
                <tr>
                    <td>{{ $scheme->id }}</td>
                    <td class="fw-semibold">{{ \Illuminate\Support\Str::limit($scheme->title, 50) }}</td>
                    <td>
                        @if($scheme->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $scheme->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.schemes.edit', $scheme) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.schemes.destroy', $scheme) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this scheme?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No schemes found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
