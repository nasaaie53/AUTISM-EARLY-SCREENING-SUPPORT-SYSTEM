@extends('layouts.app')

@section('title', 'Screening Report ' . $screening->screening_code . ' — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">M-CHAT-R Clinical Screening Report</span>
        <h1>{{ $screening->child_name }} — {{ $screening->risk_level }}</h1>
        <p>Report ID: <strong>{{ $screening->screening_code }}</strong> · Assessed on {{ $screening->screening_date->format('d M Y, h:i A') }}</p>
    </div>
    <div class="hero-actions no-print">
        <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
        <a href="{{ route('screening.index') }}" class="btn btn-outline">← All Screenings</a>
    </div>
</section>

<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total M-CHAT-R Score</span>
            <span class="kpi-trend up">Max 20</span>
        </div>
        <div class="kpi-value">{{ $screening->total_score }} / 20</div>
        <div class="kpi-sub">{{ $screening->total_score }} risk responses identified</div>
    </div>

    <div class="kpi-card accent-indigo">
        <div class="kpi-top">
            <span class="kpi-label">Risk Classification</span>
        </div>
        <div style="margin:0.4rem 0;">
            <span class="badge {{ $screening->risk_badge_class }}" style="font-size:0.95rem; padding:0.4rem 0.9rem;">
                {{ $screening->risk_level }}
            </span>
        </div>
        <div class="kpi-sub">Low (0–2) · Medium (3–7) · High (8–20)</div>
    </div>

    <div class="kpi-card accent-teal">
        <div class="kpi-top">
            <span class="kpi-label">Child Information</span>
        </div>
        <div class="kpi-value" style="font-size:1.25rem;">{{ $screening->child_name }}</div>
        <div class="kpi-sub">
            {{ $screening->child_age_months }} mos · {{ $screening->gender }}
            @if ($screening->my_kid_no) · MyKid: {{ $screening->my_kid_no }} @endif
        </div>
    </div>

    <div class="kpi-card accent-amber">
        <div class="kpi-top">
            <span class="kpi-label">Recommended Action</span>
        </div>
        <div class="kpi-value" style="font-size:1.15rem;">
            {{ $screening->risk_level === 'Low Risk' ? 'Routine Monitoring' : 'Specialist Consult' }}
        </div>
        <div class="kpi-sub">Share report with therapist or centre</div>
    </div>
</section>

<section class="card" style="margin-bottom:1.5rem;">
    <div class="card-head">
        <div>
            <h2>Clinical Guidance & Next Steps</h2>
            <p>Based on standardized M-CHAT-R scoring thresholds.</p>
        </div>
        <div class="hero-actions no-print">
            <a href="{{ route('centre.index') }}" class="btn btn-outline">Find Special Education Centre</a>
            <a href="{{ route('appointments.index') }}" class="btn btn-primary">Book Therapy Appointment</a>
        </div>
    </div>

    <div class="insight-card {{ $screening->risk_level === 'High Risk' ? 'insight-danger' : ($screening->risk_level === 'Medium Risk' ? 'insight-warning' : 'insight-success') }}">
        <div class="insight-top">
            <strong>{{ $screening->risk_level }} ({{ $screening->total_score }} out of 20 points)</strong>
        </div>
        <p>{{ $screening->recommendation }}</p>
    </div>

    @if ($screening->developmental_notes)
        <div style="margin-top:1rem; padding:0.85rem 1rem; background:#f8fafc; border-radius:10px; border:1px solid var(--border);">
            <strong style="color:var(--navy); font-size:0.84rem;">Developmental & Caregiver Notes:</strong>
            <p style="margin:0.25rem 0 0; font-size:0.88rem; color:var(--text);">{{ $screening->developmental_notes }}</p>
        </div>
    @endif
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h2>Complete 20-Item Response Breakdown</h2>
            <p>Items marked <strong>Flagged (+1)</strong> contributed to the total M-CHAT-R risk score.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Developmental Domain</th>
                    <th>Question</th>
                    <th>Parent Answer</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($questions as $number => $q)
                    @php
                        $row = $answersByQuestion->get($number);
                        $ans = strtolower((string) ($row?->answer ?? ''));
                        $isFlagged = (bool) ($row?->risk_response ?? false);
                    @endphp
                    <tr>
                        <td><strong>Q{{ $number }}</strong></td>
                        <td><span class="badge badge-info">{{ $q['domain'] }}</span></td>
                        <td>{{ $q['text'] }}</td>
                        <td><strong>{{ strtoupper($ans) }}</strong></td>
                        <td>
                            @if ($isFlagged)
                                <span class="badge badge-danger">Flagged (+1)</span>
                            @else
                                <span class="badge badge-success">Typical (0)</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection