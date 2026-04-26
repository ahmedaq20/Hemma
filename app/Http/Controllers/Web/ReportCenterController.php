<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportCenterService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportCenterController extends Controller
{
    public function __construct(private readonly ReportCenterService $reportCenterService) {}

    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);

        return view('reports.center.index', [
            'pageTitle' => 'مركز التقارير الموحد',
            'filters' => $filters,
            ...$this->reportCenterService->build($filters),
        ]);
    }

    public function print(Request $request): View
    {
        $filters = $this->validateFilters($request);

        return view('reports.center.print', [
            'pageTitle' => 'طباعة مركز التقارير',
            'filters' => $filters,
            ...$this->reportCenterService->build($filters),
        ]);
    }

    public function exportSummary(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $summary = $this->reportCenterService->build($filters)['summary'];

        return response()->streamDownload(function () use ($summary) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['المؤشر', 'القيمة']);
            fputcsv($handle, ['عمليات الإغاثة', $summary['relief_deliveries']]);
            fputcsv($handle, ['عمليات التعليم', $summary['education_attendance']]);
            fputcsv($handle, ['طلبات المطابخ المسلمة', $summary['kitchens_delivered_orders']]);
            fputcsv($handle, ['حركات مخزون المطابخ', $summary['kitchens_inventory_movements']]);
            fputcsv($handle, ['المراسلات', $summary['messages']]);
            fputcsv($handle, ['إجمالي العمليات', $summary['total_operations']]);
            fclose($handle);
        }, 'reports-center-summary.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportActivities(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $activities = $this->reportCenterService->build($filters)['recent_activities'];

        return response()->streamDownload(function () use ($activities) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['النطاق', 'النشاط', 'التفاصيل', 'وقت التنفيذ']);

            foreach ($activities as $activity) {
                fputcsv($handle, [
                    $activity['domain'],
                    $activity['action'],
                    $activity['details'],
                    optional($activity['occurred_at'])->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 'reports-center-activities.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }
}
