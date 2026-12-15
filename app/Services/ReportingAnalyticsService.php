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
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';

        $childRecord = $this->resolveChildRecord($childCodeOrName);

        $monthLabels = match ($period) {
            '1m' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            '3m' => ['Oct', 'Nov', 'Dec'],
            '1y' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            default => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        };

        $behaviorTrendValues = $this->buildSeriesForPeriod($childRecord['behavior_series'], $period);
        $screeningTrendValues = $this->buildSeriesForPeriod($childRecord['screening_series'], $period);

        $kpis = [
            [
                'label' => 'Child Information',
                'value' => $childRecord['child_name'],
                'badge' => $childRecord['status'],
                'badge_type' => 'info',
                'subtext' => $childRecord['age_full'] . ' • ID: ' . $childRecord['child_id'] . ' • ' . $childRecord['state'],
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
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';
        $risk = in_array($risk, ['all', 'low', 'moderate', 'high'], true) ? $risk : 'all';

        $multiplier = match ($period) {
            '1m' => 0.25,
            '3m' => 0.55,
            '1y' => 1.85,
            default => 1.0,
        };

        $lowRiskCount = (int) round(76 * $multiplier);
        $moderateRiskCount = (int) round(52 * $multiplier);
        $highRiskCount = (int) max(5, round(20 * $multiplier));
        $totalChildren = $lowRiskCount + $moderateRiskCount + $highRiskCount;
        $screeningsConducted = (int) round(184 * $multiplier);
        $atRiskCases = $highRiskCount;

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
                'values' => [$lowRiskCount, $moderateRiskCount, $highRiskCount],
            ],
        ];

        // Data Peta Malaysia — Alert Merah untuk Negeri dengan Kes High-Risk & Peratusan
        $malaysiaHighRiskMap = $this->getMalaysiaHighRiskData($highRiskCount);

        $allReports = $this->getSampleReports();

        $filteredReports = array_values(array_filter($allReports, function (array $row) use ($risk, $search) {
            if ($risk !== 'all' && $row['risk_key'] !== $risk) {
                return false;
            }

            if ($search !== null && trim($search) !== '') {
                $needle = mb_strtolower(trim($search));
                $haystack = mb_strtolower($row['code'] . ' ' . $row['child_name'] . ' ' . $row['risk_level'] . ' ' . $row['state']);
                return str_contains($haystack, $needle);
            }

            return true;
        }));

        // Jika NGO cari nama budak (dan wujud padanan), sediakan paparan anak selaras dengan Parent Interface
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
        $allocated = 0;

        foreach ($weights as $index => $item) {
            $isLast = $index === count($weights) - 1;
            $cases = $isLast
                ? max(1, $totalHighRisk - $allocated)
                : max(1, (int) round($totalHighRisk * $item['share']));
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

    public function getSampleReports(): array
    {
        return [
            [
                'code' => 'RPT-2026-001',
                'child_id' => 'CHD-2026-014',
                'child_name' => 'Aiman Hakim',
                'age' => '6 yrs',
                'age_full' => '6 years old',
                'state' => 'Johor',
                'status' => 'Active Monitoring',
                'risk_level' => 'Low Risk',
                'risk_key' => 'low',
                'risk_type' => 'success',
                'date' => '2026-12-10',
                'date_display' => '10 Dec 2026',
                'latest_screening_note' => 'M-CHAT screening completed with positive indicators',
                'progress_label' => 'Improving',
                'progress_change' => '+6.0% Trend',
                'progress_badge_type' => 'success',
                'progress_subtext' => 'Consistent positive improvement across recorded logs',
                'next_screening_date' => '10 Mar 2027',
                'next_screening_badge' => 'In 3 Months',
                'next_screening_note' => 'Recommended quarterly follow-up screening',
                'behavior_series' => [74, 76, 78, 80, 82, 84],
                'screening_series' => [70, 73, 75, 78, 81, 85],
                'risk_history' => [7, 2, 1],
                'default_comment' => 'Report reviewed. Child shows steady progress.',
                'activities' => [
                    [
                        'type' => 'Completed Screening',
                        'badge_type' => 'success',
                        'title' => 'Quarterly M-CHAT Screening Completed',
                        'description' => 'Screening result recorded as Low Risk with improved communication response.',
                        'date' => '10 Dec 2026, 10:30 AM',
                    ],
                    [
                        'type' => 'Behavior Record',
                        'badge_type' => 'info',
                        'title' => 'New Behavior Observation Logged',
                        'description' => 'Responded calmly during group transitions using visual schedule cues.',
                        'date' => '06 Dec 2026, 04:15 PM',
                    ],
                    [
                        'type' => 'Viewed Report',
                        'badge_type' => 'secondary',
                        'title' => 'Monthly Progress Report Viewed',
                        'description' => 'Reviewed November behavioral progress summary (RPT-2026-001).',
                        'date' => '02 Dec 2026, 08:45 PM',
                    ],
                ],
            ],
            [
                'code' => 'RPT-2026-002',
                'child_id' => 'CHD-2026-021',
                'child_name' => 'Daniel Tan',
                'age' => '5 yrs',
                'age_full' => '5 years old',
                'state' => 'Selangor & KL',
                'status' => 'Priority Follow-up',
                'risk_level' => 'High Risk',
                'risk_key' => 'high',
                'risk_type' => 'danger',
                'date' => '2026-12-09',
                'date_display' => '09 Dec 2026',
                'latest_screening_note' => 'Elevated social & sensory markers; specialist referral advised',
                'progress_label' => 'Needs Attention',
                'progress_change' => '-4.2% Trend',
                'progress_badge_type' => 'danger',
                'progress_subtext' => 'Increased auditory distress noted over recent weeks',
                'next_screening_date' => '09 Jan 2027',
                'next_screening_badge' => 'In 1 Month',
                'next_screening_note' => 'Priority monthly re-screening scheduled by NGO',
                'behavior_series' => [61, 59, 57, 56, 54, 52],
                'screening_series' => [58, 56, 55, 53, 50, 48],
                'risk_history' => [1, 3, 6],
                'default_comment' => 'Requires follow-up call with parents this week.',
                'activities' => [
                    [
                        'type' => 'Completed Screening',
                        'badge_type' => 'danger',
                        'title' => 'Screening Flagged as High Risk',
                        'description' => 'M-CHAT screening indicates high sensory sensitivity and limited eye contact.',
                        'date' => '09 Dec 2026, 11:15 AM',
                    ],
                    [
                        'type' => 'Behavior Record',
                        'badge_type' => 'warning',
                        'title' => 'Sensory Overload Episode Recorded',
                        'description' => 'Experienced distress during loud classroom activity; calmed in quiet room.',
                        'date' => '05 Dec 2026, 02:40 PM',
                    ],
                    [
                        'type' => 'Viewed Report',
                        'badge_type' => 'secondary',
                        'title' => 'NGO Case Review Initiated',
                        'description' => 'Assigned NGO coordinator reviewed report RPT-2026-002 for parent follow-up.',
                        'date' => '01 Dec 2026, 09:20 AM',
                    ],
                ],
            ],
            [
                'code' => 'RPT-2026-003',
                'child_id' => 'CHD-2026-028',
                'child_name' => 'Nurul Iman',
                'age' => '5 yrs',
                'age_full' => '5 years old',
                'state' => 'Sabah',
                'status' => 'Active Monitoring',
                'risk_level' => 'Moderate Risk',
                'risk_key' => 'moderate',
                'risk_type' => 'warning',
                'date' => '2026-12-08',
                'date_display' => '08 Dec 2026',
                'latest_screening_note' => 'Moderate communication delay; home speech exercises active',
                'progress_label' => 'Stable',
                'progress_change' => '+2.1% Trend',
                'progress_badge_type' => 'warning',
                'progress_subtext' => 'Steady routine adaptation with mild transition triggers',
                'next_screening_date' => '08 Feb 2027',
                'next_screening_badge' => 'In 2 Months',
                'next_screening_note' => 'Bi-monthly follow-up assessment recommended',
                'behavior_series' => [65, 66, 67, 68, 69, 70],
                'screening_series' => [62, 64, 65, 66, 68, 69],
                'risk_history' => [3, 5, 2],
                'default_comment' => 'Scheduled for sensory evaluation follow-up.',
                'activities' => [
                    [
                        'type' => 'Completed Screening',
                        'badge_type' => 'warning',
                        'title' => 'Follow-up Screening Recorded (Moderate Risk)',
                        'description' => 'Gradual improvement in responding to name and basic verbal prompts.',
                        'date' => '08 Dec 2026, 09:45 AM',
                    ],
                    [
                        'type' => 'Behavior Record',
                        'badge_type' => 'info',
                        'title' => 'Routine Transition Log Added',
                        'description' => 'Adapted well to morning routine with picture cue cards.',
                        'date' => '03 Dec 2026, 05:10 PM',
                    ],
                ],
            ],
            [
                'code' => 'RPT-2026-004',
                'child_id' => 'CHD-2026-033',
                'child_name' => 'Siti Aisyah',
                'age' => '4 yrs',
                'age_full' => '4 years old',
                'state' => 'Penang',
                'status' => 'Active Monitoring',
                'risk_level' => 'Low Risk',
                'risk_key' => 'low',
                'risk_type' => 'success',
                'date' => '2026-12-07',
                'date_display' => '07 Dec 2026',
                'latest_screening_note' => 'Age-appropriate social & language screening milestones',
                'progress_label' => 'Improving',
                'progress_change' => '+7.5% Trend',
                'progress_badge_type' => 'success',
                'progress_subtext' => 'Strong peer engagement and daily communication',
                'next_screening_date' => '07 Mar 2027',
                'next_screening_badge' => 'In 3 Months',
                'next_screening_note' => 'Routine quarterly check-in',
                'behavior_series' => [76, 79, 81, 83, 86, 88],
                'screening_series' => [75, 78, 80, 84, 86, 89],
                'risk_history' => [8, 2, 0],
                'default_comment' => 'Report reviewed. Next routine screening in 3 months.',
                'activities' => [
                    [
                        'type' => 'Completed Screening',
                        'badge_type' => 'success',
                        'title' => 'Routine Screening Passed (Low Risk)',
                        'description' => 'High engagement during interactive play assessment.',
                        'date' => '07 Dec 2026, 03:00 PM',
                    ],
                ],
            ],
            [
                'code' => 'RPT-2026-005',
                'child_id' => 'CHD-2026-041',
                'child_name' => 'Muhammad Rayyan',
                'age' => '7 yrs',
                'age_full' => '7 years old',
                'state' => 'Johor',
                'status' => 'Priority Follow-up',
                'risk_level' => 'High Risk',
                'risk_key' => 'high',
                'risk_type' => 'danger',
                'date' => '2026-12-05',
                'date_display' => '05 Dec 2026',
                'latest_screening_note' => 'High-priority behavioral & speech intervention required',
                'progress_label' => 'Needs Attention',
                'progress_change' => '-3.5% Trend',
                'progress_badge_type' => 'danger',
                'progress_subtext' => 'Frequent transition frustration; therapist session advised',
                'next_screening_date' => '05 Jan 2027',
                'next_screening_badge' => 'In 1 Month',
                'next_screening_note' => 'Urgent follow-up screening with specialist',
                'behavior_series' => [56, 55, 54, 53, 52, 51],
                'screening_series' => [54, 52, 51, 50, 49, 47],
                'risk_history' => [1, 2, 7],
                'default_comment' => 'Priority intervention plan needed with specialist.',
                'activities' => [
                    [
                        'type' => 'Completed Screening',
                        'badge_type' => 'danger',
                        'title' => 'High-Risk Screening Completed',
                        'description' => 'Flagged for intensive occupational & speech therapy support.',
                        'date' => '05 Dec 2026, 10:00 AM',
                    ],
                ],
            ],
            [
                'code' => 'RPT-2026-006',
                'child_id' => 'CHD-2026-049',
                'child_name' => 'Hannah Sofea',
                'age' => '6 yrs',
                'age_full' => '6 years old',
                'state' => 'Sarawak',
                'status' => 'Active Monitoring',
                'risk_level' => 'Moderate Risk',
                'risk_key' => 'moderate',
                'risk_type' => 'warning',
                'date' => '2026-12-03',
                'date_display' => '03 Dec 2026',
                'latest_screening_note' => 'Moderate social cue delay; responding well to group play',
                'progress_label' => 'Improving',
                'progress_change' => '+3.8% Trend',
                'progress_badge_type' => 'success',
                'progress_subtext' => 'Positive behavioral gains over last 3 months',
                'next_screening_date' => '03 Feb 2027',
                'next_screening_badge' => 'In 2 Months',
                'next_screening_note' => 'Scheduled partner centre review',
                'behavior_series' => [66, 68, 69, 71, 73, 75],
                'screening_series' => [64, 66, 68, 70, 71, 74],
                'risk_history' => [4, 4, 2],
                'default_comment' => 'Further observation recommended at partner centre.',
                'activities' => [
                    [
                        'type' => 'Behavior Record',
                        'badge_type' => 'info',
                        'title' => 'Peer Play Observation Logged',
                        'description' => 'Initiated turn-taking twice during guided session.',
                        'date' => '03 Dec 2026, 01:30 PM',
                    ],
                ],
            ],
        ];
    }

    private function resolveChildRecord(?string $childCodeOrName): array
    {
        $reports = $this->getSampleReports();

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

    private function buildSeriesForPeriod(array $sixMonthSeries, string $period): array
    {
        return match ($period) {
            '1m' => array_slice($sixMonthSeries, -4),
            '3m' => array_slice($sixMonthSeries, -3),
            '1y' => array_merge(
                array_map(fn ($v) => max(35, $v - 8), $sixMonthSeries),
                $sixMonthSeries
            ),
            default => $sixMonthSeries,
        };
    }
}