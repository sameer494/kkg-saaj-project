@extends('layouts.admin')

@section('heading', 'Add CSC Service')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="table-card">
            <div class="card-header">
                <i class="bi bi-plus-circle"></i> Create CSC Service
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.csc.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="">Select category</option>
                                <option value="e-Governance Services">e-Governance Services</option>
                                <option value="Financial Services">Financial Services</option>
                                <option value="Education Services">Education Services</option>
                                <option value="Healthcare Services">Healthcare Services</option>
                                <option value="Other Services">Other Services</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Icon (Bootstrap Icon)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', 'bi-gear') }}" placeholder="e.g. bi-person-vcard">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="2" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Service Items (comma-separated)</label>
                        <textarea name="items" class="form-control" rows="3" placeholder="e.g. New PAN card, PAN correction, PAN-Aadhaar linking">{{ old('items') }}</textarea>
                        <small class="text-muted">List each sub-service separated by commas</small>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" checked>
                                <label class="form-check-label" for="isActive">Active (visible on website)</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Create</button>
                        <a href="{{ route('admin.csc.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
