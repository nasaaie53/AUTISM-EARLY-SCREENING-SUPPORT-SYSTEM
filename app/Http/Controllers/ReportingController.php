<?php

namespace App\Http\Controllers;

use App\Models\ReportComment;
use App\Services\ReportingAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportingController extends Controller
{
    public function __construct(
        private readonly ReportingAnalyticsService $analyticsService
    ) {}

    public function index(): RedirectResponse
    {
        return to_route('reporting.parent');
    }

    /**
     * Parent / Caregiver Reporting & Analytics Dashboard
     */
    public function parentDashboard(Request $request): View
    {
        $data = $this->analyticsService->getParentDashboardData(
            $request->query('period', '6m')
        );

        $ngoComments = collect();
        $editingComment = null;

        if (Schema::hasTable('report_comments')) {
            $childCode = $data['child']['code'] ?? '';
            $childName = $data['child']['name'] ?? '';

            $ngoComments = ReportComment::query()
                ->where(function ($query) use ($childCode, $childName) {
                    if ($childCode !== '') {
                        $query->where('report_code', $childCode);
                    }
                    if ($childName !== '') {
                        $query->orWhere('child_name', $childName);
                    }
                })
                ->latest()
                ->get();

            if ($request->filled('edit')) {
                $editingComment = ReportComment::find($request->query('edit'));
            }
        }

        return view('reporting.parent', array_merge($data, [
            'ngoComments' => $ngoComments,
            'editingComment' => $editingComment,
            'activeRole' => 'parent',
        ]));
    }

    /**
     * NGO Reporting & Analytics Dashboard
     */
    public function ngoDashboard(Request $request): View
    {
        $data = $this->analyticsService->getNgoDashboardData(
            $request->query('period', '6m'),
            $request->query('risk', 'all'),
            $request->query('search')
        );

        $data['reports'] = $this->attachLatestComments($data['reports']);

        $childComments = collect();
        $editingComment = null;

        if ($data['selectedChildDashboard'] !== null) {
            $childCode = $data['selectedChildDashboard']['child']['code'];
            $childName = $data['selectedChildDashboard']['child']['name'];
            $matched = collect($data['reports'])->firstWhere('code', $childCode);

            $data['selectedChildDashboard']['child']['comment'] = $matched['comment']
                ?? $data['selectedChildDashboard']['child']['default_comment'];

            if (Schema::hasTable('report_comments')) {
                $childComments = ReportComment::query()
                    ->where('report_code', $childCode)
                    ->orWhere('child_name', $childName)
                    ->latest()
                    ->get();

                if ($request->filled('edit')) {
                    $editingComment = ReportComment::find($request->query('edit'));
                }
            }
        }

        return view('reporting.ngo', array_merge($data, [
            'childComments' => $childComments,
            'editingComment' => $editingComment,
            'activeRole' => 'ngo',
        ]));
    }

    /**
     * Create Comment (menyokong kedua-dua interface NGO dan Parent)
     */
    public function storeReportComment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_code' => ['required', 'string', 'max:50'],
            'child_name' => ['nullable', 'string', 'max:120'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $isParent = $request->input('source', $request->query('source')) === 'parent';

        if (Schema::hasTable('report_comments')) {
            $matchedReport = collect($this->analyticsService->getSampleReports())
                ->firstWhere('code', $validated['report_code']);

            ReportComment::create([
                'report_code' => $validated['report_code'],
                'child_name' => $validated['child_name'] ?? ($matchedReport['child_name'] ?? 'Unknown Child'),
                'author_name' => auth()->user()->name ?? ($isParent ? 'Parent / Caregiver' : 'NGO Coordinator'),
                'category' => $isParent ? 'Parent Note' : 'NGO Note',
                'comment' => $validated['comment'],
            ]);
        }

        if ($isParent) {
            return to_route('reporting.parent', [
                'period' => $request->query('period', '6m'),
            ])->with('success', 'Comment created successfully.');
        }

        return to_route('reporting.ngo', array_filter([
            'search' => $request->query('search', $validated['child_name'] ?? null),
            'period' => $request->query('period', '6m'),
        ]))->with('success', 'Comment created and sent to Parent Interface.');
    }

    /**
     * Update Comment sedia ada (NGO & Parent)
     */
    public function updateReportComment(Request $request, ReportComment $reportComment): RedirectResponse
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $isParent = $request->input('source', $request->query('source')) === 'parent';

        $reportComment->update([
            'comment' => $validated['comment'],
        ]);

        if ($isParent) {
            return to_route('reporting.parent', [
                'period' => $request->query('period', '6m'),
            ])->with('success', 'Comment updated successfully.');
        }

        return to_route('reporting.ngo', array_filter([
            'search' => $request->query('search', $reportComment->child_name),
            'period' => $request->query('period', '6m'),
        ]))->with('success', 'Comment updated successfully.');
    }

    /**
     * Delete Comment sedia ada (NGO & Parent)
     */
    public function destroyReportComment(Request $request, ReportComment $reportComment): RedirectResponse
    {
        $isParent = $request->input('source', $request->query('source')) === 'parent';
        $childName = $request->query('search', $reportComment->child_name);

        $reportComment->delete();

        if ($isParent) {
            return to_route('reporting.parent', [
                'period' => $request->query('period', '6m'),
            ])->with('success', 'Comment deleted successfully.');
        }

        return to_route('reporting.ngo', array_filter([
            'search' => $childName,
            'period' => $request->query('period', '6m'),
        ]))->with('success', 'Comment deleted successfully.');
    }

    /**
     * Extract to PDF
     */
    public function extractPdf(Request $request): View
    {
        $period = $request->query('period', '6m');
        $generatedAt = now()->format('d M Y, h:i A');

        if ($request->filled('report')) {
            $childData = $this->analyticsService->getParentDashboardData($period, $request->query('report'));
            $allWithComments = $this->attachLatestComments($this->analyticsService->getSampleReports());
            $matched = collect($allWithComments)->firstWhere('code', $childData['child']['code']);

            $childData['child']['comment'] = $matched['comment'] ?? $childData['child']['default_comment'];
            $childData['generatedAt'] = $generatedAt;

            return view('reporting.pdf-child', $childData);
        }

        $data = $this->analyticsService->getNgoDashboardData(
            $period,
            $request->query('risk', 'all'),
            $request->query('search')
        );

        $data['reports'] = $this->attachLatestComments($data['reports']);
        $data['generatedAt'] = $generatedAt;

        return view('reporting.pdf-general', $data);
    }

    /**
     * Extract to CSV
     */
    public function extractCsv(Request $request): StreamedResponse
    {
        $data = $this->analyticsService->getNgoDashboardData(
            $request->query('period', '6m'),
            $request->query('risk', 'all'),
            $request->query('search')
        );

        $reports = $this->attachLatestComments($data['reports']);

        if ($request->filled('report')) {
            $reports = array_values(array_filter(
                $reports,
                fn (array $row) => $row['code'] === $request->query('report')
            ));
        }

        $filename = $request->filled('report')
            ? 'autismcare-' . strtolower($request->query('report')) . '.csv'
            : 'autismcare-ngo-reports-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($reports) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Report ID', 'Child Name', 'Age', 'State', 'Risk Level', 'Date', 'Comment']);

            foreach ($reports as $row) {
                fputcsv($handle, [
                    $row['code'],
                    $row['child_name'],
                    $row['age'],
                    $row['state'] ?? '-',
                    $row['risk_level'],
                    $row['date'],
                    $row['comment'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Halaman Placeholder untuk 6 modul lain
     */
    public function placeholder(string $module): View
    {
        $modules = [
            'screening' => 'Screening',
            'behavior' => 'Behavior Monitoring',
            'profile' => 'Profile Management',
            'centre' => 'Special Education Centre',
            'appointments' => 'Appointment Scheduling',
            'community' => 'Community Group',
        ];

        return view('modules.placeholder', [
            'moduleKey' => $module,
            'moduleTitle' => $modules[$module] ?? 'Module',
        ]);
    }

    private function attachLatestComments(array $reports): array
    {
        if (! Schema::hasTable('report_comments')) {
            return array_map(function (array $row) {
                $row['comment'] = $row['default_comment'];
                return $row;
            }, $reports);
        }

        $savedComments = ReportComment::query()
            ->latest('updated_at')
            ->get()
            ->unique('report_code')
            ->keyBy('report_code');

        return array_map(function (array $row) use ($savedComments) {
            $record = $savedComments->get($row['code']);
            $row['comment'] = $record ? $record->comment : $row['default_comment'];
            return $row;
        }, $reports);
    }
}