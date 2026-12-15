@extends('layouts.appointments-dashboard')

@section('title', 'Add Slots')
@section('heading', 'Add Availability')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.ngo.slots.index') }}">My Availability</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add slots</li>
@endsection

@section('ap_content')
    <div class="tn-card">
        <div class="tn-card-header">Create time slots</div>
        <div class="tn-card-body">
            <p class="text-muted small">
                Choose a time window and a slot length. For example 09:00–12:00 with 30-minute slots creates six slots per day.
                Leave "Until" empty for a single day.
            </p>

            <form method="POST" action="{{ route('appointments.ngo.slots.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="date_from" class="form-label">From date</label>
                        <input type="date" id="date_from" name="date_from" value="{{ old('date_from') }}" min="{{ now()->toDateString() }}"
                               class="form-control @error('date_from') is-invalid @enderror" required>
                        @error('date_from') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="date_to" class="form-label">Until <small class="text-muted">(optional)</small></label>
                        <input type="date" id="date_to" name="date_to" value="{{ old('date_to') }}" min="{{ now()->toDateString() }}"
                               class="form-control @error('date_to') is-invalid @enderror">
                        @error('date_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="skip_weekends" id="skip_weekends" value="1"
                                   {{ old('skip_weekends', '1') ? 'checked' : '' }}>
                            <label class="form-check-label" for="skip_weekends">Skip weekends (for date ranges)</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="start_time" class="form-label">Start time</label>
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}"
                               class="form-control @error('start_time') is-invalid @enderror" required>
                        @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="end_time" class="form-label">End time</label>
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '12:00') }}"
                               class="form-control @error('end_time') is-invalid @enderror" required>
                        @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="duration" class="form-label">Slot length</label>
                        <select id="duration" name="duration" class="form-select @error('duration') is-invalid @enderror" required>
                            @foreach ([15, 30, 45, 60, 90] as $minutes)
                                <option value="{{ $minutes }}" @selected((int) old('duration', 30) === $minutes)>{{ $minutes }} minutes</option>
                            @endforeach
                        </select>
                        @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="mode" class="form-label">Mode</label>
                        <select id="mode" name="mode" class="form-select @error('mode') is-invalid @enderror" required>
                            @foreach (\App\Models\AvailabilitySlot::MODES as $value => $label)
                                <option value="{{ $value }}" @selected(old('mode', 'in_person') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('mode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-8">
                        <label for="location" class="form-label">Location / meeting link <small class="text-muted">(optional)</small></label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}"
                               class="form-control @error('location') is-invalid @enderror" placeholder="e.g. Centre address, or video-call link">
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-tn">Create slots</button>
                    <a href="{{ route('appointments.ngo.slots.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
