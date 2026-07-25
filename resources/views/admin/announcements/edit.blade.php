@extends('layouts.admin')

@section('title', 'Edit Announcement — KKG Saaj Admin')

@section('content')
<div class="container-fluid py-4" style="max-width: 700px;">
    <h2 class="fw-bold mb-3"><i class="bi bi-megaphone"></i> Edit Announcement</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Announcement Text <span class="text-danger">*</span></label>
                    <input type="text" name="text" class="form-control form-control-lg" value="{{ $announcement->text }}" maxlength="255" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon (Bootstrap Icons)</label>
                    <input type="text" name="icon" class="form-control" value="{{ $announcement->icon }}">
                    <small class="text-muted">Any Bootstrap icon class, e.g. bi-seedling, bi-bank, bi-calendar-event</small>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ $announcement->sort_order }}" min="0">
                    </div>
                    <div class="col-md-6 mb-3 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $announcement->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold">Show in ticker (Active)</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-lg"></i> Update</button>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
