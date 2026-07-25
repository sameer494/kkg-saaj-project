@extends('layouts.admin')
@section('title', 'Add Testimonial — Admin')
@section('content')
<h3><i class="bi bi-chat-heart"></i> Add Testimonial</h3>
<a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-bold">Farmer Name *</label><input type="text" name="farmer_name" class="form-control" required></div>
<div class="col-md-6"><label class="form-label fw-bold">Village</label><input type="text" name="village" class="form-control"></div>
<div class="col-md-6"><label class="form-label fw-bold">Crop</label><input type="text" name="crop" class="form-control" placeholder="Wheat, Maize, Apple…"></div>
<div class="col-md-6"><label class="form-label fw-bold">Rating</label><select name="rating" class="form-control"><option value="5">⭐⭐⭐⭐⭐</option><option value="4">⭐⭐⭐⭐</option><option value="3">⭐⭐⭐</option></select></div>
<div class="col-12"><label class="form-label fw-bold">Testimonial *</label><textarea name="testimonial" class="form-control" rows="4" required></textarea></div>
<div class="col-md-6"><label class="form-label fw-bold">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
<div class="col-md-6"><div class="form-check mt-4"><input type="checkbox" name="is_active" class="form-check-input" checked><label class="form-check-label">Show on website</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Save</button></div></div>
</form>
@endsection
