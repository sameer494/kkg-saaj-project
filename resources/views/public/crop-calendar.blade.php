@extends('layouts.app')

@section('title', 'Crop Calendar — Kisan Khidmat Ghar Saaj')

@section('content')

<section class="page-banner" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
    <div class="container">
        <h1><i class="bi bi-calendar3"></i> <span data-i18n="page.calendar.title">Crop Calendar</span></h1>
        <p class="mb-0 text-white-50">Month-by-month farming advisory for Rajouri region</p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <!-- Month Tabs -->
        <div class="mb-4">
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                @for ($m = 1; $m <= 12; $m++)
                    <a href="{{ route('crop-calendar', ['month' => $m]) }}"
                       class="btn btn-sm {{ (int)$selectedMonth === $m ? 'btn-kkg-green' : 'btn-outline-success' }}">
                        {{ substr($monthNames[$m], 0, 3) }}
                    </a>
                @endfor
            </div>
        </div>

        <!-- Selected Month Detail -->
        <div class="text-center mb-4">
            <h2 style="color: var(--kkg-green);">{{ $monthNames[$selectedMonth] }}</h2>
        </div>

        @if ($currentMonthEntries->count() > 0)
            <div class="row g-4">
                @foreach ($currentMonthEntries as $entry)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid var(--kkg-green) !important;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-light text-success">
                                        @if ($entry->activity === 'Sowing') 🌱
                                        @elseif ($entry->activity === 'Harvesting') 🌾
                                        @elseif ($entry->activity === 'Irrigation') 💧
                                        @elseif ($entry->activity === 'Fertilizing') 🧪
                                        @elseif ($entry->activity === 'Pest Control') 🐛
                                        @elseif ($entry->activity === 'Weed Control') 🌿
                                        @else 📋
                                        @endif
                                        {{ $entry->activity }}
                                    </span>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: var(--kkg-green);">{{ $entry->crop_name }}</h5>
                                <p class="text-muted small mb-0">{{ $entry->advisory }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No major activities scheduled for this month.</p>
            </div>
        @endif

        <!-- Full Year Overview -->
        <h3 class="mt-5 mb-3" style="color: var(--kkg-green);"><i class="bi bi-calendar-range"></i> Full Year Overview</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead style="background: var(--kkg-green); color: #fff;">
                    <tr>
                        <th>Month</th>
                        <th>Crop</th>
                        <th>Activity</th>
                        <th>Advisory</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($byMonth as $monthNum => $monthEntries)
                        @foreach ($monthEntries as $entry)
                            <tr>
                                <td><strong>{{ $monthNames[$monthNum] }}</strong></td>
                                <td>{{ $entry->crop_name }}</td>
                                <td><span class="badge bg-light text-success">{{ $entry->activity }}</span></td>
                                <td class="small text-muted">{{ $entry->advisory }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
