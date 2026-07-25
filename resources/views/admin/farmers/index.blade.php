@extends('layouts.admin')

@section('heading', 'Farmer Registrations')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="bi bi-people"></i> Farmer Registrations</h5>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Village</th>
                    <th>Crop</th>
                    <th>Interested In</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($farmers as $farmer)
                <tr>
                    <td>{{ $farmer->id }}</td>
                    <td>
                        <a href="{{ route('admin.farmers.show', $farmer) }}" class="text-decoration-none fw-semibold">{{ $farmer->name }}</a>
                    </td>
                    <td>{{ $farmer->phone }}</td>
                    <td>{{ $farmer->village ?? '—' }}</td>
                    <td>{{ $farmer->crop_type ?? '—' }}</td>
                    <td class="small">{{ $farmer->interested_services ?? '—' }}</td>
                    <td><span class="badge badge-status-{{ $farmer->status }}">{{ ucfirst($farmer->status) }}</span></td>
                    <td class="small text-muted">{{ $farmer->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.farmers.show', $farmer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <form action="{{ route('admin.farmers.destroy', $farmer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this registration?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No farmer registrations yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($farmers->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $farmers->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
