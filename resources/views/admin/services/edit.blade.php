@extends('layouts.admin')

@section('heading', 'Edit Service')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Edit: {{ $service->title }}
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.services.update', $service) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $service->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Icon (Bootstrap Icon)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Short Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" required>{{ old('description', $service->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Details (optional)</label>
                        <textarea name="details" class="form-control" rows="6">{{ old('details', $service->details) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $service->sort_order) }}">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" @checked(old('is_active', $service->is_active))>
                                <label class="form-check-label" for="isActive">Active (visible on website)</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Update</button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
