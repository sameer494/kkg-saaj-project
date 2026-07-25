@extends('layouts.admin')

@section('heading', 'Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: #198754;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h3>{{ $stats['farmers'] }}</h3>
                <p class="text-muted mb-0 small">Farmer Registrations</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: #0d6efd;">
                <i class="bi bi-chat-dots"></i>
            </div>
            <div>
                <h3>{{ $stats['enquiries'] }}</h3>
                <p class="text-muted mb-0 small">Enquiries</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: #6f42c1;">
                <i class="bi bi-grid"></i>
            </div>
            <div>
                <h3>{{ $stats['services'] }}</h3>
                <p class="text-muted mb-0 small">Services</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: #fd7e14;">
                <i class="bi bi-bank"></i>
            </div>
            <div>
                <h3>{{ $stats['schemes'] }}</h3>
                <p class="text-muted mb-0 small">Schemes</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people"></i> Recent Farmer Registrations</span>
                <a href="{{ route('admin.farmers.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Interested In</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentFarmers as $farmer)
                        <tr>
                            <td>
                                <a href="{{ route('admin.farmers.show', $farmer) }}" class="text-decoration-none fw-semibold">{{ $farmer->name }}</a>
                            </td>
                            <td>{{ $farmer->phone }}</td>
                            <td class="small">{{ $farmer->interested_services ?? '—' }}</td>
                            <td class="small text-muted">{{ $farmer->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No registrations yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-chat-dots"></i> Recent Enquiries</span>
                <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEnquiries as $enquiry)
                        <tr>
                            <td>
                                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-decoration-none fw-semibold">{{ $enquiry->name }}</a>
                            </td>
                            <td class="small">{{ $enquiry->subject ?? '—' }}</td>
                            <td><span class="badge badge-status-{{ $enquiry->status }}">{{ ucfirst($enquiry->status) }}</span></td>
                            <td class="small text-muted">{{ $enquiry->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No enquiries yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
