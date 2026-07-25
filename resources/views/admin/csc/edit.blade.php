@extends('layouts.admin')

@section('heading', 'Edit CSC Service')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="table-card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Edit: {{ $csc->title }}
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.csc.update', $csc) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="e-Governance Services" @selected(old('category', $csc->category) === 'e-Governance Services')>e-Governance Services</option>
                                <option value="Financial Services" @selected(old('category', $csc->category) === 'Financial Services')>Financial Services</option>
                                <option value="Education Services" @selected(old('category', $csc->category) === 'Education Services')>Education Services</option>
                                <option value="Healthcare Services" @selected(old('category', $csc->category) === 'Healthcare Services')>Healthcare Services</option>
                                <option value="Other Services" @selected(old('category', $csc->category) === 'Other Services')>Other Services</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $csc->title) }}" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Icon (Bootstrap Icon)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', $csc->icon) }}">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" required>{{ old('description', $csc->description) }}</textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Service Items (comma-separated)</label>
                        <textarea name="items" class="form-control" rows="3">{{ old('items', $csc->items) }}</textarea>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $csc->sort_order) }}">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" @checked(old('is_active', $csc->is_active))>
                                <label class="form-check-label" for="isActive">Active (visible on website)</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Update</button>
                        <a href="{{ route('admin.csc.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
