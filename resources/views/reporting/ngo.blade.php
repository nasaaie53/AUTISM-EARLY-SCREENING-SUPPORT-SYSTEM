@extends('layouts.app')

@section('title', 'NGO Reporting & Analytics — AutismCare Portal')

@section('content')
@php
    $isChildSearchView = !empty($filters['search']) && $selectedChildDashboard !== null;
@endphp

<section class="hero-banner hero-ngo">
    <div>
        <span class="hero-tag">
            {{ $isChildSearchView ? 'NGO Interface • Child Profile View (Aligned with Parent)' : 'NGO Interface • Screening & Risk Analytics' }}
        </span>
        <h1>
            {{ $isChildSearchView ? $selectedChildDashboard['child']['name'] . ' — Child Analytics' : 'NGO Reporting & Analytics Dashboard' }}
        </h1>
        <p>
            @if ($isChildSearchView)
                Viewing aligned child analytics for {{ $selectedChildDashboard['child']['name'] }} ({{ $selectedChildDashboard['child']['code'] }}). Create, edit, or delete comments below to notify the parent.
            @else
                Monitor nationwide screening activities, track high-risk alerts across Malaysia, open individual child reports, and extract general or child reports to PDF/CSV.
            @endif
        </p>
    </div>
    <div class="hero-actions">
        @if ($isChildSearchView)
            <a class="btn btn-primary"
               href="{{ route('reporting.ngo.pdf', ['report' => $selectedChildDashboard['child']['code'], 'period' => $filters['period']]) }}"
               target="_blank">
                Extract Child Report (PDF)
            </a>
            <a class="btn btn-outline"
               href="{{ route('reporting.ngo.csv', ['report' => $selectedChildDashboard['child']['code']]) }}">
                Extract Child CSV
            </a>
            <a class="btn btn-outline" href="{{ route('reporting.ngo') }}">
                Back to NGO Overview
            </a>
        @else
            <a class="btn btn-primary" href="{{ route('reporting.ngo.pdf', request()->query()) }}" target="_blank">
                Extract General Report (PDF)
            </a>
            <a class="btn btn-outline" href="{{ route('reporting.ngo.csv', request()->query()) }}">
                Extract to CSV
            </a>
        @endif
    </div>
</section>

@if (session('success'))
    <div class="alert-success-banner">
        {{ session('success') }}
    </div>
@endif

{{-- Search Children & Filter Bar --}}
<section class="filter-card">
    <form method="GET" action="{{ route('reporting.ngo') }}" class="filter-form">
        <div class="field">
            <label for="search">Search Children</label>
            <input id="search" type="text" name="search" value="{{ $filters['search'] }}" placeholder="Enter child name (e.g. Daniel Tan, Aiman Hakim)...">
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
            <label for="risk">Risk Level</label>
            <select id="risk" name="risk">
                <option value="all" @selected($filters['risk'] === 'all')>All Risk Levels</option>
                <option value="low" @selected($filters['risk'] === 'low')>Low Risk</option>
                <option value="moderate" @selected($filters['risk'] === 'moderate')>Moderate Risk</option>
                <option value="high" @selected($filters['risk'] === 'high')>High Risk</option>
            </select>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('reporting.ngo') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>
</section>

@if ($isChildSearchView)
    {{-- ===================================================================== --}}
    {{-- ALIGNED CHILD VIEW (Dibuka melalui butang Open atau Search)           --}}
    {{-- ===================================================================== --}}
    <section class="kpi-grid">
        @foreach ($selectedChildDashboard['kpis'] as $kpi)
            <article class="kpi-card accent-{{ $kpi['accent'] }}">
                <div class="kpi-top">
                    <span class="kpi-label">{{ $kpi['label'] }}</span>
                    <span class="badge badge-{{ $kpi['badge_type'] }}">{{ $kpi['badge'] }}</span>
                </div>
                <div class="kpi-value">{{ $kpi['value'] }}</div>
                <div class="kpi-sub">{{ $kpi['subtext'] }}</div>
            </article>
        @endforeach
    </section>

    <section class="charts-grid">
        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Screening &amp; Behavior Trend Over Time</h2>
                    <p>Compare {{ $selectedChildDashboard['child']['name'] }}’s behavior progress and screening trend</p>
                </div>
                <span class="badge badge-info">2-Line Comparison</span>
            </div>
            <div class="chart-box">
                <canvas id="ngoChildBehaviorScreeningChart"></canvas>
            </div>
        </article>

        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Risk Level Distribution</h2>
                    <p>Proportion (%) of Low, Moderate, and High Risk screening history</p>
                </div>
            </div>
            <div class="chart-box">
                <canvas id="ngoChildRiskPieChart"></canvas>
            </div>
        </article>
    </section>

    {{-- Recent Activity --}}
    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card-head">
            <div>
                <h2>Recent Activity</h2>
                <p>Latest screenings, reports, and behavior records for {{ $selectedChildDashboard['child']['name'] }}.</p>
            </div>
        </div>
        <div class="activity-list">
            @foreach ($selectedChildDashboard['recentActivities'] as $activity)
                <div class="activity-item">
                    <div class="activity-main">
                        <div class="activity-header">
                            <span class="badge badge-{{ $activity['badge_type'] }}">{{ $activity['type'] }}</span>
                            <strong>{{ $activity['title'] }}</strong>
                        </div>
                        <p class="activity-desc">{{ $activity['description'] }}</p>
                    </div>
                    <span class="activity-date">{{ $activity['date'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kotak Create Comment + Senarai Komen dengan Edit & Delete --}}
    <section class="card" id="ngo-comment-section">
        <div class="card-head">
            <div>
                <h2>{{ isset($editingComment) && $editingComment ? 'Edit Comment' : 'Create Comment' }}</h2>
                <p>
                    Comments created here will appear on the Parent Interface for
                    <strong>{{ $selectedChildDashboard['child']['name'] }}</strong>.
                </p>
            </div>
            @if (isset($editingComment) && $editingComment)
                <span class="badge badge-warning">Edit Mode</span>
            @endif
        </div>

        <form method="POST"
              action="{{ isset($editingComment) && $editingComment
                  ? route('reporting.ngo.comments.update', ['reportComment' => $editingComment->id, 'search' => $selectedChildDashboard['child']['name'], 'period' => $filters['period']])
                  : route('reporting.ngo.comments.store', ['search' => $selectedChildDashboard['child']['name'], 'period' => $filters['period']]) }}"
              style="display:flex; flex-direction:column; gap:0.75rem;">
            @csrf
            @if (isset($editingComment) && $editingComment)
                @method('PUT')
            @endif

            <input type="hidden" name="report_code" value="{{ $selectedChildDashboard['child']['code'] }}">
            <input type="hidden" name="child_name" value="{{ $selectedChildDashboard['child']['name'] }}">

            <textarea name="comment"
                      rows="3"
                      placeholder="Write comment for parent..."
                      style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:8px; font-family:inherit; font-size:0.95rem;"
                      required>{{ old('comment', $editingComment->comment ?? '') }}</textarea>

            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    {{ isset($editingComment) && $editingComment ? 'Update Comment' : 'Create Comment' }}
                </button>
                @if (isset($editingComment) && $editingComment)
                    <a href="{{ route('reporting.ngo', ['search' => $selectedChildDashboard['child']['name'], 'period' => $filters['period']]) }}"
                       class="btn btn-outline">
                        Cancel Edit
                    </a>
                @endif
            </div>
        </form>

        {{-- Senarai Komen NGO + Butang Edit & Delete --}}
        <div style="margin-top: 1.5rem; border-top: 1px solid #e2e8f0; padding-top: 1.25rem;">
            <h3 style="margin-bottom: 0.75rem; font-size: 1rem;">
                Saved Comments ({{ isset($childComments) ? $childComments->count() : 0 }})
            </h3>

            @if (!isset($childComments) || $childComments->isEmpty())
                <p style="color: var(--muted); font-size: 0.92rem;">
                    No comments yet for {{ $selectedChildDashboard['child']['name'] }}. Write your first comment above.
                </p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach ($childComments as $item)
                        <div style="padding: 0.9rem 1rem; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                                <strong>{{ $item->author_name }}</strong>
                                <span style="font-size:0.8rem; color: var(--muted);">{{ $item->updated_at->format('d M Y, h:i A') }}</span>
                            </div>

                            <p style="margin: 0 0 0.75rem 0; color: #1e293b;">{{ $item->comment }}</p>

                            <div style="display:flex; gap:0.5rem; align-items:center;">
                                <a href="{{ route('reporting.ngo', ['search' => $selectedChildDashboard['child']['name'], 'period' => $filters['period'], 'edit' => $item->id]) }}#ngo-comment-section"
                                   class="btn-sm btn-outline">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('reporting.ngo.comments.destroy', ['reportComment' => $item->id, 'search' => $selectedChildDashboard['child']['name'], 'period' => $filters['period']]) }}"
                                      onsubmit="return confirm('Delete this comment?');"
                                      style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-sm"
                                            style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; cursor:pointer;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@else
    {{-- ===================================================================== --}}
    {{-- GENERAL NGO OVERVIEW                                                  --}}
    {{-- ===================================================================== --}}

    {{-- 1. Total Children | 2. Screenings Conducted | 3. At-Risk Cases --}}
    <section class="kpi-grid kpi-grid-3">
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

    {{-- Screening Trend & Risk Level Overview --}}
    <section class="charts-grid">
        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Screening Trend</h2>
                    <p>Screening statistics conducted over time across monitored children</p>
                </div>
                <span class="badge badge-info">Activity Over Time</span>
            </div>
            <div class="chart-box">
                <canvas id="ngoScreeningTrendChart"></canvas>
            </div>
        </article>

        <article class="card">
            <div class="card-head">
                <div>
                    <h2>Risk Level Overview</h2>
                    <p>Percentage (%) distribution of children by screening risk level</p>
                </div>
            </div>
            <div class="chart-box">
                <canvas id="ngoRiskOverviewChart"></canvas>
            </div>
        </article>
    </section>

    {{-- Peta Malaysia High-Risk Alert + Percentage --}}
    <section class="card" style="margin-bottom: 1.5rem;">
        <div class="card-head">
            <div>
                <h2>Malaysia High-Risk Alert Map</h2>
                <p>Geographic alert overview highlighting states with High-Risk screening cases and their percentage share.</p>
            </div>
            <span class="badge badge-danger">Red Alert • High Risk</span>
        </div>

        @include('reporting.partials.malaysia-map', ['malaysiaHighRisk' => $malaysiaHighRisk])
    </section>

    {{-- Recent Reports Table (Kolum Action ditukar ke Open) --}}
    <section class="card">
        <div class="card-head">
            <div>
                <h2>Recent Reports</h2>
                <p>Showing {{ count($reports) }} matching report(s). Click Open to view the child profile and manage comments.</p>
            </div>
            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                <a class="btn btn-primary" href="{{ route('reporting.ngo.pdf', request()->query()) }}" target="_blank">
                    Extract General PDF
                </a>
                <a class="btn btn-outline" href="{{ route('reporting.ngo.csv', request()->query()) }}">
                    Extract All CSV
                </a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Child Name</th>
                        <th>Risk Level</th>
                        <th>Date</th>
                        <th>Comment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $row)
                        <tr>
                            <td><strong>{{ $row['code'] }}</strong></td>
                            <td>
                                <a href="{{ route('reporting.ngo', ['search' => $row['child_name'], 'period' => $filters['period']]) }}"
                                   class="child-link">
                                    <strong>{{ $row['child_name'] }}</strong>
                                </a>
                                <div style="font-size:0.8rem; color:var(--muted);">{{ $row['age'] }} • {{ $row['state'] ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $row['risk_type'] }}">{{ $row['risk_level'] }}</span>
                            </td>
                            <td>{{ $row['date'] }}</td>
                            <td style="min-width: 220px;">
                                <div class="report-comment-text">
                                    {{ $row['comment'] }}
                                </div>
                            </td>
                            <td>
                                <a class="btn-sm btn-primary"
                                   href="{{ route('reporting.ngo', ['search' => $row['child_name'], 'period' => $filters['period']]) }}">
                                    Open
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 2rem; color: var(--muted);">
                                No child reports found matching "{{ $filters['search'] }}".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    Chart.register(ChartDataLabels);

    @if ($isChildSearchView)
        const childCharts = @json($selectedChildDashboard['charts']);

        new Chart(document.getElementById('ngoChildBehaviorScreeningChart'), {
            type: 'line',
            data: {
                labels: childCharts.behaviorAndScreeningTrend.labels,
                datasets: [
                    {
                        label: 'Behavior Trend (%)',
                        data: childCharts.behaviorAndScreeningTrend.behavior,
                        borderColor: '#0e82fd',
                        backgroundColor: 'rgba(14, 130, 253, 0.14)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3,
                        pointRadius: 4
                    },
                    {
                        label: 'Screening Trend (%)',
                        data: childCharts.behaviorAndScreeningTrend.screening,
                        borderColor: '#0d9488',
                        backgroundColor: 'rgba(13, 148, 136, 0.08)',
                        fill: false,
                        tension: 0.35,
                        borderWidth: 3,
                        borderDash: [6, 4],
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { datalabels: { display: false } },
                scales: { y: { beginAtZero: false, min: 35, max: 100 } }
            }
        });

        new Chart(document.getElementById('ngoChildRiskPieChart'), {
            type: 'pie',
            data: {
                labels: childCharts.riskDistribution.labels,
                datasets: [{
                    data: childCharts.riskDistribution.values,
                    backgroundColor: ['#0d9488', '#f59e0b', '#dc2626'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    datalabels: {
                        color: '#ffffff',
                        font: { weight: 'bold', size: 13 },
                        formatter: (value, ctx) => {
                            const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            if (!total || value === 0) return '';
                            return ((value / total) * 100).toFixed(1) + '%';
                        }
                    }
                }
            }
        });
    @else
        const ngoCharts = @json($charts);

        new Chart(document.getElementById('ngoScreeningTrendChart'), {
            type: 'line',
            data: {
                labels: ngoCharts.screeningTrend.labels,
                datasets: [{
                    label: 'Screenings Conducted',
                    data: ngoCharts.screeningTrend.values,
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.14)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { datalabels: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        new Chart(document.getElementById('ngoRiskOverviewChart'), {
            type: 'pie',
            data: {
                labels: ngoCharts.riskOverview.labels,
                datasets: [{
                    data: ngoCharts.riskOverview.values,
                    backgroundColor: ['#0d9488', '#f59e0b', '#dc2626'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    datalabels: {
                        color: '#ffffff',
                        font: { weight: 'bold', size: 13 },
                        formatter: (value, ctx) => {
                            const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            if (!total || value === 0) return '';
                            return ((value / total) * 100).toFixed(1) + '%';
                        }
                    }
                }
            }
        });
    @endif
</script>
@endpush