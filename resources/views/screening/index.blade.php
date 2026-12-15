@extends('layouts.app')

@section('title', 'Autism Screening (M-CHAT-R) — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">Module 2 · Early Autism Screening</span>
        <h1>M-CHAT-R Developmental Screening</h1>
        <p>Modified Checklist for Autism in Toddlers, Revised (M-CHAT-R). Complete the 20-item parent questionnaire to assess developmental risk and review screening history.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('screening.create') }}" class="btn btn-primary">+ Start New Screening</a>
        <a href="{{ route('reporting.parent') }}" class="btn btn-outline">View Analytics Dashboard</a>
    </div>
</section>

<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Screenings</span>
            <span class="kpi-trend up">M-CHAT-R</span>
        </div>
        <div class="kpi-value">{{ $screenings->count() }}</div>
        <div class="kpi-sub">Completed developmental assessments</div>
    </div>

    <div class="kpi-card accent-teal">
        <div class="kpi-top">
            <span class="kpi-label">Latest Score</span>
            <span class="kpi-trend up">0–20 Scale</span>
        </div>
        <div class="kpi-value">{{ $latestScreening ? $latestScreening->total_score . ' / 20' : '—' }}</div>
        <div class="kpi-sub">{{ $latestScreening ? $latestScreening->child_name : 'No assessment recorded yet' }}</div>
    </div>

    <div class="kpi-card accent-indigo">
        <div class="kpi-top">
            <span class="kpi-label">Latest Risk Level</span>
            <span class="kpi-trend {{ $latestScreening && $latestScreening->risk_level === 'Low Risk' ? 'up' : 'down' }}">
                Clinical Tier
            </span>
        </div>
        <div class="kpi-value" style="font-size:1.45rem;">{{ $latestScreening ? $latestScreening->risk_level : 'Pending' }}</div>
        <div class="kpi-sub">Low (0–2) · Medium (3–7) · High (8–20)</div>
    </div>

    <div class="kpi-card accent-amber">
        <div class="kpi-top">
            <span class="kpi-label">High / Medium Risk</span>
            <span class="kpi-trend down">Follow-up</span>
        </div>
        <div class="kpi-value">{{ $screenings->whereIn('risk_level', ['Medium Risk', 'High Risk'])->count() }}</div>
        <div class="kpi-sub">Assessments flagged for specialist review</div>
    </div>
</section>

<section class="filter-card">
    <form action="{{ route('screening.index') }}" method="GET" class="filter-form">
        <div class="field">
            <label for="search">Search Child Name, MyKid No, or ID</label>
            <input id="search" name="search" type="text" placeholder="e.g. Aiman Hakim or SCR-2026..." value="{{ $search }}">
        </div>

        <div class="field">
            <label for="risk">Risk Level</label>
            <select id="risk" name="risk">
                <option value="">All Risk Levels</option>
                @foreach (['Low Risk', 'Medium Risk', 'High Risk'] as $risk)
                    <option value="{{ $risk }}" @selected($selectedRisk === $risk)>{{ $risk }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label>New Assessment</label>
            <a href="{{ route('screening.create') }}" class="btn btn-outline" style="width:100%;">+ Take M-CHAT-R</a>
        </div>

        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('screening.index') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h2>Screening Assessment History</h2>
            <p>View detailed 20-question breakdowns, flagged responses, and clinical recommendations.</p>
        </div>
    </div>

    @if ($screenings->isEmpty())
        <div class="empty-comment-box">
            No M-CHAT-R screening records found yet. Click <strong>+ Start New Screening</strong> above to complete your first 20-item assessment.
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Screening ID</th>
                        <th>Child Details</th>
                        <th>Screening Date</th>
                        <th>Total Score</th>
                        <th>Risk Level</th>
                        <th>Flagged Items</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($screenings as $item)
                        <tr>
                            <td><strong>{{ $item->screening_code }}</strong></td>
                            <td>
                                <strong>{{ $item->child_name }}</strong>
                                @if ($item->my_kid_no)
                                    <span style="font-size:0.78rem; color:var(--muted);">({{ $item->my_kid_no }})</span>
                                @endif
                                <div style="font-size:0.78rem; color:var(--muted);">
                                    {{ $item->child_age_months }} months · {{ $item->gender }}
                                </div>
                            </td>
                            <td>{{ $item->screening_date->format('d M Y, h:i A') }}</td>
                            <td><strong>{{ $item->total_score }} / 20</strong></td>
                            <td><span class="badge {{ $item->risk_badge_class }}">{{ $item->risk_level }}</span></td>
                            <td>{{ $item->flagged_count }} items</td>
                            <td>
                                <div class="comment-crud-btns">
                                    <a href="{{ route('screening.show', $item) }}" class="btn-mini btn-mini-edit">View Report</a>
                                    <form action="{{ route('screening.destroy', $item) }}" method="POST" style="margin:0;" onsubmit="return confirm('Delete screening record {{ $item->screening_code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-mini btn-mini-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection