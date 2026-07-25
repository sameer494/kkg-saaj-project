@extends('layouts.admin')

@section('title', 'Edit Product — Admin')

@section('content')
<h3><i class="bi bi-flower1"></i> Edit Product</h3>
<a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Product Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Category *</label>
                    <select name="category" class="form-control" required>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $product->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-bold">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="mt-2 rounded" style="height: 60px;">
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input type="checkbox" name="in_stock" class="form-check-input" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
                        <label class="form-check-label">In Stock</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label">Show on website</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-success"><i class="bi bi-check-lg"></i> Update Product</button>
        </div>
    </div>
</form>
@endsection
