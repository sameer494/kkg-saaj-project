@extends('layouts.admin')

@section('heading', 'Add New Scheme')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="table-card">
            <div class="card-header">
                <i class="bi bi-plus-circle"></i> Create Government Scheme
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.schemes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Eligibility Criteria</label>
                        <textarea name="eligibility" class="form-control" rows="5">{{ old('eligibility') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Benefits</label>
                        <textarea name="benefits" class="form-control" rows="5">{{ old('benefits') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" checked>
                            <label class="form-check-label" for="isActive">Active (visible on website)</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Create</button>
                        <a href="{{ route('admin.schemes.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
