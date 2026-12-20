<?php

namespace Database\Seeders;

use App\Models\AnalyticsReport;
use App\Models\BehaviorLog;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AutismCareSeeder extends Seeder
{
    public function run(): void
    {
        $farah = User::firstOrCreate(
            ['email' => 'farah.analytics@technova.test'],
            [
                'name' => 'Puan Farah Nadia',
                'password' => Hash::make('password'),
                'role' => 'parent',
                'city' => 'Johor',
            ]
        );

        $hafiz = User::firstOrCreate(
            ['email' => 'hafiz.analytics@technova.test'],
            [
                'name' => 'Encik Hafizuddin',
                'password' => Hash::make('password'),
                'role' => 'parent',
                'city' => 'Sabah',
            ]
        );

        $meiLing = User::firstOrCreate(
            ['email' => 'meiling.analytics@technova.test'],
            [
                'name' => 'Mrs. Mei Ling',
                'password' => Hash::make('password'),
                'role' => 'parent',
                'city' => 'Selangor & KL',
            ]
        );

        $aiman = Child::updateOrCreate(
            ['parent_id' => $farah->id, 'name' => 'Aiman Hakim'],
            [
                'date_of_birth' => '2019-06-15',
                'gender' => 'male',
                'notes' => 'Level 1 support. Improving with visual schedules.',
            ]
        );

        $nurul = Child::updateOrCreate(
            ['parent_id' => $hafiz->id, 'name' => 'Nurul Iman'],
            [
                'date_of_birth' => '2020-04-20',
                'gender' => 'female',
                'notes' => 'Level 2 support. Moderate sensitivity to loud environments.',
            ]
        );

        $daniel = Child::updateOrCreate(
            ['parent_id' => $meiLing->id, 'name' => 'Daniel Tan'],
            [
                'date_of_birth' => '2018-09-10',
                'gender' => 'male',
                'notes' => 'Level 2 support. High attention needed for afternoon transitions.',
            ]
        );

        // Analytics Reports
        $reports = [
            [
                'code' => 'RPT-2026-001',
                'child_id' => $aiman->id,
                'module' => 'Behavior Monitoring',
                'report_date' => '2026-12-01',
                'score' => 84,
                'status' => 'Improving',
                'summary' => 'Consistent eye contact during group activities and fewer sensory meltdowns.',
            ],
            [
                'code' => 'RPT-2026-002',
                'child_id' => $aiman->id,
                'module' => 'Screening',
                'report_date' => '2026-11-18',
                'score' => 79,
                'status' => 'Stable',
                'summary' => 'Responds well to visual schedules and structured transition cues.',
            ],
            [
                'code' => 'RPT-2026-003',
                'child_id' => $nurul->id,
                'module' => 'Behavior Monitoring',
                'report_date' => '2026-12-05',
                'score' => 71,
                'status' => 'Stable',
                'summary' => 'Moderate progress in peer turn-taking; mild sensitivity to loud environments.',
            ],
            [
                'code' => 'RPT-2026-004',
                'child_id' => $daniel->id,
                'module' => 'Behavior Monitoring',
                'report_date' => '2026-12-10',
                'score' => 58,
                'status' => 'Needs Attention',
                'summary' => 'Increased sensory overload incidents during afternoon classroom transitions.',
            ],
            [
                'code' => 'RPT-2026-005',
                'child_id' => $daniel->id,
                'module' => 'Screening',
                'report_date' => '2026-11-25',
                'score' => 62,
                'status' => 'Needs Attention',
                'summary' => 'Recommended occupational therapy follow-up for sensory regulation.',
            ],
        ];

        foreach ($reports as $report) {
            AnalyticsReport::updateOrCreate(
                ['code' => $report['code']],
                $report
            );
        }

        // Behavior Logs (6-month trend for charts)
        $months = ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $aimanTrend = [
            [68, 64, 7, 'Loud Noise'],
            [71, 68, 6, 'Routine Change'],
            [74, 72, 5, 'Loud Noise'],
            [78, 75, 4, 'Crowded Room'],
            [81, 79, 3, 'Routine Change'],
            [84, 83, 2, 'None'],
        ];
        $nurulTrend = [
            [62, 60, 8, 'Crowded Room'],
            [64, 63, 7, 'Loud Noise'],
            [66, 65, 6, 'Loud Noise'],
            [68, 67, 6, 'Routine Change'],
            [70, 69, 5, 'Loud Noise'],
            [71, 72, 4, 'Routine Change'],
        ];
        $danielTrend = [
            [60, 56, 9, 'Routine Change'],
            [59, 55, 10, 'Loud Noise'],
            [61, 57, 9, 'Bright Lights'],
            [58, 54, 11, 'Routine Change'],
            [57, 53, 12, 'Loud Noise'],
            [58, 55, 10, 'Routine Change'],
        ];

        foreach ($months as $i => $month) {
            BehaviorLog::updateOrCreate(
                ['child_id' => $aiman->id, 'month_label' => $month],
                [
                    'communication_score' => $aimanTrend[$i][0],
                    'social_score' => $aimanTrend[$i][1],
                    'sensory_incidents' => $aimanTrend[$i][2],
                    'dominant_trigger' => $aimanTrend[$i][3],
                ]
            );

            BehaviorLog::updateOrCreate(
                ['child_id' => $nurul->id, 'month_label' => $month],
                [
                    'communication_score' => $nurulTrend[$i][0],
                    'social_score' => $nurulTrend[$i][1],
                    'sensory_incidents' => $nurulTrend[$i][2],
                    'dominant_trigger' => $nurulTrend[$i][3],
                ]
            );

            BehaviorLog::updateOrCreate(
                ['child_id' => $daniel->id, 'month_label' => $month],
                [
                    'communication_score' => $danielTrend[$i][0],
                    'social_score' => $danielTrend[$i][1],
                    'sensory_incidents' => $danielTrend[$i][2],
                    'dominant_trigger' => $danielTrend[$i][3],
                ]
            );
        }
    }
}
