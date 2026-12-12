<?php

namespace App\Services;

class ReportingAnalyticsService
{
    /**
     * Analytics data strictly scoped to ONE child for Parent / Caregiver UI.
     */
    public function getParentDashboardData(?string $period = '6m'): array
    {
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';

        $childProfile = [
            'name' => 'Aiman Hakim',
            'age' => '6 years old',
            'child_id' => 'CHD-2026-014',
            'caregiver' => 'Puan Nurul Huda (Mother)',
            'centre' => 'Harapan Autism Care Centre, Johor Bahru',
            'therapist' => 'Dr. Farah Nadia (Speech & Behavior Therapist)',
            'support_level' => 'Level 1 — Mild Support',
        ];

        $monthLabels = match ($period) {
            '1m' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            '3m' => ['Oct', 'Nov', 'Dec'],
            '1y' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            default => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        };

        $behaviorScore = match ($period) {
            '1m' => [78, 80, 81, 84],
            '3m' => [77, 81, 84],
            '1y' => [64, 66, 68, 70, 71, 73, 74, 76, 78, 80, 82, 84],
            default => [74, 76, 78, 80, 82, 84],
        };

        $communicationScore = match ($period) {
            '1m' => [74, 76, 79, 82],
            '3m' => [75, 78, 82],
            '1y' => [58, 60, 62, 65, 67, 69, 71, 73, 75, 77, 80, 82],
            default => [71, 73, 75, 77, 80, 82],
        };

        $kpis = [
            [
                'label' => 'Latest Behavior Score',
                'value' => '84%',
                'change' => '+6.0%',
                'trend' => 'up',
                'subtext' => 'Consistent positive improvement',
                'accent' => 'teal',
            ],
            [
                'label' => 'Communication Milestone',
                'value' => '82 / 100',
                'change' => '+8.5%',
                'trend' => 'up',
                'subtext' => 'M-CHAT & speech progress',
                'accent' => 'blue',
            ],
            [
                'label' => 'Therapy Sessions Attended',
                'value' => $period === '1m' ? '4 / 4' : ($period === '3m' ? '11 / 12' : '22 / 24'),
                'change' => '92% Rate',
                'trend' => 'up',
                'subtext' => 'Speech & occupational therapy',
                'accent' => 'indigo',
            ],
            [
                'label' => 'Sensory Incidents Logged',
                'value' => $period === '1m' ? '2' : ($period === '3m' ? '5' : '9'),
                'change' => '-25%',
                'trend' => 'down',
                'subtext' => 'Lower than previous period',
                'accent' => 'amber',
            ],
        ];

        $charts = [
            'childProgress' => [
                'labels' => $monthLabels,
                'behavior' => $behaviorScore,
                'communication' => $communicationScore,
            ],
            'skillDomains' => [
                'labels' => ['Communication', 'Social Interaction', 'Sensory Regulation', 'Daily Living', 'Focus & Attention'],
                'values' => [82, 76, 71, 88, 80],
            ],
        ];

        $childReports = [
            [
                'code' => 'RPT-2026-001',
                'child_name' => 'Aiman Hakim (6 yrs)',
                'module' => 'Screening',
                'date' => '2026-12-10',
                'score' => '82 / 100',
                'status' => 'Stable',
                'status_type' => 'success',
                'summary' => 'M-CHAT assessment indicates improved two-way verbal communication.',
            ],
            [
                'code' => 'RPT-2026-011',
                'child_name' => 'Aiman Hakim (6 yrs)',
                'module' => 'Behavior Monitoring',
                'date' => '2026-12-06',
                'score' => '84 / 100',
                'status' => 'Improving',
                'status_type' => 'success',
                'summary' => 'Responded calmly during group transitions with visual schedule support.',
            ],
            [
                'code' => 'RPT-2026-019',
                'child_name' => 'Aiman Hakim (6 yrs)',
                'module' => 'Appointment Scheduling',
                'date' => '2026-12-01',
                'score' => '100% Attended',
                'status' => 'Completed',
                'status_type' => 'info',
                'summary' => 'Completed weekly speech therapy session with home practice exercises.',
            ],
            [
                'code' => 'RPT-2026-024',
                'child_name' => 'Aiman Hakim (6 yrs)',
                'module' => 'Special Education Centre',
                'date' => '2026-11-24',
                'score' => '80 / 100',
                'status' => 'On Track',
                'status_type' => 'success',
                'summary' => 'Achieved 4 of 5 individualized education plan (IEP) monthly goals.',
            ],
        ];

        return [
            'child' => $childProfile,
            'filters' => [
                'period' => $period,
            ],
            'kpis' => $kpis,
            'charts' => $charts,
            'reports' => $childReports,
        ];
    }

    /**
     * Full analytics + behavior trend analysis across ALL children for NGO UI.
     */
    public function getNgoDashboardData(?string $period = '6m', ?string $category = 'all', ?string $search = null): array
    {
        $period = in_array($period, ['1m', '3m', '6m', '1y'], true) ? $period : '6m';
        $category = in_array($category, ['all', 'screening', 'behavior', 'appointment', 'education'], true) ? $category : 'all';

        $multiplier = match ($period) {
            '1m' => 0.25,
            '3m' => 0.55,
            '1y' => 1.85,
            default => 1.0,
        };

        $kpis = [
            [
                'label' => 'Total Children Monitored',
                'value' => (int) round(148 * $multiplier),
                'change' => '+12.4%',
                'trend' => 'up',
                'subtext' => 'Active profiles across partner centres',
                'accent' => 'blue',
            ],
            [
                'label' => 'Average Behavior Score',
                'value' => '78.6%',
                'change' => '+6.2%',
                'trend' => 'up',
                'subtext' => 'Positive behavioral trend overall',
                'accent' => 'teal',
            ],
            [
                'label' => 'Therapy & Intervention Sessions',
                'value' => (int) round(312 * $multiplier),
                'change' => '+9.1%',
                'trend' => 'up',
                'subtext' => '94% overall attendance rate',
                'accent' => 'indigo',
            ],
            [
                'label' => 'High-Priority Follow-ups',
                'value' => (int) max(3, round(14 * $multiplier)),
                'change' => '-4.5%',
                'trend' => 'down',
                'subtext' => 'Cases flagged for immediate NGO review',
                'accent' => 'amber',
            ],
        ];

        $monthLabels = match ($period) {
            '1m' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            '3m' => ['Oct', 'Nov', 'Dec'],
            '1y' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            default => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        };

        $behaviorTrend = match ($period) {
            '1m' => [74, 76, 77, 79],
            '3m' => [73, 76, 79],
            '1y' => [62, 64, 65, 67, 69, 70, 72, 74, 75, 76, 77, 79],
            default => [70, 72, 74, 75, 77, 79],
        };

        $screeningTrend = match ($period) {
            '1m' => [9, 11, 10, 13],
            '3m' => [24, 29, 32],
            '1y' => [18, 20, 22, 19, 25, 24, 26, 28, 27, 30, 31, 34],
            default => [21, 24, 23, 26, 28, 31],
        };

        $sensoryIncidents = match ($period) {
            '1m' => [12, 10, 9, 7],
            '3m' => [29, 24, 19],
            '1y' => [42, 40, 38, 39, 35, 34, 31, 29, 28, 25, 22, 19],
            default => [31, 29, 28, 25, 22, 19],
        };

        $positiveInteractions = match ($period) {
            '1m' => [34, 38, 40, 44],
            '3m' => [110, 124, 138],
            '1y' => [78, 82, 85, 89, 92, 96, 102, 108, 114, 121, 129, 138],
            default => [102, 108, 114, 121, 129, 138],
        };

        $charts = [
            'progress' => [
                'labels' => $monthLabels,
                'behavior' => $behaviorTrend,
                'screening' => $screeningTrend,
            ],
            'behaviorTriggers' => [
                'labels' => $monthLabels,
                'sensoryIncidents' => $sensoryIncidents,
                'positiveInteractions' => $positiveInteractions,
            ],
            'riskDistribution' => [
                'labels' => ['Low Risk', 'Moderate Risk', 'High Risk'],
                'values' => [
                    (int) round(76 * $multiplier),
                    (int) round(52 * $multiplier),
                    (int) round(20 * $multiplier),
                ],
            ],
            'behaviorDomains' => [
                'labels' => ['Auditory Sensitivity', 'Routine Transition', 'Peer Interaction', 'Task Focus', 'Emotional Regulation'],
                'values' => [34, 26, 18, 14, 22],
            ],
        ];

        $trendInsights = [
            [
                'title' => 'Sensory Overload Incidents Declining',
                'metric' => '-38.7% over period',
                'tone' => 'success',
                'detail' => 'Children using structured sensory rooms showed significantly fewer auditory distress episodes.',
            ],
            [
                'title' => 'Transition Support Still Primary Trigger',
                'metric' => '34% of logged alerts',
                'tone' => 'warning',
                'detail' => 'Most behavior flags occur during activity transitions; visual cue cards are recommended across centres.',
            ],
            [
                'title' => 'Urgent Intervention Group',
                'metric' => '2 high-priority children',
                'tone' => 'danger',
                'detail' => 'Muhammad Rayyan (51/100) and Nurul Iman (64/100) require updated NGO therapist reviews this month.',
            ],
        ];

        $allReports = $this->getSampleReports();

        $filteredReports = array_values(array_filter($allReports, function (array $row) use ($category, $search) {
            if ($category !== 'all' && $row['category_key'] !== $category) {
                return false;
            }

            if ($search !== null && trim($search) !== '') {
                $needle = mb_strtolower(trim($search));
                $haystack = mb_strtolower($row['code'] . ' ' . $row['child_name'] . ' ' . $row['module'] . ' ' . $row['summary']);
                return str_contains($haystack, $needle);
            }

            return true;
        }));

        return [
            'filters' => [
                'period' => $period,
                'category' => $category,
                'search' => $search ?? '',
            ],
            'kpis' => $kpis,
            'charts' => $charts,
            'trendInsights' => $trendInsights,
            'reports' => $filteredReports,
            'allReports' => $allReports,
        ];
    }

    public function getSampleReports(): array
    {
        return [
            [
                'code' => 'RPT-2026-001',
                'child_name' => 'Aiman Hakim (6 yrs)',
                'module' => 'Screening',
                'category_key' => 'screening',
                'date' => '2026-12-10',
                'score' => '82 / 100',
                'status' => 'Stable',
                'status_type' => 'success',
                'summary' => 'M-CHAT assessment indicates improved communication milestones.',
            ],
            [
                'code' => 'RPT-2026-002',
                'child_name' => 'Nurul Iman (5 yrs)',
                'module' => 'Behavior Monitoring',
                'category_key' => 'behavior',
                'date' => '2026-12-09',
                'score' => '64 / 100',
                'status' => 'Follow-up Needed',
                'status_type' => 'warning',
                'summary' => 'High auditory sensitivity recorded across 2 sessions this week.',
            ],
            [
                'code' => 'RPT-2026-003',
                'child_name' => 'Daniel Iskandar (8 yrs)',
                'module' => 'Special Education Centre',
                'category_key' => 'education',
                'date' => '2026-12-08',
                'score' => '88 / 100',
                'status' => 'Excellent',
                'status_type' => 'success',
                'summary' => 'Successfully completed 90% of December IEP learning targets.',
            ],
            [
                'code' => 'RPT-2026-004',
                'child_name' => 'Siti Aisyah (4 yrs)',
                'module' => 'Appointment Scheduling',
                'category_key' => 'appointment',
                'date' => '2026-12-07',
                'score' => '95% Attended',
                'status' => 'Completed',
                'status_type' => 'info',
                'summary' => '4 out of 4 speech therapy sessions attended on schedule.',
            ],
            [
                'code' => 'RPT-2026-005',
                'child_name' => 'Muhammad Rayyan (7 yrs)',
                'module' => 'Behavior Monitoring',
                'category_key' => 'behavior',
                'date' => '2026-12-05',
                'score' => '51 / 100',
                'status' => 'High Priority',
                'status_type' => 'danger',
                'summary' => 'Intervention plan review recommended with lead therapist.',
            ],
            [
                'code' => 'RPT-2026-006',
                'child_name' => 'Hannah Sofea (6 yrs)',
                'module' => 'Screening',
                'category_key' => 'screening',
                'date' => '2026-12-03',
                'score' => '79 / 100',
                'status' => 'Stable',
                'status_type' => 'success',
                'summary' => 'Positive progress observed in peer social interaction activities.',
            ],
        ];
    }
}