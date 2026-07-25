@extends('layouts.admin')

@section('heading', 'Edit Scheme')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="table-card">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Edit: {{ \Illuminate\Support\Str::limit($scheme->title, 40) }}
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.schemes.update', $scheme) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $scheme->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $scheme->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Eligibility Criteria</label>
                        <textarea name="eligibility" class="form-control" rows="5">{{ old('eligibility', $scheme->eligibility) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Benefits</label>
                        <textarea name="benefits" class="form-control" rows="5">{{ old('benefits', $scheme->benefits) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" @checked(old('is_active', $scheme->is_active))>
                            <label class="form-check-label" for="isActive">Active (visible on website)</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> Update</button>
                        <a href="{{ route('admin.schemes.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
