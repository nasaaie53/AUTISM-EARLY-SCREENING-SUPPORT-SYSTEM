<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AutismCare NGO General Report</title>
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
            line-height: 1.4;
            background: #ffffff;
        }

        /* Kunci lebar mengikut saiz cetak A4 supaya carta & peta tidak terpotong */
        .pdf-page {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }

        .no-print {
            margin-bottom: 0.9rem;
            display: flex;
            gap: 0.6rem;
        }

        .btn-print {
            background: #0e82fd;
            color: #fff;
            border: none;
            padding: 0.55rem 1.1rem;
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
            padding-bottom: 0.7rem;
            margin-bottom: 0.9rem;
        }

        .pdf-header h1 {
            margin: 0;
            font-size: 1.2rem;
            color: #012047;
        }

        .meta {
            font-size: 0.76rem;
            color: #475569;
            margin-top: 0.2rem;
        }

        .kpi-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .kpi-box {
            min-width: 0;
            border: 1px solid #cbd5e1;
            border-top: 4px solid #0e82fd;
            border-radius: 8px;
            padding: 0.7rem;
            background: #f8fafc;
        }

        .kpi-box.accent-teal { border-top-color: #0d9488; }
        .kpi-box.accent-amber { border-top-color: #dc2626; }

        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .kpi-label {
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
        }

        .kpi-change {
            font-size: 0.66rem;
            font-weight: 700;
            padding: 0.14rem 0.4rem;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0369a1;
        }

        .kpi-change.down {
            background: #fee2e2;
            color: #b91c1c;
        }

        .kpi-val {
            font-size: 1.35rem;
            font-weight: 800;
            color: #012047;
            margin: 0.28rem 0 0.15rem;
        }

        .kpi-sub {
            font-size: 0.7rem;
            color: #64748b;
        }

        /* Grid ketat dengan minmax(0, ...) supaya kolum Risk Level Overview tidak ditolak keluar */
        .charts-row {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
            gap: 0.75rem;
            margin-bottom: 0.9rem;
            width: 100%;
        }

        .box {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 0.75rem;
            background: #ffffff;
            break-inside: avoid;
            margin-bottom: 0.85rem;
        }

        .box h2 {
            margin: 0 0 0.18rem;
            font-size: 0.9rem;
            color: #012047;
        }

        .box p {
            margin: 0 0 0.55rem;
            font-size: 0.72rem;
            color: #64748b;
        }

        .chart-wrap {
            position: relative;
            height: 195px;
            width: 100%;
            max-width: 100%;
        }

        .chart-wrap canvas {
            max-width: 100% !important;
            max-height: 100% !important;
        }

        /* Susun Peta Malaysia lebar penuh + senarai breakdown kemas di bawahnya dalam PDF */
        .malaysia-map-wrapper {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .malaysia-svg {
            width: 100%;
            height: auto;
            display: block;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .malaysia-alert-list {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .alert-list-head {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            color: #991b1b;
        }

        .red-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #dc2626;
            display: inline-block;
        }

        .alert-state-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.45rem;
        }

        .alert-state-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.55rem;
            border: 1px solid #fecaca;
            border-radius: 7px;
            background: #fef2f2;
            font-size: 0.72rem;
        }

        .alert-state-sub {
            font-size: 0.65rem;
            color: #7f1d1d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.45rem;
            font-size: 0.74rem;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 0.4rem 0.5rem;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            color: #012047;
        }

        .badge {
            display: inline-block;
            padding: 0.14rem 0.45rem;
            border-radius: 999px;
            font-size: 0.66rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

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
            <button class="btn-print" onclick="window.print()">Download / Save General Report as PDF</button>
        </div>

        <div class="pdf-header">
            <div>
                <h1>AutismCare Portal — NGO General Reporting &amp; Analytics</h1>
                <div class="meta">Nationwide Screening Statistics, Risk Distribution &amp; Malaysia High-Risk Alert Report</div>
            </div>
            <div class="meta" style="text-align:right; white-space:nowrap;">
                Generated: {{ $generatedAt }}<br>
                Period: {{ strtoupper($filters['period']) }}
            </div>
        </div>

        {{-- 1. Total Children | 2. Screenings Conducted | 3. At-Risk Cases --}}
        <div class="kpi-row">
            @foreach ($kpis as $kpi)
                <div class="kpi-box accent-{{ $kpi['accent'] }}">
                    <div class="kpi-top">
                        <span class="kpi-label">{{ $kpi['label'] }}</span>
                        <span class="kpi-change {{ $kpi['trend'] }}">{{ $kpi['change'] }}</span>
                    </div>
                    <div class="kpi-val">{{ $kpi['value'] }}</div>
                    <div class="kpi-sub">{{ $kpi['subtext'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- 4. Screening Trend & 5. Risk Level Overview (%) --}}
        <div class="charts-row">
            <div class="box" style="margin-bottom:0;">
                <h2>Screening Trend</h2>
                <p>Total screening activities conducted across selected period</p>
                <div class="chart-wrap">
                    <canvas id="pdfScreeningTrendChart"></canvas>
                </div>
            </div>

            <div class="box" style="margin-bottom:0;">
                <h2>Risk Level Overview (%)</h2>
                <p>Distribution of children by screening risk level</p>
                <div class="chart-wrap">
                    <canvas id="pdfRiskPieChart"></canvas>
                </div>
            </div>
        </div>

        {{-- 6. Peta Malaysia Alert Merah High-Risk + Peratusan --}}
        <div class="box">
            <h2>Malaysia High-Risk Alert Map (%)</h2>
            <p>States flagged with High-Risk autism screening cases and percentage breakdown</p>
            @include('reporting.partials.malaysia-map', ['malaysiaHighRisk' => $malaysiaHighRisk])
        </div>

        {{-- 7. Recent Reports Summary --}}
        <div class="box">
            <h2>Recent Reports Summary</h2>
            <table>
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Child Name</th>
                        <th>State</th>
                        <th>Risk Level</th>
                        <th>Date</th>
                        <th>NGO Comment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $row)
                        <tr>
                            <td><strong>{{ $row['code'] }}</strong></td>
                            <td>{{ $row['child_name'] }} ({{ $row['age'] }})</td>
                            <td>{{ $row['state'] }}</td>
                            <td><span class="badge badge-{{ $row['risk_type'] }}">{{ $row['risk_level'] }}</span></td>
                            <td>{{ $row['date'] }}</td>
                            <td>{{ $row['comment'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script>
        Chart.register(ChartDataLabels);
        const charts = @json($charts);

        const screeningChart = new Chart(document.getElementById('pdfScreeningTrendChart'), {
            type: 'line',
            data: {
                labels: charts.screeningTrend.labels,
                datasets: [{
                    label: 'Screenings Conducted',
                    data: charts.screeningTrend.values,
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.14)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    pointRadius: 3
                }]
            },
            options: {
                animation: false,
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { boxWidth: 12, font: { size: 10 } } },
                    datalabels: { display: false }
                },
                scales: {
                    x: { ticks: { font: { size: 10 } } },
                    y: { beginAtZero: true, ticks: { font: { size: 10 } } }
                }
            }
        });

        const riskPieChart = new Chart(document.getElementById('pdfRiskPieChart'), {
            type: 'pie',
            data: {
                labels: charts.riskOverview.labels,
                datasets: [{
                    data: charts.riskOverview.values,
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
            screeningChart.resize();
            riskPieChart.resize();
        });

        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 600);
        });
    </script>
</body>
</html>