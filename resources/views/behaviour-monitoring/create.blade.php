@extends('layouts.app')
@section('title', 'Add Behaviour Record — AutismCare')
@push('styles')<link rel="stylesheet" href="{{ asset('behaviour-monitoring.css') }}">@endpush
@section('content')
<section class="page-section"><div class="page-heading"><p class="eyebrow">BEHAVIOUR MONITORING</p><h1>Add Behaviour Record</h1><p>Enter the daily log and at least one observation.</p></div>
<form method="POST" action="{{ route('behavior.store') }}" enctype="multipart/form-data" class="panel">@csrf
<h2>Behaviour log</h2><div class="form-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem">
<label>Child<select name="childID" required><option value="">Select child</option>@foreach($children as $child)<option value="{{ $child->childID }}" @selected(old('childID')==$child->childID)>{{ $child->childName }}</option>@endforeach</select></label>
<label>Log name<input name="logName" maxlength="100" value="{{ old('logName') }}" required></label>
<label>Date<input type="date" name="logDate" value="{{ old('logDate',date('Y-m-d')) }}" required></label>
<label>Time<input type="time" name="logTime" value="{{ old('logTime',date('H:i')) }}" required></label>
<label>Record type<select name="logType" required><option value="Other">Other / Daily observation</option><option value="Tantrum">Tantrum</option><option value="Meltdown">Meltdown</option></select></label>
<label>Mood rating<select name="moodRating" required><option value="">Select rating</option>@foreach([1=>'1 - Very low',2=>'2 - Low',3=>'3 - Neutral',4=>'4 - Good',5=>'5 - Very good'] as $v=>$label)<option value="{{ $v }}" @selected(old('moodRating')==$v)>{{ $label }}</option>@endforeach</select></label>
</div><label style="display:block;margin-top:1rem">General notes<textarea name="notes" maxlength="500" rows="3">{{ old('notes') }}</textarea></label>
<hr><h2>Observation details</h2><p class="muted">At least one observation is required for each behaviour log.</p>
<div class="form-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem">
<label>Development / behaviour area<select name="observations[0][developmentArea]" required><option value="">Select area</option>@foreach(['Social interaction','Communication','Sensory sensitivities','Repetitive and restricted behaviours','Other'] as $area)<option>{{ $area }}</option>@endforeach</select></label>
<label>Intensity level<select name="observations[0][intensityLevel]" required><option>Low</option><option>Moderate</option><option>High</option></select></label>
<label style="grid-column:1/-1">Observed behaviour<textarea name="observations[0][observedBehaviour]" maxlength="500" rows="3" required></textarea></label>
<label style="grid-column:1/-1">Environmental antecedent / possible trigger<textarea name="observations[0][environmentalAntecedent]" maxlength="500" rows="2"></textarea></label>
<label>Duration (minutes)<input type="number" name="observations[0][durationMinutes]" min="0"></label>
<label>Reaction / response<textarea name="observations[0][reaction]" maxlength="500" rows="2"></textarea></label>
<label style="grid-column:1/-1">Evidence files (JPG, PNG or PDF; max 5 MB each)<input type="file" name="observations[0][evidence][]" multiple accept=".jpg,.jpeg,.png,.pdf"></label>
</div>
<div style="display:flex;gap:.75rem;margin-top:1.5rem"><button class="btn btn-primary" type="submit">Save Behaviour Record</button><a class="btn btn-outline" href="{{ route('behavior.index') }}">Cancel</a></div>
</form></section>
@endsection
