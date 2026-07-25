@extends('layouts.admin')
@section('title', 'Edit Calendar Entry — Admin')
@section('content')
<h3><i class="bi bi-calendar3"></i> Edit Calendar Entry</h3>
<a href="{{ route('admin.crop-calendar.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.crop-calendar.update', $cropCalendar) }}" method="POST">@csrf @method('PUT')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-md-4"><label class="form-label fw-bold">Month *</label><select name="month" class="form-control">@for($m=1;$m<=12;$m++)<option value="{{ $m }}" {{ old('month',$cropCalendar->month)==$m?'selected':'' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>@endfor</select></div>
<div class="col-md-4"><label class="form-label fw-bold">Crop Name *</label><input type="text" name="crop_name" class="form-control" value="{{ old('crop_name',$cropCalendar->crop_name) }}" required></div>
<div class="col-md-4"><label class="form-label fw-bold">Activity *</label><input type="text" name="activity" class="form-control" value="{{ old('activity',$cropCalendar->activity) }}" required></div>
<div class="col-12"><label class="form-label fw-bold">Advisory</label><textarea name="advisory" class="form-control" rows="3">{{ old('advisory',$cropCalendar->advisory) }}</textarea></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" {{ old('is_active',$cropCalendar->is_active)?'checked':'' }}><label class="form-check-label">Show on website</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Update</button></div></div>
</form>
@endsection
