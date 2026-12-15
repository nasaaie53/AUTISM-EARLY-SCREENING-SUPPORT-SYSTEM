@extends('layouts.app')

@section('title', 'Parent Reporting & Analytics — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">Parent / Caregiver Interface • Child Monitoring</span>
        <h1>Child Reporting &amp; Analytics</h1>
        <p>
            Monitor {{ $child['name'] }}’s screening results, behavioral trends, and recent progress updates in one place.
        </p>
    </div>
    <div class="hero-actions">
        <form method="GET" action="{{ route('reporting.parent') }}" class="inline-period-form">
            <select name="period" onchange="this.form.submit()" class="period-select" aria-label="Select Time Period">
                <option value="1m" @selected($filters['period'] === '1m')>Last 1 Month</option>
                <option value="3m" @selected($filters['period'] === '3m')>Last 3 Months</option>
                <option value="6m" @selected($filters['period'] === '6m')>Last 6 Months</option>
                <option value="1y" @selected($filters['period'] === '1y')>Last 12 Months</option>
            </select>
        </form>
        <a class="btn btn-primary" href="{{ route('reporting.ngo.pdf', ['report' => $child['code'], 'period' => $filters['period']]) }}" target="_blank">
            Extract Child Report (PDF)
        </a>
    </div>
</section>

@if (session('success'))
    <div class="alert-success-banner">
        {{ session('success') }}
    </div>
@endif

{{-- 1. Child Information | 2. Latest Screening Result | 3. Overall Behavior Progress | 4. Next Screening --}}
<section class="kpi-grid">
    @foreach ($kpis as $kpi)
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

{{-- 5. Screening & Behavior Trend Over Time (2 Lines) & 6. Risk Level Distribution --}}
<section class="charts-grid">
    <article class="card">
        <div class="card-head">
            <div>
                <h2>Screening &amp; Behavior Trend Over Time</h2>
                <p>Compare recorded behavioral progress and screening scores across periods (US007)</p>
            </div>
            <span class="badge badge-info">2-Line Comparison</span>
        </div>
        <div class="chart-box">
            <canvas id="parentBehaviorScreeningChart"></canvas>
        </div>
    </article>

    <article class="card">
        <div class="card-head">
            <div>
                <h2>Risk Level Distribution</h2>
                <p>Proportion (%) of Low, Moderate, and High Risk records</p>
            </div>
        </div>
        <div class="chart-box">
            <canvas id="parentRiskDistributionChart"></canvas>
        </div>
    </article>
</section>

{{-- 7. Recent Activity --}}
<section class="card" style="margin-bottom: 1.5rem;">
    <div class="card-head">
        <div>
            <h2>Recent Activity</h2>
            <p>Latest completed screenings, viewed reports, and newly added behavior observations for {{ $child['name'] }}.</p>
        </div>
    </div>

    <div class="activity-list">
        @foreach ($recentActivities as $activity)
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

{{-- 8. Create Comment + Saved Comments (NGO & Parent) dengan Edit & Delete --}}
<section class="card" id="parent-comment-section">
    <div class="card-head">
        <div>
            <h2>{{ isset($editingComment) && $editingComment ? 'Edit Comment' : 'Create Comment' }}</h2>
            <p>
                Write a note or reply to NGO comments for <strong>{{ $child['name'] }}</strong>.
            </p>
        </div>
        @if (isset($editingComment) && $editingComment)
            <span class="badge badge-warning">Edit Mode</span>
        @else
            <span class="badge badge-info">{{ isset($ngoComments) ? $ngoComments->count() : 0 }} Comment(s)</span>
        @endif
    </div>

    <form method="POST"
          action="{{ isset($editingComment) && $editingComment
              ? route('reporting.ngo.comments.update', ['reportComment' => $editingComment->id, 'period' => $filters['period'], 'source' => 'parent'])
              : route('reporting.ngo.comments.store', ['period' => $filters['period'], 'source' => 'parent']) }}"
          style="display:flex; flex-direction:column; gap:0.75rem;">
        @csrf
        @if (isset($editingComment) && $editingComment)
            @method('PUT')
        @endif

        <input type="hidden" name="source" value="parent">
        <input type="hidden" name="report_code" value="{{ $child['code'] }}">
        <input type="hidden" name="child_name" value="{{ $child['name'] }}">

        <textarea name="comment"
                  rows="3"
                  placeholder="Write your comment or reply for NGO..."
                  style="width:100%; padding:0.75rem; border:1px solid #cbd5e1; border-radius:8px; font-family:inherit; font-size:0.95rem;"
                  required>{{ old('comment', $editingComment->comment ?? '') }}</textarea>

        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                {{ isset($editingComment) && $editingComment ? 'Update Comment' : 'Create Comment' }}
            </button>
            @if (isset($editingComment) && $editingComment)
                <a href="{{ route('reporting.parent', ['period' => $filters['period']]) }}"
                   class="btn btn-outline">
                    Cancel Edit
                </a>
            @endif
        </div>
    </form>

    {{-- Senarai Komen NGO & Parent + Butang Edit & Delete --}}
    <div style="margin-top: 1.5rem; border-top: 1px solid #e2e8f0; padding-top: 1.25rem;">
        <h3 style="margin-bottom: 0.75rem; font-size: 1rem;">
            Comments ({{ isset($ngoComments) ? $ngoComments->count() : 0 }})
        </h3>

        @if (!isset($ngoComments) || $ngoComments->isEmpty())
            <p style="color: var(--muted); font-size: 0.92rem; margin: 0;">
                No comments yet. Write your first comment above or wait for remarks from the NGO.
            </p>
        @else
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
                @foreach ($ngoComments as $item)
                    <div style="padding: 0.9rem 1rem; border: 1px solid #dbeafe; border-left: 4px solid {{ $item->category === 'Parent Note' ? '#0d9488' : '#0e82fd' }}; border-radius: 10px; background: #f8fafc;">
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; margin-bottom:0.4rem;">
                            <div>
                                <span class="badge {{ $item->category === 'Parent Note' ? 'badge-success' : 'badge-info' }}">{{ $item->category }}</span>
                                <strong style="margin-left: 0.35rem;">{{ $item->author_name }}</strong>
                            </div>
                            <span style="font-size:0.8rem; color: var(--muted);">{{ $item->updated_at->format('d M Y, h:i A') }}</span>
                        </div>

                        <p style="margin: 0 0 0.75rem 0; color: #1e293b;">{{ $item->comment }}</p>

                        <div style="display:flex; gap:0.5rem; align-items:center;">
                            <a href="{{ route('reporting.parent', ['period' => $filters['period'], 'edit' => $item->id]) }}#parent-comment-section"
                               class="btn-sm btn-outline">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('reporting.ngo.comments.destroy', ['reportComment' => $item->id, 'period' => $filters['period'], 'source' => 'parent']) }}"
                                  onsubmit="return confirm('Delete this comment?');"
                                  style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="source" value="parent">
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    Chart.register(ChartDataLabels);
    const parentCharts = @json($charts);

    new Chart(document.getElementById('parentBehaviorScreeningChart'), {
        type: 'line',
        data: {
            labels: parentCharts.behaviorAndScreeningTrend.labels,
            datasets: [
                {
                    label: 'Behavior Trend (%)',
                    data: parentCharts.behaviorAndScreeningTrend.behavior,
                    borderColor: '#0e82fd',
                    backgroundColor: 'rgba(14, 130, 253, 0.14)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointRadius: 4
                },
                {
                    label: 'Screening Trend (%)',
                    data: parentCharts.behaviorAndScreeningTrend.screening,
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
            plugins: {
                datalabels: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 35,
                    max: 100
                }
            }
        }
    });

    new Chart(document.getElementById('parentRiskDistributionChart'), {
        type: 'pie',
        data: {
            labels: parentCharts.riskDistribution.labels,
            datasets: [{
                data: parentCharts.riskDistribution.values,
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
</script>
@endpush