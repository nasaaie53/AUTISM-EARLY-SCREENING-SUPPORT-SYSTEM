<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AutismCare NGO Report — {{ $singleReportCode ?? 'Summary' }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; margin: 2rem; line-height: 1.5; }
        .pdf-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0e82fd; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .pdf-header h1 { margin: 0; font-size: 1.4rem; color: #012047; }
        .meta { font-size: 0.85rem; color: #475569; margin-top: 0.25rem; }
        .kpi-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .kpi-box { border: 1px solid #cbd5e1; border-radius: 8px; padding: 0.9rem; }
        .kpi-box .label { font-size: 0.8rem; color: #475569; }
        .kpi-box .val { font-size: 1.4rem; font-weight: 700; color: #012047; margin-top: 0.2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: 0.9rem; }
        th, td { border: 1px solid #cbd5e1; padding: 0.65rem 0.75rem; text-align: left; }
        th { background: #f1f5f9; color: #012047; }
        .badge { display: inline-block; padding: 0.2rem 0.55rem; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .no-print { margin-bottom: 1rem; display: flex; gap: 0.5rem; }
        .btn-print { background: #0e82fd; color: #fff; border: none; padding: 0.6rem 1.1rem; border-radius: 6px; cursor: pointer; font-weight: 600; }
        @media print {
            .no-print { display: none; }
            body { margin: 0.5cm; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Download / Save as PDF</button>
    </div>

    <div class="pdf-header">
        <div>
            <h1>AutismCare Portal — NGO Reporting &amp; Analytics</h1>
            <div class="meta">
                {{ $singleReportCode ? "Individual Child Report: {$singleReportCode}" : 'Summary Screening & Risk Analytics Report' }}
            </div>
        </div>
        <div class="meta" style="text-align:right;">
            Generated: {{ $generatedAt }}<br>
            Period: {{ strtoupper($filters['period']) }}
        </div>
    </div>

    @if (!$singleReportCode)
        <div class="kpi-row">
            @foreach ($kpis as $kpi)
                <div class="kpi-box">
                    <div class="label">{{ $kpi['label'] }}</div>
                    <div class="val">{{ $kpi['value'] }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Child Name</th>
                <th>Risk Level</th>
                <th>Date</th>
                <th>NGO Comment</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $row)
                <tr>
                    <td><strong>{{ $row['code'] }}</strong></td>
                    <td>{{ $row['child_name'] }} ({{ $row['age'] }})</td>
                    <td><span class="badge badge-{{ $row['risk_type'] }}">{{ $row['risk_level'] }}</span></td>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['comment'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No report records available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.addEventListener('load', () => window.print());
    </script>
</body>
</html>