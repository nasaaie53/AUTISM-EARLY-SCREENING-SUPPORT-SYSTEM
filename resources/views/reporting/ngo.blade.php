@extends('layouts.app')

@section('title', 'NGO Analytics & Behavior Trend — AutismCare Portal')

@section('content')
<section class="hero-banner hero-ngo">
    <div>
        <span class="hero-tag">NGO Interface • All-Children Monitoring</span>
        <h1>NGO Analytics &amp; Behavior Trend Dashboard</h1>
        <p>
            Monitor progress across all registered children, analyze longitudinal behavior patterns, and generate annotated reports with NGO case comments.
        </p>
    </div>
    <div class="hero-actions">
        <a class="btn btn-primary" href="{{ route('reporting.ngo.export', request()->query()) }}">
            Export Report &amp; Comments ({{ $commentsCount }})
        </a>
        <a class="btn btn-outline" href="{{ route('reporting.ngo.csv', request()->query()) }}">
            Quick CSV Download
        </a>
    </div>
</section>

{{-- Filter Bar --}}
<section class="filter-card">
    <form method="GET" action="{{ route('reporting.ngo') }}" class="filter-form">
        <div class="field">
            <label for="search">Search Child / Report Code</label>
            <input id="search" type="text" name="search" value="{{ $filters['search'] }}" placeholder="e.g. Aiman, Nurul Iman, RPT-2026-002...">
        </div>
        <div class="field">
            <label for="period">Time Period</label>
            <select id="period" name="period">
                <option value="1m" @selected($filters['period'] === '1m')>Last 1 Month</option>
                <option value="3m" @selected($filters['period'] === '3m')>Last 3 Months</option>
                <option value="6m" @selected($filters['period'] === '6m')>Last 6 Months</option>
                <option value="1y" @selected($filters['period'] === '1y')>Last 12 Months</option>
            </select>
        </div>
        <div class="field">
            <label for="category">Module Filter</label>
            <select id="category" name="category">
                <option value="all" @selected($filters['category'] === 'all')>All Modules</option>
                <option value="screening" @selected($filters['category'] === 'screening')>Screening</option>
                <option value="behavior" @selected($filters['category'] === 'behavior')>Behavior Monitoring</option>
                <option value="education" @selected($filters['category'] === 'education')>Special Education Centre</option>
                <option value="appointment" @selected($filters['category'] === 'appointment')>Appointment Scheduling</option>
            </select>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Apply Filter</button>
            <a href="{{ route('reporting.ngo') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>
</section>

{{-- All-Children KPI Cards --}}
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

{{-- Dedicated Section: Analyze Behavior Trend --}}
<section class="section-block">
    <div class="section-heading">
        <div>
            <h2>Analyze Behavior Trend (All Children)</h2>
            <p>Track positive interaction growth, sensory distress frequency, and top behavioral trigger categories.</p>
        </div>
        <span class="badge badge-info">Live NGO Behavior Analytics</span>
    </div>

    <div class="insight-grid">
        @foreach ($trendInsights as $insight)
            <article class="insight-card insight-{{ $insight['tone'] }}">
                <div class="insight-top">
                    <strong>{{ $insight['title'] }}</strong>
                    <span class="badge badge-{{ $insight['tone'] }}">{{ $insight['metric'] }}</span>
                </div>
                <p>{{ $insight['detail'] }}</p>
            </article>
        @endforeach
    </div>

    <div class="charts-grid">
        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Behavior Score vs. Screening Activity Trend</h2>
                    <p>Average cohort behavior index (%) alongside completed screenings</p>
                </div>
            </div>
            <div class="chart-box">
                <canvas id="ngoProgressChart"></canvas>
            </div>
        </article>

        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Risk Level Distribution</h2>
                    <p>Proportion of children by current intervention risk tier</p>
                </div>
            </div>
            <div class="chart-box">
                <canvas id="ngoRiskChart"></canvas>
            </div>
        </article>
    </div>

    <div class="charts-grid equal-grid">
        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Positive Interactions vs. Sensory Incidents</h2>
                    <p>Behavioral shift logged across all NGO-affiliated centres</p>
                </div>
            </div>
            <div class="chart-box compact">
                <canvas id="ngoBehaviorShiftChart"></canvas>
            </div>
        </article>

        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Top Behavior Trigger Domains</h2>
                    <p>Recorded alert frequency by behavioral challenge category</p>
                </div>
            </div>
            <div class="chart-box compact">
                <canvas id="ngoTriggerDomainsChart"></canvas>
            </div>
        </article>
    </div>
</section>

{{-- All Children Reports Table --}}
<section class="card">
    <div class="card-head">
        <div>
            <h2>All Children Reports Overview</h2>
            <p>Showing {{ count($reports) }} matching child report(s) across all modules.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('reporting.ngo.export', request()->query()) }}">
            Open Export &amp; Add Comment
        </a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Report Code</th>
                    <th>Child Name</th>
                    <th>Module</th>
                    <th>Date</th>
                    <th>Score / Metric</th>
                    <th>Status</th>
                    <th>Summary</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $row)
                    <tr>
                        <td><strong>{{ $row['code'] }}</strong></td>
                        <td>{{ $row['child_name'] }}</td>
                        <td>{{ $row['module'] }}</td>
                        <td>{{ $row['date'] }}</td>
                        <td><strong>{{ $row['score'] }}</strong></td>
                        <td><span class="badge badge-{{ $row['status_type'] }}">{{ $row['status'] }}</span></td>
                        <td>{{ $row['summary'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding: 2rem; color: var(--muted);">
                            No child reports matched your current filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<div id="ngo-chart-data" data-charts="{{ json_encode($charts) }}" hidden></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ngoCharts = JSON.parse(document.getElementById('ngo-chart-data').dataset.charts);

    new Chart(document.getElementById('ngoProgressChart'), {
        type: 'line',
        data: {
            labels: ngoCharts.progress.labels,
            datasets: [
                {
                    label: 'Avg Behavior Score (%)',
                    data: ngoCharts.progress.behavior,
                    borderColor: '#0e82fd',
                    backgroundColor: 'rgba(14, 130, 253, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3
                },
                {
                    label: 'Completed Screenings',
                    data: ngoCharts.progress.screening,
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.08)',
                    tension: 0.35,
                    borderWidth: 2.5,
                    borderDash: [5, 5]
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('ngoRiskChart'), {
        type: 'doughnut',
        data: {
            labels: ngoCharts.riskDistribution.labels,
            datasets: [{
                data: ngoCharts.riskDistribution.values,
                backgroundColor: ['#0d9488', '#f59e0b', '#dc2626'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%'
        }
    });

    new Chart(document.getElementById('ngoBehaviorShiftChart'), {
        type: 'bar',
        data: {
            labels: ngoCharts.behaviorTriggers.labels,
            datasets: [
                {
                    label: 'Positive Interactions',
                    data: ngoCharts.behaviorTriggers.positiveInteractions,
                    backgroundColor: '#0e82fd',
                    borderRadius: 6
                },
                {
                    label: 'Sensory Incidents',
                    data: ngoCharts.behaviorTriggers.sensoryIncidents,
                    backgroundColor: '#f59e0b',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('ngoTriggerDomainsChart'), {
        type: 'bar',
        data: {
            labels: ngoCharts.behaviorDomains.labels,
            datasets: [{
                label: 'Logged Incidents',
                data: ngoCharts.behaviorDomains.values,
                backgroundColor: ['#012047', '#0e82fd', '#0d9488', '#4f46e5', '#d97706'],
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush