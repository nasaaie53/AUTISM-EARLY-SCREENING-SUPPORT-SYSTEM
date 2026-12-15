<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AutismCare Child Report — {{ $child['name'] }} ({{ $child['code'] }})</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: Arial, sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 1rem;
            line-height: 1.45;
            background: #ffffff;
        }

        /* Kunci lebar mengikut saiz cetak A4 supaya Chart.js tidak melimpah keluar margin */
        .pdf-page {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }

        .no-print {
            margin-bottom: 1rem;
            display: flex;
            gap: 0.6rem;
        }

        .btn-print {
            background: #0e82fd;
            color: #fff;
            border: none;
            padding: 0.6rem 1.15rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
        }

        .pdf-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            border-bottom: 2.5px solid #0e82fd;
            padding-bottom: 0.75rem;
            margin-bottom: 1rem;
        }

        .pdf-header h1 {
            margin: 0;
            font-size: 1.25rem;
            color: #012047;
        }

        .meta {
            font-size: 0.78rem;
            color: #475569;
            margin-top: 0.2rem;
        }

        .kpi-grid-4 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .kpi-box {
            min-width: 0;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #0e82fd;
            border-radius: 8px;
            padding: 0.75rem;
            background: #f8fafc;
        }

        .kpi-box.accent-teal { border-left-color: #0d9488; }
        .kpi-box.accent-indigo { border-left-color: #4f46e5; }
        .kpi-box.accent-amber { border-left-color: #f59e0b; }

        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.4rem;
        }

        .kpi-label {
            font-size: 0.76rem;
            font-weight: 700;
            color: #475569;
        }

        .kpi-val {
            font-size: 1.2rem;
            font-weight: 800;
            color: #012047;
            margin: 0.3rem 0 0.15rem;
        }

        .kpi-sub {
            font-size: 0.74rem;
            color: #64748b;
        }

        /* Grid ketat dengan minmax(0, ...) supaya kolum kanan tidak ditolak keluar */
        .charts-row {
            display: grid;
            grid-template-columns: minmax(0, 1.28fr) minmax(0, 1fr);
            gap: 0.8rem;
            margin-bottom: 1rem;
            width: 100%;
        }

        .box {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0.85rem;
            background: #ffffff;
            break-inside: avoid;
            margin-bottom: 0.9rem;
        }

        .box h2 {
            margin: 0 0 0.2rem;
            font-size: 0.94rem;
            color: #012047;
        }

        .box p {
            margin: 0 0 0.6rem;
            font-size: 0.74rem;
            color: #64748b;
        }

        .chart-wrap {
            position: relative;
            height: 215px;
            width: 100%;
            max-width: 100%;
        }

        .chart-wrap canvas {
            max-width: 100% !important;
            max-height: 100% !important;
        }

        .badge {
            display: inline-block;
            padding: 0.16rem 0.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-info { background: #e0f2fe; color: #0369a1; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-secondary { background: #e2e8f0; color: #334155; }

        .activity-item {
            display: flex;
            justify-content: space-between;
            gap: 0.8rem;
            padding: 0.6rem 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
            margin-bottom: 0.45rem;
        }

        .activity-title {
            font-weight: 700;
            font-size: 0.82rem;
            margin-left: 0.35rem;
        }

        .activity-desc {
            margin: 0.2rem 0 0;
            font-size: 0.76rem;
            color: #475569;
        }

        .activity-date {
            font-size: 0.72rem;
            color: #64748b;
            white-space: nowrap;
        }

        .comment-note {
            padding: 0.65rem 0.8rem;
            background: #eff6ff;
            border-left: 4px solid #0e82fd;
            border-radius: 6px;
            font-size: 0.82rem;
            color: #1e293b;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .pdf-page { max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="pdf-page">
        <div class="no-print">
            <button class="btn-print" onclick="window.print()">Download / Save Child Report as PDF</button>
        </div>

        <div class="pdf-header">
            <div>
                <h1>AutismCare Portal — Child Progress &amp; Screening Report</h1>
                <div class="meta">Child: <strong>{{ $child['name'] }}</strong> ({{ $child['child_id'] }}) • Report ID: {{ $child['code'] }}</div>
            </div>
            <div class="meta" style="text-align:right; white-space:nowrap;">
                Generated: {{ $generatedAt }}<br>
                Period: {{ strtoupper($filters['period']) }}
            </div>
        </div>

        {{-- 1. Child Information | 2. Latest Screening Result | 3. Overall Behavior Progress | 4. Next Screening --}}
        <div class="kpi-grid-4">
            @foreach ($kpis as $kpi)
                <div class="kpi-box accent-{{ $kpi['accent'] }}">
                    <div class="kpi-top">
                        <span class="kpi-label">{{ $kpi['label'] }}</span>
                        <span class="badge badge-{{ $kpi['badge_type'] }}">{{ $kpi['badge'] }}</span>
                    </div>
                    <div class="kpi-val">{{ $kpi['value'] }}</div>
                    <div class="kpi-sub">{{ $kpi['subtext'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- 5. Graph Screening & Behavior Trend Over Time (2 Lines) & 6. Risk Level Distribution --}}
        <div class="charts-row">
            <div class="box" style="margin-bottom:0;">
                <h2>Screening &amp; Behavior Trend Over Time</h2>
                <p>Combined behavior progress trend and screening score trend</p>
                <div class="chart-wrap">
                    <canvas id="pdfChildTwoLineChart"></canvas>
                </div>
            </div>

            <div class="box" style="margin-bottom:0;">
                <h2>Risk Level Distribution (%)</h2>
                <p>Proportion of Low, Moderate, and High Risk results</p>
                <div class="chart-wrap">
                    <canvas id="pdfChildRiskPieChart"></canvas>
                </div>
            </div>
        </div>

        {{-- NGO Review Comment --}}
        <div class="box">
            <h2>NGO Review Comment</h2>
            <div class="comment-note">
                {{ $child['comment'] }}
            </div>
        </div>

        {{-- 7. Recent Activity --}}
        <div class="box">
            <h2>Recent Activity</h2>
            @foreach ($recentActivities as $activity)
                <div class="activity-item">
                    <div>
                        <span class="badge badge-{{ $activity['badge_type'] }}">{{ $activity['type'] }}</span>
                        <span class="activity-title">{{ $activity['title'] }}</span>
                        <p class="activity-desc">{{ $activity['description'] }}</p>
                    </div>
                    <div class="activity-date">{{ $activity['date'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script>
        Chart.register(ChartDataLabels);
        const childCharts = @json($charts);

        const trendChart = new Chart(document.getElementById('pdfChildTwoLineChart'), {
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
                        borderWidth: 2.5,
                        pointRadius: 3
                    },
                    {
                        label: 'Screening Trend (%)',
                        data: childCharts.behaviorAndScreeningTrend.screening,
                        borderColor: '#0d9488',
                        backgroundColor: 'rgba(13, 148, 136, 0.08)',
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2.5,
                        borderDash: [5, 4],
                        pointRadius: 3
                    }
                ]
            },
            options: {
                animation: false,
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { boxWidth: 12, font: { size: 10 } }
                    },
                    datalabels: { display: false }
                },
                scales: {
                    x: { ticks: { font: { size: 10 } } },
                    y: { beginAtZero: false, min: 35, max: 100, ticks: { font: { size: 10 } } }
                }
            }
        });

        const riskPieChart = new Chart(document.getElementById('pdfChildRiskPieChart'), {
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
                animation: false,
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: 4 },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, padding: 8, font: { size: 10 } }
                    },
                    datalabels: {
                        color: '#ffffff',
                        font: { weight: 'bold', size: 11 },
                        formatter: (value, ctx) => {
                            const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            if (!total || value === 0) return '';
                            return ((value / total) * 100).toFixed(1) + '%';
                        }
                    }
                }
            }
        });

        window.addEventListener('beforeprint', () => {
            trendChart.resize();
            riskPieChart.resize();
        });

        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 600);
        });
    </script>
</body>
</html>