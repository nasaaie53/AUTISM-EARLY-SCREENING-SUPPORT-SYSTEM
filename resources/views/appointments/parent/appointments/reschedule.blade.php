@extends('layouts.appointments-dashboard')

@php $current = $appointment->slot; @endphp

@section('title', 'Reschedule Appointment')
@section('heading', 'Reschedule Appointment')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.parent.appointments.index') }}">My Appointments</a></li>
    <li class="breadcrumb-item"><a href="{{ route('appointments.parent.appointments.show', $appointment) }}">{{ $appointment->reference }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Reschedule</li>
@endsection

@section('ap_content')
    <div class="tn-card mb-4">
        <div class="tn-card-body">
            <small class="text-muted text-uppercase">Current booking</small>
            <div class="appt-meta mt-1">
                <span><i class="fa-regular fa-calendar"></i>{{ $current->starts_at->format('l, d M Y') }}</span>
                <span><i class="fa-regular fa-clock"></i>{{ $current->time_range }}</span>
                <span><i class="fa-solid fa-user-doctor"></i>{{ $appointment->ngo->name }}</span>
            </div>
        </div>
    </div>

    <div class="tn-card">
        <div class="tn-card-header">Choose a new time with {{ $appointment->ngo->name }}</div>
        <div class="tn-card-body">
            @if ($slotsByDate->isEmpty())
                <div class="empty-state">
                    <i class="fa-regular fa-calendar-xmark"></i>
                    <p class="mb-0">This NGO has no other open slots right now. Please check again later.</p>
                </div>
            @else
                <form method="POST" action="{{ route('appointments.parent.appointments.reschedule.update', $appointment) }}">
                    @csrf
                    @method('PUT')

                    @foreach ($slotsByDate as $dateKey => $daySlots)
                        <div class="slot-day">
                            <i class="fa-regular fa-calendar me-1" style="color: var(--tn-primary)"></i>
                            {{ \Carbon\Carbon::parse($dateKey)->format('l, d M Y') }}
                        </div>
                        <div>
                            @foreach ($daySlots as $slot)
                                <input type="radio" class="slot-radio" name="slot_id" id="slot-{{ $slot->id }}" value="{{ $slot->id }}" required>
                                <label for="slot-{{ $slot->id }}" class="slot-chip">{{ $slot->time_range }} &middot; {{ $slot->mode_label }}</label>
                            @endforeach
                        </div>
                    @endforeach

                    <p class="text-muted small mt-3">After rescheduling, the NGO needs to confirm the new time again.</p>

                    <button type="submit" class="btn btn-tn px-4">Confirm new time</button>
                    <a href="{{ route('appointments.parent.appointments.show', $appointment) }}" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Back</a>
                </form>
            @endif
        </div>
    </div>
@endsection
