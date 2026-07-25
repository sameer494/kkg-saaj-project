@extends('layouts.app')

@section('title', 'Government Schemes & Registration — Kisan Khidmat Ghar Saaj')

@section('content')

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1><i class="bi bi-bank"></i> <span data-i18n="page.schemes.title">Government Schemes</span></h1>
        <p class="mb-0" style="color: rgba(255,255,255,0.9);" data-i18n="page.schemes.sub">Information and registration for agricultural welfare schemes</p>
    </div>
</section>

<!-- Flash Message -->
@if(session('success'))
<div class="container mt-4">
    <div class="alert alert-success-kkg d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-4"></i>
        <div>{{ session('success') }}</div>
    </div>
</div>
@endif

<!-- Schemes List -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Available Government Schemes</h2>
            <p class="section-subtitle">Click on a scheme to learn more about eligibility and benefits</p>
        </div>

        <div class="row g-4">
            @foreach($schemes as $scheme)
            <div class="col-lg-6 col-md-12">
                <div class="card scheme-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="badge bg-success p-2 rounded-3"><i class="bi bi-bank fs-5"></i></span>
                            <h5 class="fw-bold mb-0" style="color: var(--kkg-green);">{{ $scheme->title }}</h5>
                        </div>
                        <p class="text-muted">{{ $scheme->description }}</p>

                        @if($scheme->eligibility)
                        <div class="mb-3">
                            <h6 class="fw-bold text-success"><i class="bi bi-check2-square"></i> Eligibility</h6>
                            <div class="small text-muted">{!! nl2br(e($scheme->eligibility)) !!}</div>
                        </div>
                        @endif

                        @if($scheme->benefits)
                        <div class="mb-3">
                            <h6 class="fw-bold text-success"><i class="bi bi-gift"></i> Benefits</h6>
                            <div class="small text-muted">{!! nl2br(e($scheme->benefits)) !!}</div>
                        </div>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3 px-4">
                        <button class="btn btn-kkg btn-sm" data-bs-toggle="modal" data-bs-target="#registerModal"
                                onclick="prefillScheme('{{ e($scheme->title) }}')">
                            <i class="bi bi-person-plus"></i> Register for This Scheme
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Registration CTA -->
<section class="py-5" style="background: linear-gradient(135deg, var(--kkg-green), var(--kkg-green-light));">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Register as a Farmer</h2>
        <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">Fill out a simple form and our team will help you with scheme registration and all agricultural services.</p>
        <button class="btn btn-kkg-gold btn-lg" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="bi bi-person-plus"></i> Open Registration Form
        </button>
    </div>
</section>

<!-- Registration Modal -->
<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header navbar-kkg text-white">
                <h5 class="modal-title"><i class="bi bi-person-plus"></i> Farmer Registration</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('farmer.register') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="10-digit mobile number" pattern="[0-9]{10}" value="{{ old('phone') }}" required>
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Village</label>
                            <input type="text" name="village" class="form-control" value="{{ old('village') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">District</label>
                            <input type="text" name="district" class="form-control" value="{{ old('district') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Crop Type</label>
                            <select name="crop_type" class="form-select">
                                <option value="">Select crop type</option>
                                <option value="Rice (Paddy)" @selected(old('crop_type') === 'Rice (Paddy)')>Rice (Paddy)</option>
                                <option value="Wheat" @selected(old('crop_type') === 'Wheat')>Wheat</option>
                                <option value="Maize" @selected(old('crop_type') === 'Maize')>Maize</option>
                                <option value="Pulses" @selected(old('crop_type') === 'Pulses')>Pulses</option>
                                <option value="Vegetables" @selected(old('crop_type') === 'Vegetables')>Vegetables</option>
                                <option value="Fruits (Horticulture)" @selected(old('crop_type') === 'Fruits (Horticulture)')>Fruits (Horticulture)</option>
                                <option value="Other" @selected(old('crop_type') === 'Other')>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Interested Services/Scheme</label>
                            <input type="text" name="interested_services" id="interestedServices" class="form-control" value="{{ old('interested_services') }}" placeholder="e.g. PM-KISAN, Seeds, KCC">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message (optional)</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Tell us about your requirements...">{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-kkg w-100 btn-lg"><i class="bi bi-check-circle"></i> Submit Registration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function prefillScheme(schemeName) {
    document.getElementById('interestedServices').value = schemeName;
}
</script>
@endpush

@endsection
