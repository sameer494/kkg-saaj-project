@extends('layouts.admin')
@section('title', 'Add Calendar Entry — Admin')
@section('content')
<h3><i class="bi bi-calendar3"></i> Add Calendar Entry</h3>
<a href="{{ route('admin.crop-calendar.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.crop-calendar.store') }}" method="POST">@csrf
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-md-4"><label class="form-label fw-bold">Month *</label><select name="month" class="form-control">@for($m=1;$m<=12;$m++)<option value="{{ $m }}">{{ date('F', mktime(0,0,0,$m,1)) }}</option>@endfor</select></div>
<div class="col-md-4"><label class="form-label fw-bold">Crop Name *</label><input type="text" name="crop_name" class="form-control" placeholder="Wheat, Maize…" required></div>
<div class="col-md-4"><label class="form-label fw-bold">Activity *</label><input type="text" name="activity" class="form-control" placeholder="Sowing, Harvesting…" required></div>
<div class="col-12"><label class="form-label fw-bold">Advisory</label><textarea name="advisory" class="form-control" rows="3"></textarea></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" checked><label class="form-check-label">Show on website</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Save</button></div></div>
</form>
@endsection
