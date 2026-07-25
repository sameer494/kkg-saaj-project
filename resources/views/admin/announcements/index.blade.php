@extends('layouts.admin')

@section('title', 'Announcements — KKG Saaj Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-megaphone"></i> Ticker Announcements</h2>
            <p class="text-muted small mb-0">These appear in the scrolling ticker bar on the homepage.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add New</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($announcements->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Icon</th>
                            <th>Text</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($announcements as $a)
                        <tr>
                            <td>{{ $a->sort_order }}</td>
                            <td><i class="bi {{ $a->icon }}"></i></td>
                            <td>{{ $a->text }}</td>
                            <td>
                                @if($a->is_active)
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-25 text-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.announcements.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.announcements.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this announcement?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <p>No announcements yet. Click "Add New" to create one.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
