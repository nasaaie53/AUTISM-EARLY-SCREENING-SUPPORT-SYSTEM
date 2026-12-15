<?php

namespace App\Services;

class ReportingAnalyticsService
{
    /**
     * Data Reporting & Analytics untuk Parent / Caregiver Interface.
     * Boleh juga digunakan oleh NGO apabila memilih/mencari kanak-kanak tertentu.
     */
    public function getParentDashboardData(?string $period = '6m', ?string $childCodeOrName = 'RPT-2026-001'): array
    {
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ?$period : '6m';

        $childRecord = $this->resolveChildRecord($childCodeOrName);

        $monthLabels = match ($period) {
            '1m' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            '3m' => ['Oct', 'Nov', 'Dec'],
            '1y' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            default => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        };

        $behaviorTrendValues =$this->buildSeriesForPeriod($childRecord['behavior_series'],$period);
        $screeningTrendValues =$this->buildSeriesForPeriod($childRecord['screening_series'],$period);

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

        // 2 Garisan dalam 1 Graf: Behavior Trend Over Time + Screening Trend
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
     */
    public function getNgoDashboardData(?string $period = '6m', ?string $risk = 'all', ?string $search = null): array
    {
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';$risk = in_array($risk, ['all', 'low', 'moderate', 'high'], true) ?$risk : 'all';

        $multiplier = match ($period) {
            '1m' => 0.25,
            '3m' => 0.55,
            '1y' => 1.85,
            default => 1.0,
        };

        $lowRiskCount = (int) round(76 * $multiplier);
        $moderateRiskCount = (int) round(52 * $multiplier);
        $highRiskCount = (int) max(5, round(20 * $multiplier));
        $totalChildren =$lowRiskCount + $moderateRiskCount +$highRiskCount;
        $screeningsConducted = (int) round(184 * $multiplier);
        $atRiskCases =$highRiskCount;

        // 3 Kad Atas Baharu dengan mesej "from last month"
        $kpis = [
            [
                'label' => 'Total Children',
                'value' => $totalChildren,
                'change' => '+12.4% from last month',
                'trend' => 'up',
                'subtext' => 'Active children recorded & monitored (+16 children from last month)',
                'accent' => 'blue',
            ],
            [
                'label' => 'Screenings Conducted',
                'value' => $screeningsConducted,
                'change' => '+9.1% from last month',
                'trend' => 'up',
                'subtext' => 'Completed screenings in period (+15 screenings from last month)',
                'accent' => 'teal',
            ],
            [
                'label' => 'At-Risk Cases',
                'value' => $atRiskCases,
                'change' => '+11.1% from last month',
                'trend' => 'down',
                'subtext' => 'High-risk cases needing follow-up (+2 cases from last month)',
                'accent' => 'amber',
            ],
        ];

        $monthLabels = match ($period) {
            '1m' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            '3m' => ['Oct', 'Nov', 'Dec'],
            '1y' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            default => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        };

        $screeningTrend = match ($period) {
            '1m' => [9, 11, 10, 13],
            '3m' => [24, 29, 32],
            '1y' => [18, 20, 22, 19, 25, 24, 26, 28, 27, 30, 31, 34],
            default => [21, 24, 23, 26, 28, 31],
        };

        $charts = [
            'screeningTrend' => [
                'labels' => $monthLabels,
                'values' => $screeningTrend,
            ],
            'riskOverview' => [
                'labels' => ['Low Risk', 'Moderate Risk', 'High Risk'],
                'values' => [$lowRiskCount, $moderateRiskCount,$highRiskCount],
            ],
        ];

        // Data Peta Malaysia — Alert Merah untuk Negeri dengan Kes High-Risk & Peratusan
        $malaysiaHighRiskMap = $this->getMalaysiaHighRiskData($highRiskCount);

        $allReports =$this->getSampleReports();

        $filteredReports = array_values(array_filter($allReports, function (array$row) use ($risk,$search) {
            if ($risk !== 'all' && $row['risk_key'] !==$risk) {
                return false;
            }

            if ($search !== null && trim($search) !== '') {$needle = mb_strtolower(trim($search));$haystack = mb_strtolower($row['code'].' '.$row['child_name'].' '.$row['risk_level'].' '.$row['state']);

                return str_contains($haystack,$needle);
            }

            return true;
        }));

        // Jika NGO cari nama budak (dan wujud padanan), sediakan paparan anak selaras dengan Parent Interface
        $selectedChildDashboard = null;
        if ($search !== null && trim($search) !== '' && count($filteredReports) > 0) {
            $selectedChildDashboard =$this->getParentDashboardData($period,$filteredReports[0]['code']);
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
     * Taburan High-Risk mengikut Negeri di Malaysia (Koordinat tepat pada Peta Malaysia SVG)
     */
    public function getMalaysiaHighRiskData(int $totalHighRisk): array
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
                'short' => '