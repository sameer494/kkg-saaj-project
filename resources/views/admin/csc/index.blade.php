@extends('layouts.admin')

@section('heading', 'CSC Services')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="bi bi-globe-asia-west"></i> Common Service Centre (CSC) Services</h5>
    <a href="{{ route('admin.csc.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg"></i> Add CSC Service</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Service</th>
                    <th>Icon</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $service->category }}</span></td>
                    <td class="fw-semibold">{{ $service->title }}</td>
                    <td><i class="bi {{ $service->icon }}"></i> {{ $service->icon }}</td>
                    <td>{{ $service->sort_order }}</td>
                    <td>
                        @if($service->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.csc.edit', $service) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.csc.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this CSC service?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No CSC services found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $services->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
