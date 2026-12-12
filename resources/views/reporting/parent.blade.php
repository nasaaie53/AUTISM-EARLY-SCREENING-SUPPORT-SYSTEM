@extends('layouts.app')

@section('title', 'Parent Analytics Dashboard — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">Parent / Caregiver Interface • Single-Child Access</span>
        <h1>{{ $child['name'] }}'s Progress Dashboard</h1>
        <p>
            Track your child's screening milestones, behavioral progress, therapy attendance, and specialist remarks in one private view.
        </p>
    </div>
    <div class="hero-actions">
        <form method="GET" action="{{ route('reporting.parent') }}" class="inline-period-form">
            <select name="period" onchange="this.form.submit()" aria-label="Select Time Period">
                <option value="1m" @selected($filters['period'] === '1m')>Last 1 Month</option>
                <option value="3m" @selected($filters['period'] === '3m')>Last 3 Months</option>
                <option value="6m" @selected($filters['period'] === '6m')>Last 6 Months</option>
                <option value="1y" @selected($filters['period'] === '1y')>Last 12 Months</option>
            </select>
        </form>
        <button type="button" class="btn btn-outline" onclick="window.print()">Print Child Summary</button>
    </div>
</section>

{{-- Child Profile Strip --}}
<section class="card child-profile-card">
    <div class="child-avatar">AH</div>
    <div class="child-meta-grid">
        <div>
            <span class="meta-label">Child Profile</span>
            <strong>{{ $child['name'] }} ({{ $child['age'] }})</strong>
            <span class="meta-sub">ID: {{ $child['child_id'] }}</span>
        </div>
        <div>
            <span class="meta-label">Parent / Caregiver</span>
            <strong>{{ $child['caregiver'] }}</strong>
            <span class="meta-sub">{{ $child['support_level'] }}</span>
        </div>
        <div>
            <span class="meta-label">Assigned Centre &amp; Therapist</span>
            <strong>{{ $child['centre'] }}</strong>
            <span class="meta-sub">{{ $child['therapist'] }}</span>
        </div>
    </div>
</section>

{{-- KPI Cards (Own Child Only) --}}
<section class="kpi-grid">
    @foreach ($kpis as $kpi)
        <article class="kpi-card accent-{{ $kpi['accent'] }}">
            <div class="kpi-top">
                <span class="kpi-label">{{ $kpi['label'] }}</span>
                <span class="kpi-trend {{ $kpi['trend'] }}">{{ $kpi['change'] }}</span>
            </div>
            <div class="kpi-value">{{ $kpi['value'] }}</div>
            <div class="kpi-sub">{{ $kpi['subtext'] }}</div>
        </article>
    @endforeach
</section>

{{-- Child Charts --}}
<section class="charts-grid">
    <article class="card">
        <div class="card-head">
            <div>
                <h2>Behavior &amp; Communication Progress</h2>
                <p>Personal monthly score trajectory for {{ $child['name'] }}</p>
            </div>
        </div>
        <div class="chart-box">
            <canvas id="parentProgressChart"></canvas>
        </div>
    </article>

    <article class="card">
        <div class="card-head">
            <div>
                <h2>Developmental Skill Domains</h2>
                <p>Latest assessment scores across 5 key domains</p>
            </div>
        </div>
        <div class="chart-box">
            <canvas id="parentSkillChart"></canvas>
        </div>
    </article>
</section>

{{-- Own Child Recent Reports --}}
<section class="card" style="margin-bottom: 1.5rem;">
    <div class="card-head">
        <div>
            <h2>{{ $child['name'] }}'s Assessment &amp; Therapy Records</h2>
            <p>Only records linked to your child's profile are displayed here.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Report Code</th>
                    <th>Module</th>
                    <th>Date</th>
                    <th>Score / Metric</th>
                    <th>Status</th>
                    <th>Summary</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $row)
                    <tr>
                        <td><strong>{{ $row['code'] }}</strong></td>
                        <td>{{ $row['module'] }}</td>
                        <td>{{ $row['date'] }}</td>
                        <td><strong>{{ $row['score'] }}</strong></td>
                        <td><span class="badge badge-{{ $row['status_type'] }}">{{ $row['status'] }}</span></td>
                        <td>{{ $row['summary'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- NGO Remarks Shared With Parent (Read-Only) --}}
<section class="card">
    <div class="card-head">
        <div>
            <h2>NGO Specialist Notes for {{ $child['name'] }}</h2>
            <p>Read-only feedback logged by NGO coordinators on your child's reports.</p>
        </div>
    </div>

    @if ($ngoRemarks->isEmpty())
        <div class="empty-comment-box">
            No NGO remarks have been added for {{ $child['name'] }} yet. Comments added by the NGO in the Export Report section for Aiman Hakim will appear here automatically.
        </div>
    @else
        <div class="comment-list">
            @foreach ($ngoRemarks as $remark)
                <article class="comment-item">
                    <div class="comment-head">
                        <div>
                            <span class="badge badge-info">{{ $remark->category }}</span>
                            <strong>{{ $remark->author_name }}</strong>
                            <span class="comment-ref">• {{ $remark->report_code }}</span>
                        </div>
                        <span class="comment-date">{{ $remark->updated_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <p class="comment-body">{{ $remark->comment }}</p>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection

@push('scripts')
<div id="parent-chart-data" data-charts="{{ json_encode($charts) }}" hidden></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const parentCharts = JSON.parse(document.getElementById('parent-chart-data').dataset.charts);

    new Chart(document.getElementById('parentProgressChart'), {
        type: 'line',
        data: {
            labels: parentCharts.childProgress.labels,
            datasets: [
                {
                    label: 'Behavior Score (%)',
                    data: parentCharts.childProgress.behavior,
                    borderColor: '#0e82fd',
                    backgroundColor: 'rgba(14, 130, 253, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3
                },
                {
                    label: 'Communication Score (%)',
                    data: parentCharts.childProgress.communication,
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.08)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { min: 40, max: 100 }
            }
        }
    });

    new Chart(document.getElementById('parentSkillChart'), {
        type: 'radar',
        data: {
            labels: parentCharts.skillDomains.labels,
            datasets: [{
                label: 'Current Score',
                data: parentCharts.skillDomains.values,
                backgroundColor: 'rgba(14, 130, 253, 0.18)',
                borderColor: '#0e82fd',
                pointBackgroundColor: '#012047',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: { min: 0, max: 100, ticks: { stepSize: 20 } }
            }
        }
    });
</script>
@endpush