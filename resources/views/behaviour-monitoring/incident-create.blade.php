
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Meltdown & Tantrum Log</h1>
    <p>Record details of your child's meltdown or tantrum incident.</p>

    <form action="{{ route('behavior.incident.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Child -->
        <div class="mb-3">
            <label for="childID">Select Child</label>
            <select name="childID" id="childID" class="form-control" required>
                <option value="">-- Select Child --</option>
                @foreach ($children as $child)
                    <option value="{{ $child->childID }}"
                        {{ old('childID') == $child->childID ? 'selected' : '' }}>
                        {{ $child->childName }}
                    </option>
                @endforeach
            </select>
            @error('childID')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Incident Type -->
        <div class="mb-3">
            <label for="incidentType">Incident Type</label>
            <select name="incidentType" id="incidentType"
                    class="form-control" required>
                <option value="">-- Select Incident Type --</option>
                @foreach (['Meltdown', 'Tantrum'] as $type)
                    <option value="{{ $type }}"
                        {{ old('incidentType') == $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('incidentType')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Date -->
        <div class="mb-3">
            <label for="logDate">Date</label>
            <input type="date" name="logDate" id="logDate"
                   class="form-control"
                   value="{{ old('logDate', date('Y-m-d')) }}" required>
            @error('logDate')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Time -->
        <div class="mb-3">
            <label for="logTime">Time</label>
            <input type="time" name="logTime" id="logTime"
                   class="form-control" value="{{ old('logTime') }}" required>
            @error('logTime')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <hr>

        <!-- Possible Triggers -->
        <h3>Possible Triggers</h3>
        <p>Select any factors that may have contributed to the incident.</p>

        @php
            $triggers = [
                'Loud noises',
                'Bright lights',
                'Crowded environment',
                'Changes in routine',
                'Unexpected transitions',
                'Communication difficulties',
                'Uncomfortable textures',
                'Fatigue or lack of sleep',
                'Hunger',
                'Unknown trigger',
            ];
        @endphp

        @foreach ($triggers as $trigger)
            <div class="form-check">
                <input type="checkbox" class="form-check-input"
                       name="triggers[]" value="{{ $trigger }}"
                       id="trigger_{{ $loop->index }}"
                       {{ in_array($trigger, old('triggers', [])) ? 'checked' : '' }}>
                <label class="form-check-label"
                       for="trigger_{{ $loop->index }}">
                    {{ $trigger }}
                </label>
            </div>
        @endforeach

        <hr>

        <!-- Observed Behaviours -->
        <h3>Observed Behaviours</h3>
        <p>Select at least one behaviour observed during the incident.</p>

        @php
            $behaviours = [
                'Crying',
                'Screaming',
                'Hitting or kicking',
                'Throwing objects',
                'Self-injurious behaviour',
                'Running away',
                'Covering ears',
                'Avoiding interaction',
                'Repeating movements',
                'Refusing instructions',
            ];
        @endphp

        @foreach ($behaviours as $behaviour)
            <div class="form-check">
                <input type="checkbox" class="form-check-input"
                       name="observedBehaviours[]"
                       value="{{ $behaviour }}"
                       id="observed_{{ $loop->index }}"
                       {{ in_array($behaviour, old('observedBehaviours', [])) ? 'checked' : '' }}>
                <label class="form-check-label"
                       for="observed_{{ $loop->index }}">
                    {{ $behaviour }}
                </label>
            </div>
        @endforeach

        @error('observedBehaviours')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        @error('observedBehaviours.*')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <hr>

        <!-- Severity -->
        <div class="mb-3">
            <label for="severity">Severity Level</label>
            <select name="severity" id="severity"
                    class="form-control" required>
                <option value="">-- Select Severity --</option>
                @foreach (['Low', 'Moderate', 'High'] as $level)
                    <option value="{{ $level }}"
                        {{ old('severity') == $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
            @error('severity')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Duration -->
        <div class="mb-3">
            <label for="durationMinutes">Duration (Minutes)</label>
            <input type="number" name="durationMinutes"
                   id="durationMinutes" class="form-control"
                   min="0" value="{{ old('durationMinutes') }}" required>
            @error('durationMinutes')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <hr>

        <!-- Parent Response -->
        <h3>Parent / Caregiver Response</h3>
        <p>Select the responses used during the incident.</p>

        @php
            $reactions = [
                'Provided comfort',
                'Used calming techniques',
                'Reduced environmental stimulation',
                'Provided a quiet space',
                'Used verbal reassurance',
                'Redirected attention',
                'Allowed time to calm down',
                'Sought professional assistance',
            ];
        @endphp

        @foreach ($reactions as $reaction)
            <div class="form-check">
                <input type="checkbox" class="form-check-input"
                       name="reactions[]" value="{{ $reaction }}"
                       id="reaction_{{ $loop->index }}"
                       {{ in_array($reaction, old('reactions', [])) ? 'checked' : '' }}>
                <label class="form-check-label"
                       for="reaction_{{ $loop->index }}">
                    {{ $reaction }}
                </label>
            </div>
        @endforeach

        <hr>

        <!-- Description -->
        <div class="mb-3">
            <label for="description">Additional Description</label>
            <textarea name="description" id="description"
                      class="form-control" rows="4"
                      placeholder="Describe what happened during the incident...">{{ old('description') }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Evidence -->
        <div class="mb-3">
            <label for="evidence">Upload Evidence (Optional)</label>
            <input type="file" name="evidence[]" id="evidence"
                   class="form-control" accept=".jpg,.jpeg,.png,.pdf" multiple>
            <small class="text-muted">
                Accepted formats: JPG, PNG, PDF. Maximum 5 MB per file.
            </small>
            @error('evidence.*')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Save Incident Log
        </button>

        <a href="{{ route('behavior.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>
@endsection
