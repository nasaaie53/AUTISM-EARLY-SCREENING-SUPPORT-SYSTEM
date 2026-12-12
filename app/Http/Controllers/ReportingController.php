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
     * Interface 1: Parent / Caregiver Dashboard (Own Child Only)
     */
    public function parentDashboard(Request $request): View
    {
        $data = $this->analyticsService->getParentDashboardData(
            period: $request->query('period', '6m')
        );

        $ngoRemarks = Schema::hasTable('report_comments')
            ? ReportComment::where('child_name', 'like', '%Aiman Hakim%')->latest()->get()
            : collect();

        return view('reporting.parent', array_merge($data, [
            'ngoRemarks' => $ngoRemarks,
            'activeRole' => 'parent',
        ]));
    }

    /**
     * Interface 2: NGO Dashboard (All Children + Behavior Trend Analysis)
     */
    public function ngoDashboard(Request $request): View
    {
        $data = $this->analyticsService->getNgoDashboardData(
            period: $request->query('period', '6m'),
            category: $request->query('category', 'all'),
            search: $request->query('search')
        );

        $commentsCount = Schema::hasTable('report_comments')
            ? ReportComment::count()
            : 0;

        return view('reporting.ngo', array_merge($data, [
            'commentsCount' => $commentsCount,
            'activeRole' => 'ngo',
        ]));
    }

    /**
     * NGO Export Report Preview + Full Comment CRUD (Read)
     */
    public function exportReport(Request $request): View
    {
        $data = $this->analyticsService->getNgoDashboardData(
            period: $request->query('period', '6m'),
            category: $request->query('category', 'all'),
            search: $request->query('search')
        );

        $tableReady = Schema::hasTable('report_comments');
        $comments = $tableReady ? ReportComment::latest()->get() : collect();
        $editingComment = ($tableReady && $request->filled('edit'))
            ? ReportComment::find($request->query('edit'))
            : null;

        return view('reporting.export', array_merge($data, [
            'comments' => $comments,
            'editingComment' => $editingComment,
            'tableReady' => $tableReady,
            'activeRole' => 'ngo',
        ]));
    }

    /**
     * CRUD: Create Comment
     */
    public function storeComment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_code' => ['required', 'string', 'max:50'],
            'child_name' => ['required', 'string', 'max:120'],
            'author_name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:Observation,Follow-up,Recommendation,Milestone'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        ReportComment::create($validated);

        return to_route('reporting.ngo.export', $request->only(['period', 'category', 'search']))
            ->with('status', 'NGO comment added successfully.');
    }

    /**
     * CRUD: Update Comment
     */
    public function updateComment(Request $request, ReportComment $reportComment): RedirectResponse
    {
        $validated = $request->validate([
            'report_code' => ['required', 'string', 'max:50'],
            'child_name' => ['required', 'string', 'max:120'],
            'author_name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:Observation,Follow-up,Recommendation,Milestone'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $reportComment->update($validated);

        return to_route('reporting.ngo.export', $request->only(['period', 'category', 'search']))
            ->with('status', 'NGO comment updated successfully.');
    }

    /**
     * CRUD: Delete Comment
     */
    public function destroyComment(Request $request, ReportComment $reportComment): RedirectResponse
    {
        $reportComment->delete();

        return to_route('reporting.ngo.export', $request->only(['period', 'category', 'search']))
            ->with('status', 'NGO comment deleted successfully.');
    }

    /**
     * NGO CSV Download (Includes Child Reports + NGO Comments)
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->analyticsService->getNgoDashboardData(
            period: $request->query('period', '6m'),
            category: $request->query('category', 'all'),
            search: $request->query('search')
        );

        $comments = Schema::hasTable('report_comments')
            ? ReportComment::latest()->get()
            : collect();

        $filename = 'ngo-autism-analytics-report-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data, $comments) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['=== ALL CHILDREN ANALYTICS SUMMARY ===']);
            fputcsv($handle, ['Report Code', 'Child Name', 'Module', 'Date', 'Score / Metric', 'Status', 'Summary']);

            foreach ($data['reports'] as $row) {
                fputcsv($handle, [
                    $row['code'],
                    $row['child_name'],
                    $row['module'],
                    $row['date'],
                    $row['score'],
                    $row['status'],
                    $row['summary'],
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['=== NGO COMMENTS & CASE REMARKS ===']);
            fputcsv($handle, ['Comment ID', 'Report Code', 'Child Name', 'Officer Name', 'Category', 'Comment', 'Last Updated']);

            foreach ($comments as $item) {
                fputcsv($handle, [
                    'CMT-' . $item->id,
                    $item->report_code,
                    $item->child_name,
                    $item->author_name,
                    $item->category,
                    $item->comment,
                    $item->updated_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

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
}