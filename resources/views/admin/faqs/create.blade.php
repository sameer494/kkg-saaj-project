@extends('layouts.admin')
@section('title', 'Add FAQ — Admin')
@section('content')
<h3><i class="bi bi-question-circle"></i> Add FAQ</h3>
<a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<form action="{{ route('admin.faqs.store') }}" method="POST">@csrf
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-bold">Category *</label><select name="category" class="form-control">@foreach($categories as $key=>$label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label fw-bold">Question *</label><input type="text" name="question" class="form-control" required></div>
<div class="col-12"><label class="form-label fw-bold">Answer *</label><textarea name="answer" class="form-control" rows="4" required></textarea></div>
<div class="col-md-6"><div class="form-check"><input type="checkbox" name="is_active" class="form-check-input" checked><label class="form-check-label">Show on website</label></div></div>
</div></div>
<div class="card-footer"><button class="btn btn-success"><i class="bi bi-check-lg"></i> Save</button></div></div>
</form>
@endsection
