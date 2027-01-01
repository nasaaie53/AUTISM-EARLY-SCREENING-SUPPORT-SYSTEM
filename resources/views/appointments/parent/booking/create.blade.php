@extends('layouts.appointments-dashboard')

@section('title', 'Confirm Booking')
@section('heading', 'Confirm Your Booking')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.parent.booking.index') }}">Book Appointment</a></li>
    <li class="breadcrumb-item active" aria-current="page">Confirm</li>
@endsection

@section('ap_content')
    <div class="row g-4">
        {{-- Slot summary --}}
        <div class="col-lg-5">
            <div class="tn-card">
                <div class="tn-card-header">Selected time slot</div>
                <div class="tn-card-body">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <div class="tn-avatar sm">{{ $slot->ngo->initials }}</div>
                        <div>
                            <h6 class="mb-0">{{ $slot->ngo->name }}</h6>
                            <small class="text-muted">{{ $slot->ngo->organization }}</small>
                        </div>
                    </div>

                    <div class="appt-meta flex-column gap-2">
                        <span><i class="fa-regular fa-calendar"></i>{{ $slot->starts_at->format('l, d M Y') }}</span>
                        <span><i class="fa-regular fa-clock"></i>{{ $slot->time_range }}</span>
                        <span><i class="fa-solid {{ $slot->mode === 'online' ? 'fa-video' : 'fa-location-dot' }}"></i>{{ $slot->mode_label }}@if ($slot->location) &middot; {{ $slot->location }}@endif</span>
                        @if ($slot->ngo->specialization)
                            <span><i class="fa-solid fa-stethoscope"></i>{{ $slot->ngo->specialization }}</span>
                        @endif
                    </div>

                    <a href="{{ route('appointments.parent.booking.index') }}" class="small d-inline-block mt-3">&larr; Choose a different slot</a>
                </div>
            </div>
        </div>

        {{-- Booking form --}}
        <div class="col-lg-7">
            <div class="tn-card">
                <div class="tn-card-header">Appointment details</div>
                <div class="tn-card-body">
                    <form method="POST" action="{{ route('appointments.parent.booking.store') }}">
                        @csrf
                        <input type="hidden" name="slot_id" value="{{ $slot->id }}">

                        <div class="mb-3">
                            <label for="child_id" class="form-label">Child</label>
                            <select id="child_id" name="child_id" class="form-select @error('child_id') is-invalid @enderror" required>
                                <option value="">Select your child…</option>
                                @foreach ($children as $child)
                                    <option value="{{ $child->id }}" @selected((string) old('child_id') === (string) $child->id)>
                                        {{ $child->child_name }} ({{ $child->age_label }})
                                    </option>
                                @endforeach
                            </select>
                            @error('child_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type of appointment</label>
                            <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                                @foreach (\App\Models\Appointment::TYPES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('type', 'screening') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="reason" class="form-label">Reason / concerns <small class="text-muted">(optional)</small></label>
                            <textarea id="reason" name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
                                      placeholder="Tell the NGO what you would like to discuss">{{ old('reason') }}</textarea>
                            @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-tn px-4">Request appointment</button>
                        <p class="text-muted small mt-3 mb-0">Your request is sent to the NGO as <strong>pending</strong> until they confirm it.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
