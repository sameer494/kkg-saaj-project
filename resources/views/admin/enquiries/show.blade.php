@extends('layouts.admin')

@section('heading', 'Enquiry Details')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-envelope-open"></i> Enquiry from {{ $enquiry->name }}</span>
                <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
            </div>
            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-semibold text-muted" style="width: 120px;">Name</td>
                        <td>{{ $enquiry->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Phone</td>
                        <td>
                            <a href="tel:{{ $enquiry->phone }}" class="text-decoration-none">{{ $enquiry->phone }}</a>
                            <a href="https://wa.me/91{{ $enquiry->phone }}" target="_blank" class="btn btn-sm btn-success ms-2"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                        </td>
                    </tr>
                    @if($enquiry->email)
                    <tr>
                        <td class="fw-semibold text-muted">Email</td>
                        <td><a href="mailto:{{ $enquiry->email }}" class="text-decoration-none">{{ $enquiry->email }}</a></td>
                    </tr>
                    @endif
                    @if($enquiry->subject)
                    <tr>
                        <td class="fw-semibold text-muted">Subject</td>
                        <td>{{ $enquiry->subject }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="fw-semibold text-muted">Date</td>
                        <td>{{ $enquiry->created_at->format('M d, Y \a\t h:i A') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Status</td>
                        <td><span class="badge badge-status-{{ $enquiry->status }}">{{ ucfirst($enquiry->status) }}</span></td>
                    </tr>
                </table>

                <div class="bg-light rounded p-3 mb-3">
                    <h6 class="fw-bold text-muted mb-2"><i class="bi bi-chat-text"></i> Message</h6>
                    <p class="mb-0">{{ $enquiry->message }}</p>
                </div>

                <hr>
                <h6 class="fw-bold mb-3">Update Status</h6>
                <form action="{{ route('admin.enquiries.status', $enquiry) }}" method="POST" class="d-flex gap-2 align-items-center">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select" style="max-width: 200px;">
                        <option value="new" @selected($enquiry->status === 'new')>New</option>
                        <option value="read" @selected($enquiry->status === 'read')>Read</option>
                        <option value="resolved" @selected($enquiry->status === 'resolved')>Resolved</option>
                    </select>
                    <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Update</button>
                </form>

                <hr>
                <div class="d-flex justify-content-between">
                    <a href="tel:{{ $enquiry->phone }}" class="btn btn-outline-primary"><i class="bi bi-telephone"></i> Call</a>
                    <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Delete this enquiry permanently?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
