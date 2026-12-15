
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daily Behaviour Observation</h1>
    <p>Record your child's daily behaviours and observations.</p>

    <form action="{{ route('behavior.daily.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="childID">Select Child</label>
            <select name="childID" id="childID" class="form-control" required>
                <option value="">-- Select Child --</option>
                @foreach ($children as $child)
                    <option value="{{ $child->childID }}" {{ old('childID') == $child->childID ? 'selected' : '' }}>
                        {{ $child->childName }}
                    </option>
                @endforeach
            </select>
            @error('childID')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="logDate">Date</label>
            <input type="date" name="logDate" id="logDate" class="form-control"
                   value="{{ old('logDate', date('Y-m-d')) }}" required>
            @error('logDate')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="logTime">Time</label>
            <input type="time" name="logTime" id="logTime" class="form-control"
                   value="{{ old('logTime') }}" required>
            @error('logTime')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="mood">Child's Mood</label>
            <select name="mood" id="mood" class="form-control" required>
                <option value="">-- Select Mood --</option>
                @foreach (['Good', 'Neutral', 'Difficult'] as $mood)
                    <option value="{{ $mood }}" {{ old('mood') == $mood ? 'selected' : '' }}>
                        {{ $mood }}
                    </option>
                @endforeach
            </select>
            @error('mood')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <hr>

        <h3>Behaviour Categories</h3>
        <p>Select at least one behaviour from each category you want to record.</p>

        @php
            $categories = [
                'Social Interaction' => [
                    'Initiates interaction',
                    'Responds to others',
                    'Maintains eye contact',
                    'Plays with others',
                    'Prefers to play alone',
                ],
                'Communication' => [
                    'Uses spoken words',
                    'Uses gestures',
                    'Responds when called',
                    'Expresses needs',
                    'Difficulty communicating needs',
                ],
                'Sensory Sensitivities' => [
                    'Sensitive to loud sounds',
                    'Sensitive to bright lights',
                    'Dislikes certain textures',
                    'Seeks sensory input',
                    'Avoids certain sensory experiences',
                ],
                'Repetitive and Restricted Behaviours' => [
                    'Repeats movements',
                    'Repeats words or phrases',
                    'Prefers routines',
                    'Becomes upset when routines change',
                    'Shows strong interest in specific objects',
                ],
            ];
        @endphp

        @foreach ($categories as $category => $behaviours)
            <div class="card mb-3">
                <div class="card-body">
                    <h4>{{ $category }}</h4>

                    <input type="hidden"
                           name="observations[{{ $loop->index }}][developmentArea]"
                           value="{{ $category }}">

                    @foreach ($behaviours as $behaviour)
                        <div class="form-check">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                name="observations[{{ $loop->parent->index }}][observedBehaviour][]"
                                value="{{ $behaviour }}"
                                id="behaviour_{{ $loop->parent->index }}_{{ $loop->index }}"
                                {{ in_array($behaviour, old('observations.'.$loop->parent->index.'.observedBehaviour', [])) ? 'checked' : '' }}
                            >
                            <label class="form-check-label"
                                   for="behaviour_{{ $loop->parent->index }}_{{ $loop->index }}">
                                {{ $behaviour }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="mb-3">
            <label for="notes">Additional Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="4"
                      placeholder="Describe any other observations...">{{ old('notes') }}</textarea>
            @error('notes')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="evidence">Upload Evidence (Optional)</label>
            <input type="file" name="evidence[]" id="evidence" class="form-control"
                   accept=".jpg,.jpeg,.png,.pdf" multiple>
            <small class="text-muted">Accepted formats: JPG, PNG, PDF. Maximum 5 MB per file.</small>
            @error('evidence.*')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save Observation</button>
        <a href="{{ route('behavior.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
