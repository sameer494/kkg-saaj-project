@extends('layouts.admin')

@section('heading', 'Farmer Details')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person"></i> {{ $farmer->name }}</span>
                <a href="{{ route('admin.farmers.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
            </div>
            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-semibold text-muted" style="width: 160px;">Name</td>
                        <td>{{ $farmer->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Phone</td>
                        <td>
                            <a href="tel:{{ $farmer->phone }}" class="text-decoration-none">{{ $farmer->phone }}</a>
                            <a href="https://wa.me/91{{ $farmer->phone }}" target="_blank" class="btn btn-sm btn-success ms-2"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Village</td>
                        <td>{{ $farmer->village ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">District</td>
                        <td>{{ $farmer->district ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Crop Type</td>
                        <td>{{ $farmer->crop_type ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Interested In</td>
                        <td>{{ $farmer->interested_services ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Registered On</td>
                        <td>{{ $farmer->created_at->format('M d, Y \a\t h:i A') }}</td>
                    </tr>
                    @if($farmer->message)
                    <tr>
                        <td class="fw-semibold text-muted">Message</td>
                        <td>{{ $farmer->message }}</td>
                    </tr>
                    @endif
                </table>

                <hr>
                <h6 class="fw-bold mb-3">Update Status</h6>
                <form action="{{ route('admin.farmers.status', $farmer) }}" method="POST" class="d-flex gap-2 align-items-center">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select" style="max-width: 200px;">
                        <option value="pending" @selected($farmer->status === 'pending')>Pending</option>
                        <option value="contacted" @selected($farmer->status === 'contacted')>Contacted</option>
                        <option value="registered" @selected($farmer->status === 'registered')>Registered</option>
                    </select>
                    <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Update</button>
                </form>

                <hr>
                <div class="d-flex justify-content-between">
                    <a href="tel:{{ $farmer->phone }}" class="btn btn-outline-primary"><i class="bi bi-telephone"></i> Call</a>
                    <form action="{{ route('admin.farmers.destroy', $farmer) }}" method="POST" onsubmit="return confirm('Delete this registration permanently?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
