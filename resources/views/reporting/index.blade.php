@extends('layouts.app')

@section('title', 'Reporting & Analytics — AutismCare Portal')

@section('content')
<section class="hero-banner">
    <div>
        <span class="hero-tag">Reporting &amp; Analytics Module</span>
        <h1>Reporting &amp; Analytics Dashboard</h1>
        <p>
            Monitor early screening trends, behavioral progress, therapy session attendance, and special education outcomes in one centralized dashboard.
        </p>
    </div>
    <div class="hero-actions">
        <a class="btn btn-outline" href="{{ route('reporting.export', request()->query()) }}">
            Download CSV
        </a>
        <button class="btn btn-primary" type="button" onclick="window.print()">
            Print / Save PDF
        </button>
    </div>
</section>

<section class="filter-card">
    <form method="GET" action="{{ route('reporting.index') }}" class="filter-form">
        <div class="field">
            <label for="search">Search Reports / Child Name</label>
            <input
                id="search"
                type="text"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="e.g., Aiman, RPT-2026, M-CHAT..."
            >
        </div>

        <div class="field">
            <label for="period">Time Period</label>
            <select id="period" name="period">
                <option value="1m" @selected($filters['period'] === '1m')>Last 1 Month</option>
                <option value="3m" @selected($filters['period'] === '3m')>Last 3 Months</option>
                <option value="6m" @selected($filters['period'] === '6m')>Last 6 Months</option>
                <option value="1y" @selected($filters['period'] === '1y')>Full 1 Year</option>
            </select>
        </div>

        <div class="field">
            <label for="category">Module Category</label>
            <select id="category" name="category">
                <option value="all" @selected($filters['category'] === 'all')>All Modules</option>
                <option value="screening" @selected($filters['category'] === 'screening')>Screening</option>
                <option value="behavior" @selected($filters['category'] === 'behavior')>Behavior Monitoring</option>
                <option value="education" @selected($filters['category'] === 'education')>Special Education Centre</option>
                <option value="appointment" @selected($filters['category'] === 'appointment')>Appointment Scheduling</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Filter Data</button>
        </div>
    </form>
</section>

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

<section class="charts-grid">
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Behavior &amp; Screening Progress Trend</h2>
                <p>Comparison of average behavior score (%) and completed screenings over time</p>
            </div>
        </div>
        <div class="chart-box">
            <canvas id="progressChart"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Screening Risk Level Distribution</h2>
                <p>Case breakdown based on initial assessment outcomes</p>
            </div>
        </div>
        <div class="chart-box">
            <canvas id="riskChart"></canvas>
        </div>
    </div>
</section>

<section class="card" style="margin-bottom: 1.5rem;">
    <div class="card-head">
        <div>
            <h2>Activity Summary by Module</h2>
            <p>Total records and interactions generated across core support components</p>
        </div>
    </div>
    <div class="chart-box compact">
        <canvas id="activityChart"></canvas>
    </div>
</section>

<section class="card">
    <div class="card-head">
        <div>
            <h2>Recent Analytical Reports</h2>
            <p>Showing {{ count($reports) }} {{ \Illuminate\Support\Str::plural('record', count($reports)) }} based on current filters</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Child Name</th>
                    <th>Module</th>
                    <th>Date</th>
                    <th>Score / Metric</th>
                    <th>Status</th>
                    <th>Analytical Summary</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td><strong>{{ $report['code'] }}</strong></td>
                        <td>{{ $report['child_name'] }}</td>
                        <td>{{ $report['module'] }}</td>
                        <td>{{ $report['date'] }}</td>
                        <td><strong>{{ $report['score'] }}</strong></td>
                        <td>
                            <span class="badge badge-{{ $report['status_type'] }}">
                                {{ $report['status'] }}
                            </span>
                        </td>
                        <td>{{ $report['summary'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:2rem; color:#64748b;">
                            No report records found matching the selected filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<div id="analytics-payload" data-charts="{{ json_encode($charts) }}" hidden></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const chartData = JSON.parse(document.getElementById('analytics-payload').dataset.charts);

    // 1. Line Chart: Progress Trend
    new Chart(document.getElementById('progressChart'), {
        type: 'line',
        data: {
            labels: chartData.progress.labels,
            datasets: [
                {
                    label: 'Average Behavior Score (%)',
                    data: chartData.progress.behavior,
                    borderColor: '#0e82fd',
                    backgroundColor: 'rgba(14, 130, 253, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointRadius: 4
                },
                {
                    label: 'Completed Screenings',
                    data: chartData.progress.screening,
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.08)',
                    fill: false,
                    tension: 0.35,
                    borderWidth: 2.5,
                    borderDash: [5, 5],
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Doughnut Chart: Screening Risk Distribution
    new Chart(document.getElementById('riskChart'), {
        type: 'doughnut',
        data: {
            labels: chartData.riskDistribution.labels,
            datasets: [{
                data: chartData.riskDistribution.values,
                backgroundColor: ['#0d9488', '#f59e0b', '#ef4444'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 3. Bar Chart: Activity Summary by Module
    new Chart(document.getElementById('activityChart'), {
        type: 'bar',
        data: {
            labels: chartData.moduleActivity.labels,
            datasets: [{
                label: 'Total Records',
                data: chartData.moduleActivity.values,
                backgroundColor: ['#0e82fd', '#06b6d4', '#4f46e5', '#0d9488'],
                borderRadius: 8,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush