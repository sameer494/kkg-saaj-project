@extends('layouts.admin')

@section('heading', 'Enquiries')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="bi bi-chat-dots"></i> Enquiries</h5>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enquiry)
                <tr>
                    <td>{{ $enquiry->id }}</td>
                    <td>
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-decoration-none fw-semibold">{{ $enquiry->name }}</a>
                    </td>
                    <td>{{ $enquiry->phone }}</td>
                    <td>{{ $enquiry->subject ?? '—' }}</td>
                    <td><span class="badge badge-status-{{ $enquiry->status }}">{{ ucfirst($enquiry->status) }}</span></td>
                    <td class="small text-muted">{{ $enquiry->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this enquiry?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No enquiries yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($enquiries->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $enquiries->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
