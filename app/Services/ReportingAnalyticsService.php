<?php

namespace App\Services;

use App\Models\AnalyticsReport;
use App\Models\BehaviorLog;
use App\Models\Child;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ReportingAnalyticsService
{
    private const MONTH_ORDER = [
        'Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4,
        'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8,
        'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12,
    ];

    /**
     * Data Reporting & Analytics untuk Parent / Caregiver Interface.
     * Membaca terus daripada jadual analytics_reports & behavior_logs di MySQL/phpMyAdmin.
     */
    public function getParentDashboardData(?string $period = '6m', ?string $childCodeOrName = null): array
    {
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';

        $childRecord = $this->resolveChildRecord($childCodeOrName);

        $defaultLabels = match ($period) {
            '1m' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            '3m' => ['Oct', 'Nov', 'Dec'],
            '1y' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            default => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        };

        $monthLabels = ! empty($childRecord['month_labels'])
            ? $this->buildLabelsForPeriod($childRecord['month_labels'], $period)
            : $defaultLabels;

        $behaviorTrendValues = $this->buildSeriesForPeriod($childRecord['behavior_series'], $period);
        $screeningTrendValues = $this->buildSeriesForPeriod($childRecord['screening_series'], $period);

        $kpis = [
            [
                'label' => 'Child Information',
                'value' => $childRecord['child_name'],
                'badge' => $childRecord['status'],
                'badge_type' => 'info',
                'subtext' => $childRecord['age_full'].' • ID: '.$childRecord['child_id'].' • '.$childRecord['state'],
                'accent' => 'blue',
            ],
            [
                'label' => 'Latest Screening Result',
                'value' => $childRecord['risk_level'],
                'badge' => $childRecord['date_display'],
                'badge_type' => $childRecord['risk_type'],
                'subtext' => $childRecord['latest_screening_note'],
                'accent' => 'teal',
            ],
            [
                'label' => 'Overall Behavior Progress',
                'value' => $childRecord['progress_label'],
                'badge' => $childRecord['progress_change'],
                'badge_type' => $childRecord['progress_badge_type'],
                'subtext' => $childRecord['progress_subtext'],
                'accent' => 'indigo',
            ],
            [
                'label' => 'Next Screening',
                'value' => $childRecord['next_screening_date'],
                'badge' => $childRecord['next_screening_badge'],
                'badge_type' => 'warning',
                'subtext' => $childRecord['next_screening_note'],
                'accent' => 'amber',
            ],
        ];

        $charts = [
            'behaviorAndScreeningTrend' => [
                'labels' => $monthLabels,
                'behavior' => $behaviorTrendValues,
                'screening' => $screeningTrendValues,
            ],
            'riskDistribution' => [
                'labels' => ['Low Risk', 'Moderate Risk', 'High Risk'],
                'values' => $childRecord['risk_history'],
            ],
        ];

        return [
            'child' => [
                'code' => $childRecord['code'],
                'name' => $childRecord['child_name'],
                'age' => $childRecord['age_full'],
                'child_id' => $childRecord['child_id'],
                'status' => $childRecord['status'],
                'state' => $childRecord['state'],
                'risk_level' => $childRecord['risk_level'],
                'risk_type' => $childRecord['risk_type'],
                'date' => $childRecord['date'],
                'default_comment' => $childRecord['default_comment'],
            ],
            'filters' => [
                'period' => $period,
            ],
            'kpis' => $kpis,
            'charts' => $charts,
            'recentActivities' => $childRecord['activities'],
        ];
    }

    /**
     * Data Reporting & Analytics untuk NGO Interface.
     * Membaca terus daripada jadual analytics_reports & behavior_logs di MySQL/phpMyAdmin.
     */
    public function getNgoDashboardData(?string $period = '6m', ?string $risk = 'all', ?string $search = null): array
    {
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';
        $risk = in_array($risk, ['all', 'low', 'moderate', 'high'], true) ? $risk : 'all';

        $allReports = $this->getDatabaseReports();

        // Kira bilangan risiko unik berdasarkan laporan terkini bagi setiap kanak-kanak
        $latestPerChild = collect($allReports)
            ->groupBy('child_id')
            ->map(fn (Collection $rows) => $rows->sortByDesc('date')->first());

        $lowRiskCount = $latestPerChild->where('risk_key', 'low')->count();
        $moderateRiskCount = $latestPerChild->where('risk_key', 'moderate')->count();
        $highRiskCount = $latestPerChild->where('risk_key', 'high')->count();
        $totalChildren = $latestPerChild->count();
        $screeningsConducted = count($allReports);
        $atRiskCases = $highRiskCount;

        $kpis = [
            [
                'label' => 'Total Children',
                'value' => $totalChildren,
                'change' => 'Live from database',
                'trend' => 'up',
                'subtext' => 'Active children recorded in analytics_reports',
                'accent' => 'blue',
            ],
            [
                'label' => 'Screenings Conducted',
                'value' => $screeningsConducted,
                'change' => 'Live from database',
                'trend' => 'up',
                'subtext' => 'Total reports stored in analytics_reports table',
                'accent' => 'teal',
            ],
            [
                'label' => 'At-Risk Cases',
                'value' => $atRiskCases,
                'change' => $atRiskCases > 0 ? 'Needs follow-up' : 'All clear',
                'trend' => $atRiskCases > 0 ? 'down' : 'up',
                'subtext' => 'Children currently marked High Risk / Needs Attention',
                'accent' => 'amber',
            ],
        ];

        $trendData = $this->buildNgoTrendFromBehaviorLogs($period);

        $charts = [
            'screeningTrend' => [
                'labels' => $trendData['labels'],
                'values' => $trendData['values'],
            ],
            'riskOverview' => [
                'labels' => ['Low Risk', 'Moderate Risk', 'High Risk'],
                'values' => [$lowRiskCount, $moderateRiskCount, $highRiskCount],
            ],
        ];

        $malaysiaHighRiskMap = $this->getMalaysiaHighRiskData($highRiskCount, $latestPerChild->values()->all());

        $filteredReports = array_values(array_filter($allReports, function (array $row) use ($risk, $search) {
            if ($risk !== 'all' && $row['risk_key'] !== $risk) {
                return false;
            }

            if ($search !== null && trim($search) !== '') {
                $needle = mb_strtolower(trim($search));
                $haystack = mb_strtolower($row['code'].' '.$row['child_name'].' '.$row['risk_level'].' '.$row['state'].' '.$row['module']);

                return str_contains($haystack, $needle);
            }

            return true;
        }));

        $selectedChildDashboard = null;
        if ($search !== null && trim($search) !== '' && count($filteredReports) > 0) {
            $selectedChildDashboard = $this->getParentDashboardData($period, $filteredReports[0]['code']);
        }

        return [
            'filters' => [
                'period' => $period,
                'risk' => $risk,
                'search' => $search ?? '',
            ],
            'kpis' => $kpis,
            'charts' => $charts,
            'malaysiaHighRisk' => $malaysiaHighRiskMap,
            'reports' => $filteredReports,
            'allReports' => $allReports,
            'selectedChildDashboard' => $selectedChildDashboard,
        ];
    }

    /**
     * Taburan High-Risk mengikut Negeri di Malaysia (Koordinat tepat pada Peta Malaysia SVG).
     */
    public function getMalaysiaHighRiskData(int $totalHighRisk, array $latestReports = []): array
    {
        $weights = [
            [
                'state' => 'Selangor & KL',
                'short' => 'Selangor & KL',
                'share' => 0.30,
                'x' => 206, 'y' => 188,
                'box_x' => 14, 'box_y' => 172,
                'line_x' => 138, 'line_y' => 189,
                'severity' => 'Critical Alert',
            ],
            [
                'state' => 'Johor',
                'short' => 'Johor',
                'share' => 0.25,
                'x' => 288, 'y' => 249,
                'box_x' => 342, 'box_y' => 236,
                'line_x' => 342, 'line_y' => 253,
                'severity' => 'High Alert',
            ],
            [
                'state' => 'Sabah',
                'short' => 'Sabah',
                'share' => 0.20,
                'x' => 795, 'y' => 85,
                'box_x' => 572, 'box_y' => 42,
                'line_x' => 696, 'line_y' => 59,
                'severity' => 'High Alert',
            ],
            [
                'state' => 'Sarawak',
                'short' => 'Sarawak',
                'share' => 0.15,
                'x' => 620, 'y' => 223,
                'box_x' => 462, 'box_y' => 138,
                'line_x' => 586, 'line_y' => 155,
                'severity' => 'Elevated Alert',
            ],
            [
                'state' => 'Penang',
                'short' => 'Penang',
                'share' => 0.10,
                'x' => 157, 'y' => 96,
                'box_x' => 10, 'box_y' => 68,
                'line_x' => 134, 'line_y' => 85,
                'severity' => 'Alert',
            ],
        ];

        $regions = [];
        $highRiskRows = array_values(array_filter($latestReports, fn (array $r) => ($r['risk_key'] ?? '') === 'high'));
        $allocated = 0;

        foreach ($weights as $index => $item) {
            $matchedCases = count(array_filter($highRiskRows, function (array $r) use ($item) {
                $state = mb_strtolower((string) ($r['state'] ?? ''));

                return $state !== '' && (
                    str_contains($state, mb_strtolower($item['short'])) ||
                    ($item['short'] === 'Selangor & KL' && (str_contains($state, 'selangor') || str_contains($state, 'kuala lumpur') || str_contains($state, 'kl')))
                );
            }));

            if ($totalHighRisk === 0) {
                $cases = 0;
            } elseif ($matchedCases > 0) {
                $cases = $matchedCases;
            } else {
                $isLast = $index === count($weights) - 1;
                $cases = $isLast
                    ? max(0, $totalHighRisk - $allocated)
                    : (int) round($totalHighRisk * $item['share']);
            }

            $allocated += $cases;
            $percentage = $totalHighRisk > 0 ? round(($cases / $totalHighRisk) * 100, 1) : 0;

            $regions[] = [
                'state' => $item['state'],
                'short' => $item['short'],
                'cases' => $cases,
                'percentage' => $percentage,
                'x' => $item['x'],
                'y' => $item['y'],
                'box_x' => $item['box_x'],
                'box_y' => $item['box_y'],
                'line_x' => $item['line_x'],
                'line_y' => $item['line_y'],
                'severity' => $item['severity'],
            ];
        }

        return [
            'totalHighRisk' => $totalHighRisk,
            'regions' => $regions,
        ];
    }

    /**
     * Dikekalkan untuk keserasian dengan kod sedia ada (cth. ReportingController::export()).
     * Kini membaca terus daripada database analytics_reports & behavior_logs.
     */
    public function getSampleReports(): array
    {
        return $this->getDatabaseReports();
    }

    /**
     * Baca dan format semua rekod daripada jadual analytics_reports & behavior_logs.
     */
    private function getDatabaseReports(): array
    {
        if (! Schema::hasTable('analytics_reports') || ! Schema::hasTable('children')) {
            return [];
        }

        $hasBehaviorLogs = Schema::hasTable('behavior_logs');

        $query = AnalyticsReport::query()
            ->with($hasBehaviorLogs ? ['child.parent', 'child.behaviorLogs'] : ['child.parent'])
            ->orderByDesc('report_date')
            ->orderByDesc('id');

        $reports = $query->get();

        if ($reports->isEmpty()) {
            return [];
        }

        $reportsByChild = $reports->groupBy('child_id');

        return $reports->map(function (AnalyticsReport $report) use ($reportsByChild, $hasBehaviorLogs) {
            /** @var Child|null $child */
            $child = $report->child;
            $childReports = $reportsByChild->get($report->child_id, collect());
            $behaviorLogs = ($child && $hasBehaviorLogs)
                ? $this->sortBehaviorLogs($child->behaviorLogs)
                : collect();

            $riskMeta = $this->mapRiskMeta((string) $report->status, (int) $report->score);
            $reportDate = $report->report_date ? Carbon::parse($report->report_date) : now();

            $ageShort = $child?->age_label ?? 'Age unavailable';
            $ageFull = $child?->date_of_birth
                ? $child->date_of_birth->diffInYears(now()).' years old'
                : 'Age unavailable';

            $state = trim((string) ($child?->parent?->city ?? '')) !== ''
                ? $child->parent->city
                : 'Malaysia';

            $monthLabels = $behaviorLogs->pluck('month_label')->values()->all();
            $commSeries = $behaviorLogs->pluck('communication_score')->map(fn ($v) => (int) $v)->values()->all();
            $socialSeries = $behaviorLogs->pluck('social_score')->map(fn ($v) => (int) $v)->values()->all();

            $trendDiff = 0;
            if (count($commSeries) >= 2) {
                $trendDiff = $commSeries[count($commSeries) - 1] - $commSeries[0];
            }

            $progressChange = ($trendDiff >= 0 ? '+' : '').$trendDiff.' pts Trend';
            $progressBadgeType = $trendDiff > 0 ? 'success' : ($trendDiff < 0 ? 'danger' : 'warning');

            $riskHistory = [
                $childReports->filter(fn (AnalyticsReport $r) => $this->mapRiskMeta((string) $r->status, (int) $r->score)['key'] === 'low')->count(),
                $childReports->filter(fn (AnalyticsReport $r) => $this->mapRiskMeta((string) $r->status, (int) $r->score)['key'] === 'moderate')->count(),
                $childReports->filter(fn (AnalyticsReport $r) => $this->mapRiskMeta((string) $r->status, (int) $r->score)['key'] === 'high')->count(),
            ];

            $nextMonths = $riskMeta['key'] === 'high' ? 1 : ($riskMeta['key'] === 'moderate' ? 2 : 3);
            $nextDate = $reportDate->copy()->addMonths($nextMonths);

            $activities = $this->buildActivities($childReports, $behaviorLogs);

            return [
                'code' => $report->code,
                'child_id' => $child ? 'CHD-'.str_pad((string) $child->id, 3, '0', STR_PAD_LEFT) : 'CHD-000',
                'child_name' => $child?->name ?? 'Unknown Child',
                'module' => $report->module,
                'score' => (int) $report->score,
                'age' => $ageShort,
                'age_full' => $ageFull,
                'state' => $state,
                'status' => $riskMeta['key'] === 'high' ? 'Priority Follow-up' : 'Active Monitoring',
                'risk_level' => $riskMeta['label'],
                'risk_key' => $riskMeta['key'],
                'risk_type' => $riskMeta['badge_type'],
                'date' => $reportDate->format('Y-m-d'),
                'date_display' => $reportDate->format('d M Y'),
                'latest_screening_note' => $report->summary,
                'progress_label' => $report->status,
                'progress_change' => $progressChange,
                'progress_badge_type' => $progressBadgeType,
                'progress_subtext' => 'Calculated from behavior_logs (communication score)',
                'next_screening_date' => $nextDate->format('d M Y'),
                'next_screening_badge' => 'In '.$nextMonths.' Month'.($nextMonths > 1 ? 's' : ''),
                'next_screening_note' => $riskMeta['key'] === 'high'
                    ? 'Priority monthly re-screening recommended'
                    : 'Scheduled follow-up screening',
                'month_labels' => $monthLabels,
                'behavior_series' => $commSeries,
                'screening_series' => $socialSeries,
                'risk_history' => $riskHistory,
                'default_comment' => $report->summary,
                'activities' => $activities,
            ];
        })->values()->all();
    }

    private function resolveChildRecord(?string $childCodeOrName): array
    {
        $reports = $this->getDatabaseReports();

        if (empty($reports)) {
            return $this->emptyChildRecord();
        }

        if ($childCodeOrName !== null && trim($childCodeOrName) !== '') {
            $needle = mb_strtolower(trim($childCodeOrName));
            foreach ($reports as $record) {
                if (
                    mb_strtolower($record['code']) === $needle ||
                    str_contains(mb_strtolower($record['child_name']), $needle)
                ) {
                    return $record;
                }
            }
        }

        return $reports[0];
    }

    private function emptyChildRecord(): array
    {
        return [
            'code' => 'NO-DATA',
            'child_id' => 'CHD-000',
            'child_name' => 'No records yet',
            'module' => 'Analytics',
            'score' => 0,
            'age' => '-',
            'age_full' => 'No data in database',
            'state' => '-',
            'status' => 'No Records',
            'risk_level' => 'No Data',
            'risk_key' => 'low',
            'risk_type' => 'secondary',
            'date' => now()->format('Y-m-d'),
            'date_display' => '-',
            'latest_screening_note' => 'Run AutismCareSeeder or add records to analytics_reports & behavior_logs.',
            'progress_label' => 'No Data',
            'progress_change' => '0 pts Trend',
            'progress_badge_type' => 'secondary',
            'progress_subtext' => 'No behavior_logs found in phpMyAdmin yet',
            'next_screening_date' => '-',
            'next_screening_badge' => 'Pending',
            'next_screening_note' => 'Awaiting initial screening report',
            'month_labels' => [],
            'behavior_series' => [],
            'screening_series' => [],
            'risk_history' => [0, 0, 0],
            'default_comment' => 'No analytics report available in the database yet.',
            'activities' => [],
        ];
    }

    private function mapRiskMeta(string $status, int $score): array
    {
        $normalized = mb_strtolower(trim($status));

        if ($normalized === 'needs attention' || $score < 65) {
            return ['key' => 'high', 'label' => 'High Risk', 'badge_type' => 'danger'];
        }

        if ($normalized === 'improving' || $score >= 80) {
            return ['key' => 'low', 'label' => 'Low Risk', 'badge_type' => 'success'];
        }

        return ['key' => 'moderate', 'label' => 'Moderate Risk', 'badge_type' => 'warning'];
    }

    private function sortBehaviorLogs(Collection $logs): Collection
    {
        return $logs->sortBy(function (BehaviorLog $log) {
            $month = self::MONTH_ORDER[$log->month_label] ?? 99;

            return sprintf('%02d-%08d', $month, $log->id);
        })->values();
    }

    private function buildActivities(Collection $childReports, Collection $behaviorLogs): array
    {
        $activities = [];

        foreach ($childReports->take(2) as $report) {
            $riskMeta = $this->mapRiskMeta((string) $report->status, (int) $report->score);
            $date = $report->report_date ? Carbon::parse($report->report_date)->format('d M Y') : '-';

            $activities[] = [
                'type' => $report->module,
                'badge_type' => $riskMeta['badge_type'],
                'title' => $report->code.' • Score: '.$report->score.'/100 ('.$report->status.')',
                'description' => $report->summary,
                'date' => $date,
            ];
        }

        $latestLog = $behaviorLogs->last();
        if ($latestLog) {
            $activities[] = [
                'type' => 'Behavior Record',
                'badge_type' => 'info',
                'title' => 'Behavior Log ('.$latestLog->month_label.')',
                'description' => 'Communication: '.$latestLog->communication_score
                    .', Social: '.$latestLog->social_score
                    .', Sensory incidents: '.$latestLog->sensory_incidents
                    .($latestLog->dominant_trigger ? ' (Trigger: '.$latestLog->dominant_trigger.')' : ''),
                'date' => $latestLog->updated_at?->format('d M Y, h:i A') ?? $latestLog->month_label,
            ];
        }

        return $activities;
    }

    private function buildNgoTrendFromBehaviorLogs(string $period): array
    {
        if (! Schema::hasTable('behavior_logs')) {
            return ['labels' => [], 'values' => []];
        }

        $logs = BehaviorLog::query()->get();

        if ($logs->isEmpty()) {
            return ['labels' => [], 'values' => []];
        }

        $grouped = $logs
            ->groupBy('month_label')
            ->sortBy(fn ($items, $label) => self::MONTH_ORDER[$label] ?? 99)
            ->map(fn (Collection $items) => (int) round($items->avg('communication_score')));

        $labels = $grouped->keys()->values()->all();
        $values = $grouped->values()->all();

        return [
            'labels' => $this->buildLabelsForPeriod($labels, $period),
            'values' => $this->buildSeriesForPeriod($values, $period),
        ];
    }

    private function buildLabelsForPeriod(array $labels, string $period): array
    {
        if (empty($labels)) {
            return [];
        }

        return match ($period) {
            '1m' => array_slice($labels, -4),
            '3m' => array_slice($labels, -3),
            default => $labels,
        };
    }

    private function buildSeriesForPeriod(array $series, string $period): array
    {
        if (empty($series)) {
            return [];
        }

        return match ($period) {
            '1m' => array_slice($series, -4),
            '3m' => array_slice($series, -3),
            default => $series,
        };
    }
}
