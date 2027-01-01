@extends('layouts.appointments-dashboard')

@php $slot = $appointment->slot; @endphp

@section('title', 'Appointment ' . $appointment->reference)
@section('heading', 'Appointment Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.parent.appointments.index') }}">My Appointments</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $appointment->reference }}</li>
@endsection

@section('ap_content')
    <div class="tn-card mb-4">
        <div class="tn-card-header d-flex justify-content-between align-items-center">
            <span>{{ $appointment->reference }}</span>
            @include('appointments.partials.status-badge', ['status' => $appointment->status])
        </div>
        <div class="tn-card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small">When &amp; where</h6>
                    <div class="appt-meta flex-column gap-2">
                        <span><i class="fa-regular fa-calendar"></i>{{ $slot->starts_at->format('l, d M Y') }}</span>
                        <span><i class="fa-regular fa-clock"></i>{{ $slot->time_range }}</span>
                        <span><i class="fa-solid {{ $slot->mode === 'online' ? 'fa-video' : 'fa-location-dot' }}"></i>{{ $slot->mode_label }}@if ($slot->location) &middot; {{ $slot->location }}@endif</span>
                        <span><i class="fa-solid fa-clipboard-list"></i>{{ $appointment->type_label }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small">NGO</h6>
                    <p class="mb-1 fw-semibold">{{ $appointment->ngo->name }}</p>
                    <div class="appt-meta flex-column gap-1">
                        <span><i class="fa-solid fa-building"></i>{{ $appointment->ngo->organization }}</span>
                        @if ($appointment->ngo->phone)
                            <span><i class="fa-solid fa-phone"></i>{{ $appointment->ngo->phone }}</span>
                        @endif
                        <span><i class="fa-regular fa-envelope"></i>{{ $appointment->ngo->email }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small">Child</h6>
                    <p class="mb-0 fw-semibold">{{ $appointment->child->child_name }}</p>
                    <small class="text-muted">{{ $appointment->child->age_label }} &middot; {{ ucfirst($appointment->child->gender) }}</small>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small">Your reason / concerns</h6>
                    <p class="mb-0">{{ $appointment->reason ?: '—' }}</p>
                </div>

                @if ($appointment->ngo_note)
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            <strong>Message from the NGO:</strong><br>{{ $appointment->ngo_note }}
                        </div>
                    </div>
                @endif

                @if ($appointment->status === 'cancelled')
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">
                            Cancelled by {{ $appointment->cancelled_by === 'ngo' ? 'the NGO' : 'you' }}.
                            @if ($appointment->cancel_reason)<br><strong>Reason:</strong> {{ $appointment->cancel_reason }}@endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($appointment->isUpcoming())
        <div class="tn-card">
            <div class="tn-card-header">Need to change something?</div>
            <div class="tn-card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('appointments.parent.appointments.reschedule', $appointment) }}" class="btn btn-outline-tn px-4">
                        <i class="fa-regular fa-calendar-plus me-1"></i>Reschedule
                    </a>
                </div>

                <form method="POST" action="{{ route('appointments.parent.appointments.cancel', $appointment) }}"
                      onsubmit="return confirm('Cancel this appointment?');">
                    @csrf
                    <label for="cancel_reason" class="form-label small">Cancel this appointment <span class="text-muted">(reason is optional)</span></label>
                    <div class="input-group">
                        <input type="text" id="cancel_reason" name="cancel_reason" class="form-control" maxlength="500" placeholder="e.g. Child is unwell">
                        <button type="submit" class="btn btn-outline-danger">Cancel appointment</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
