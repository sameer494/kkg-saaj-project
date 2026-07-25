@extends('layouts.admin')
@section('title', 'Edit Testimonial — Admin')
@section('content')
<h3><i class="bi bi-chat-heart"></i> Edit Testimonial</h3>
<a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-bold">Farmer Name *</label><input type="text" name="farmer_name" class="form-control" value="{{ old('farmer_name', $testimonial->farmer_name) }}" required></div>
<div class="col-md-6"><label class="form-label fw-bold">Village</label><input type="text" name="village" class="form-control" value="{{ old('village', $testimonial->village) }}"></div>
<div class="col-md-6"><label class="form-label fw-bold">Crop</label><input type="text" name="crop" class="form-control" value="{{ old('crop', $testimonial->crop) }}"></div>
<div class="col-md-6"><label class="form-label fw-bold">Rating</label><select name="rating" class="form-control">@for($r=5;$r>=1;$r--)<option value="{{ $r }}" {{ old('rating', $testimonial->rating)==$r ? 'selected':'' }}>{{ str_repeat('⭐',$r) }}</option>@endfor</select></div>
<div class="col-12"><label class="form-label fw-bold">Testimonial *</label><textarea name="testimonial" class="form-control" rows="4" required>{{ old('testimonial', $testimonial->testimonial) }}</textarea></div>
<div class="col-md-6"><label class="form-label fw-bold">Photo</label><input type="file" name="photo" class="form-control" accept="image/*">@if($testimonial->photo)<br><img src="{{ asset('storage/'.$testimonial->photo) }}" style="height:60px" class="rounded">@endif</div>
<div class="col-md-6"><div class="form-check mt-4"><input type="checkbox" name="is_active" class="form-check-input" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}><label class="form-check-label">Show on website</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Update</button></div></div>
</form>
@endsection
