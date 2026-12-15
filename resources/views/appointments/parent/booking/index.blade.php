@extends('layouts.appointments-dashboard')

@section('title', 'Book Appointment')
@section('heading', 'Book an Appointment')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Book Appointment</li>
@endsection

@section('ap_content')
    {{-- Filters --}}
    <form method="GET" action="{{ route('appointments.parent.booking.index') }}" class="tn-card tn-card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="ngo_id" class="form-label small mb-1">NGO / specialist</label>
                <select id="ngo_id" name="ngo_id" class="form-select">
                    <option value="">All</option>
                    @foreach ($ngos as $ngo)
                        <option value="{{ $ngo->id }}" @selected((string) ($filters['ngo_id'] ?? '') === (string) $ngo->id)>
                            {{ $ngo->name }}{{ $ngo->specialization ? ' – ' . $ngo->specialization : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="date" class="form-label small mb-1">Date</label>
                <input type="date" id="date" name="date" value="{{ $filters['date'] ?? '' }}" min="{{ now()->toDateString() }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="mode" class="form-label small mb-1">Mode</label>
                <select id="mode" name="mode" class="form-select">
                    <option value="">Any</option>
                    @foreach (\App\Models\AvailabilitySlot::MODES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['mode'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-tn">Search</button>
            </div>
        </div>
    </form>

    {{-- Results grouped by NGO --}}
    @forelse ($slotsByNgo as $ngoId => $slots)
        @php
            $ngo = $slots->first()->ngo;
            $byDate = $slots->groupBy(fn ($slot) => $slot->dateKey());
        @endphp

        <div class="tn-card ngo-card">
            <div class="d-flex gap-3 align-items-start">
                <div class="tn-avatar">{{ $ngo->initials }}</div>
                <div class="flex-grow-1">
                    <h5 class="mb-0">{{ $ngo->name }}</h5>
                    <div class="text-muted small">
                        {{ $ngo->organization }}@if ($ngo->specialization) &middot; {{ $ngo->specialization }}@endif
                    </div>
                    @if ($ngo->bio)
                        <p class="small text-muted mt-2 mb-0">{{ $ngo->bio }}</p>
                    @endif
                </div>
            </div>

            <hr>

            @foreach ($byDate as $dateKey => $daySlots)
                <div class="slot-day">
                    <i class="fa-regular fa-calendar me-1" style="color: var(--tn-primary)"></i>
                    {{ \Carbon\Carbon::parse($dateKey)->format('l, d M Y') }}
                </div>
                <div>
                    @foreach ($daySlots as $slot)
                        <a href="{{ route('appointments.parent.booking.create', $slot) }}" class="slot-chip" title="{{ $slot->mode_label }}">
                            <i class="fa-solid {{ $slot->mode === 'online' ? 'fa-video' : 'fa-location-dot' }} me-1"></i>{{ $slot->time_range }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    @empty
        <div class="tn-card">
            <div class="empty-state">
                <i class="fa-regular fa-calendar-xmark"></i>
                <p class="mb-0">No open time slots match your search. Try a different date or NGO.</p>
            </div>
        </div>
    @endforelse
@endsection
