@extends('layouts.app')
@section('title', 'Behaviour Monitoring — AutismCare')
@push('styles')<link rel="stylesheet" href="{{ asset('behaviour-monitoring.css') }}">@endpush
@section('content')
<section class="page-section">
    <div class="page-heading" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
        <div><p class="eyebrow">PARENT / CAREGIVER</p><h1>Behaviour Monitoring</h1><p>Record daily observations and monitor your child's behavioural patterns.</p></div>
        <div style="display:flex;gap:.75rem;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('behavior.daily.create') }}">
                + Daily Behaviour Observation
            </a>

            <a class="btn btn-outline" href="{{ route('behavior.incident.create') }}">
                + Meltdown &amp; Tantrum Log
            </a>
    </div>
    </div>
    <div class="dashboard-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin:1.5rem 0">
        <article class="panel"><span class="muted">Total records</span><h2>{{ $logs->total() }}</h2></article>
        <article class="panel"><span class="muted">Meltdown / tantrum records</span><h2>{{ $incidentCount }}</h2></article>
        <article class="panel"><span class="muted">Average mood rating</span><h2>{{ $moodAverage ?: '—' }} <small>/ 5</small></h2></article>
    </div>
    <div class="panel" style="margin-bottom:1.5rem">
        <h2>Mood trend summary</h2>
        @if($moodCounts->isEmpty())<p class="muted">No mood data available yet. Add behaviour records to build a trend.</p>
        @else
            <div style="display:flex;gap:.75rem;align-items:end;flex-wrap:wrap;min-height:120px">
                @foreach($moodCounts as $month => $average)
                    <div style="text-align:center;min-width:65px"><div title="Average mood: {{ $average }} / 5" style="height:{{ max(8, $average * 18) }}px;background:#579b8b;border-radius:6px 6px 0 0;width:42px;margin:auto"></div><strong>{{ $average }}</strong><small style="display:block">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M y') }}</small></div>
                @endforeach
            </div>
        @endif
        <p class="muted" style="font-size:.85rem">Mood rating is a caregiver-recorded observation, not a clinical assessment.</p>
    </div>
    <div class="panel" style="margin-bottom:1.5rem"><h2>Frequently recorded possible environmental triggers</h2>
        @forelse($possibleTriggers as $trigger => $count)<span class="tag" style="display:inline-block;margin:.25rem;padding:.4rem .65rem;border-radius:20px;background:#eef5f3">{{ $trigger }} ({{ $count }})</span>@empty<p class="muted">No environmental antecedents have been recorded yet.</p>@endforelse
        <p class="muted" style="font-size:.85rem">These are repeated entries in the logs, not confirmed causes.</p>
    </div>
    <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap"><h2>Behaviour records</h2>
            <form method="GET" style="display:flex;gap:.5rem;flex-wrap:wrap">
                <select name="childID"><option value="">All children</option>@foreach($children as $child)<option value="{{ $child->childID }}" @selected(request('childID') == $child->childID)>{{ $child->childName }}</option>@endforeach</select>
                <select name="type"><option value="">All record types</option>@foreach(['Meltdown','Tantrum','Other'] as $type)<option @selected(request('type') === $type)>{{ $type }}</option>@endforeach</select>
                <button class="btn btn-outline" type="submit">Filter</button>
            </form>
        </div>
        <div style="overflow-x:auto"><table class="data-table" style="width:100%;border-collapse:collapse"><thead><tr><th>Child</th><th>Record name</th><th>Date &amp; time</th><th>Type</th><th>Mood</th><th>Actions</th></tr></thead><tbody>
        @forelse($logs as $log)<tr><td>{{ $log->child?->childName }}</td><td>{{ $log->logName }}</td><td>{{ $log->logDate->format('d M Y') }} {{ substr($log->logTime,0,5) }}</td><td>{{ $log->logType }}</td><td>{{ $log->moodRating }}/5</td><td><a href="{{ route('behavior.show',$log) }}">View</a> · <a href="{{ route('behavior.edit',$log) }}">Edit</a></td></tr>
        @empty<tr><td colspan="6">No behaviour records found. Start by adding a record.</td></tr>@endforelse
        </tbody></table></div>
        <div style="margin-top:1rem">{{ $logs->links() }}</div>
    </div>
</section>
@endsection
