@extends('layouts.admin')

@section('title', 'Edit Website Content')
@section('heading', 'Edit Website Content')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill"></i>
            <div>Change any text on your website below. Click <strong>Save All Changes</strong> when done. Changes appear instantly on the live site.</div>
        </div>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="accordion" id="settingsAccordion">

        @php $i = 0; @endphp
        @foreach ($grouped as $groupName => $items)
            @php
                $groupIcons = [
                    'hero' => 'bi-house-door',
                    'about' => 'bi-info-circle',
                    'stats' => 'bi-bar-chart',
                    'services' => 'bi-grid',
                    'schemes' => 'bi-bank',
                    'cta' => 'bi-megaphone',
                    'contact' => 'bi-telephone',
                    'ticker' => 'bi-newspaper',
                    'footer' => 'bi-layout-text-window',
                ];
                $icon = $groupIcons[$groupName] ?? 'bi-gear';
                $groupLabels = [
                    'hero' => 'Homepage Hero (Top Banner)',
                    'about' => 'About / Intro Section',
                    'stats' => 'Statistics Counters',
                    'services' => 'Services Section',
                    'schemes' => 'Schemes Section',
                    'cta' => 'Call-to-Action Section',
                    'contact' => 'Contact Information',
                    'ticker' => 'Marquee Ticker (Weather & Rates)',
                    'footer' => 'Footer',
                ];
                $groupLabel = $groupLabels[$groupName] ?? ucfirst($groupName);
                $i++;
            @endphp

            <div class="accordion-item mb-2" style="border-radius: 10px; overflow: hidden; box-shadow: 0 1px 5px rgba(0,0,0,0.05);">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $i === 1 ? '' : 'collapsed' }} fw-semibold" type="button"
                            data-bs-toggle="collapse" data-bs-target="#group-{{ $groupName }}"
                            style="background: #fff;">
                        <i class="bi {{ $icon }} me-2" style="color: var(--admin-green);"></i>
                        {{ $groupLabel }}
                        <span class="badge bg-secondary ms-2">{{ $items->count() }}</span>
                    </button>
                </h2>
                <div id="group-{{ $groupName }}" class="accordion-collapse collapse {{ $i === 1 ? 'show' : '' }}"
                     data-bs-parent="#settingsAccordion">
                    <div class="accordion-body">
                        <div class="row g-3">
                            @foreach ($items as $setting)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">
                                        {{ $setting->label }}
                                        <span class="text-muted">({{ $setting->key }})</span>
                                    </label>
                                    @if ($setting->type === 'textarea')
                                        <textarea name="{{ $setting->key }}" class="form-control" rows="3">{{ old($setting->key, $setting->value) }}</textarea>
                                    @elseif ($setting->type === 'image')
                                        <input type="text" name="{{ $setting->key }}" class="form-control"
                                               value="{{ old($setting->key, $setting->value) }}"
                                               placeholder="e.g. videos/hero-poster.jpg">
                                        <small class="text-muted">File path relative to /storage/app/public/. Upload files in <a href="{{ route('admin.media.index') }}">Photos & Media</a> first.</small>
                                    @else
                                        <input type="text" name="{{ $setting->key }}" class="form-control"
                                               value="{{ old($setting->key, $setting->value) }}">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    <div class="mt-4 text-center">
        <button type="submit" class="btn btn-admin-primary btn-lg px-5">
            <i class="bi bi-check-lg"></i> Save All Changes
        </button>
    </div>
</form>

@endsection
