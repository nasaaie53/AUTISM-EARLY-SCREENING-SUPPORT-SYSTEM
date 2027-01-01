@extends('layouts.appointments-dashboard')

@php $slot = $appointment->slot; @endphp

@section('title', 'Appointment ' . $appointment->reference)
@section('heading', 'Appointment Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.ngo.appointments.index') }}">Appointment Requests</a></li>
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
                    <h6 class="text-muted text-uppercase small">Parent / guardian</h6>
                    <p class="mb-1 fw-semibold">{{ $appointment->parent->name }}</p>
                    <div class="appt-meta flex-column gap-1">
                        @if ($appointment->parent->phone)
                            <span><i class="fa-solid fa-phone"></i>{{ $appointment->parent->phone }}</span>
                        @endif
                        <span><i class="fa-regular fa-envelope"></i>{{ $appointment->parent->email }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small">Child</h6>
                    <p class="mb-0 fw-semibold">{{ $appointment->child->child_name }}</p>
                    <small class="text-muted">
                        {{ $appointment->child->age_label }} &middot; {{ ucfirst($appointment->child->gender) }}
                        &middot; born {{ $appointment->child->date_of_birth->format('d M Y') }}
                    </small>
                    @if ($appointment->child->developmental_notes)
                        <p class="small mt-2 mb-0"><strong>Notes from parent:</strong> {{ $appointment->child->developmental_notes }}</p>
                    @endif
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small">Reason / concerns</h6>
                    <p class="mb-0">{{ $appointment->reason ?: '—' }}</p>
                </div>

                @if ($appointment->ngo_note)
                    <div class="col-12">
                        <div class="alert alert-info mb-0"><strong>Your note:</strong><br>{{ $appointment->ngo_note }}</div>
                    </div>
                @endif

                @if ($appointment->status === 'cancelled')
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">
                            Cancelled by {{ $appointment->cancelled_by === 'ngo' ? 'you' : 'the parent' }}.
                            @if ($appointment->cancel_reason)<br><strong>Reason:</strong> {{ $appointment->cancel_reason }}@endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Actions depend on the current status --}}
    @if ($appointment->status === 'pending')
        <div class="row g-4">
            <div class="col-md-6">
                <div class="tn-card h-100">
                    <div class="tn-card-header">Confirm request</div>
                    <div class="tn-card-body">
                        <form method="POST" action="{{ route('appointments.ngo.appointments.confirm', $appointment) }}">
                            @csrf
                            <label for="confirm_note" class="form-label small">Message to parent <span class="text-muted">(optional)</span></label>
                            <textarea id="confirm_note" name="ngo_note" rows="3" class="form-control mb-3" placeholder="e.g. Please bring your child's health booklet."></textarea>
                            <button type="submit" class="btn btn-tn">Confirm appointment</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="tn-card h-100">
                    <div class="tn-card-header">Decline request</div>
                    <div class="tn-card-body">
                        <form method="POST" action="{{ route('appointments.ngo.appointments.decline', $appointment) }}">
                            @csrf
                            <label for="decline_note" class="form-label small">Reason <span class="text-danger">*</span></label>
                            <textarea id="decline_note" name="ngo_note" rows="3" class="form-control mb-3 @error('ngo_note') is-invalid @enderror" required
                                      placeholder="Tell the parent why, and suggest another slot if possible.">{{ old('ngo_note') }}</textarea>
                            @error('ngo_note') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4">Decline</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($appointment->status === 'confirmed')
        <div class="row g-4">
            <div class="col-md-6">
                <div class="tn-card h-100">
                    <div class="tn-card-header">Mark as completed</div>
                    <div class="tn-card-body">
                        <form method="POST" action="{{ route('appointments.ngo.appointments.complete', $appointment) }}">
                            @csrf
                            <label for="complete_note" class="form-label small">Session notes <span class="text-muted">(optional)</span></label>
                            <textarea id="complete_note" name="ngo_note" rows="3" class="form-control mb-3" placeholder="Summary or recommended next steps"></textarea>
                            <button type="submit" class="btn btn-tn">Mark completed</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="tn-card h-100">
                    <div class="tn-card-header">Cancel appointment</div>
                    <div class="tn-card-body">
                        <form method="POST" action="{{ route('appointments.ngo.appointments.cancel', $appointment) }}"
                              onsubmit="return confirm('Cancel this appointment?');">
                            @csrf
                            <label for="cancel_reason" class="form-label small">Reason <span class="text-danger">*</span></label>
                            <textarea id="cancel_reason" name="cancel_reason" rows="3" class="form-control mb-3 @error('cancel_reason') is-invalid @enderror" required>{{ old('cancel_reason') }}</textarea>
                            @error('cancel_reason') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4">Cancel appointment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
