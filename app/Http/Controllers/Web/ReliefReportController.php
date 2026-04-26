<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Cycle;
use App\Models\Project;
use App\Services\ReliefReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReliefReportController extends Controller
{
    public function __construct(private readonly ReliefReportService $reliefReportService) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'cycle_id' => ['nullable', 'exists:cycles,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'project_status' => ['nullable', 'in:open,closed'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return view('reports.relief.index', [
            'pageTitle' => 'تقارير الإغاثة',
            'filters' => $filters,
            'cycles' => Cycle::orderBy('name')->get(),
            'projects' => Project::with('cycle')->orderBy('name')->get(),
            'areas' => Area::orderBy('name')->get(),
            'projectStatusLabels' => config('massar.project_status_labels'),
            ...$this->reliefReportService->build($filters),
        ]);
    }

    public function project(Request $request, Project $project): View
    {
        $filters = $request->validate([
            'area_id' => ['nullable', 'exists:areas,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return view('reports.relief.project', [
            'pageTitle' => 'تقرير المشروع',
            'project' => $project,
            'filters' => $filters,
            'areas' => Area::orderBy('name')->get(),
            'projectStatusLabels' => config('massar.project_status_labels'),
            ...$this->reliefReportService->buildProjectDetail($project, $filters),
        ]);
    }

    public function exportProjects(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'cycle_id' => ['nullable', 'exists:cycles,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'project_status' => ['nullable', 'in:open,closed'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $report = $this->reliefReportService->build($filters);
        $rows = $report['project_performance'];
        $statusLabels = config('massar.project_status_labels');

        return response()->streamDownload(function () use ($rows, $statusLabels) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['المشروع', 'الدورة', 'الحالة', 'المنسبون', 'المسلم لهم', 'المتبقي', 'نسبة الإنجاز', 'نوع الإغلاق', 'وقت الإغلاق']);

            foreach ($rows as $project) {
                fputcsv($handle, [
                    $project->name,
                    $project->cycle?->name ?? '',
                    $statusLabels[$project->status] ?? $project->status,
                    $project->assigned_count,
                    $project->delivered_count,
                    $project->remaining_count,
                    $project->delivery_rate.'%',
                    $project->status === 'closed' ? ($project->closed_reason === 'manual' ? 'إغلاق يدوي' : 'إغلاق تلقائي') : '',
                    optional($project->closed_at)->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, 'relief-projects-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function print(Request $request): View
    {
        $filters = $request->validate([
            'cycle_id' => ['nullable', 'exists:cycles,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'project_status' => ['nullable', 'in:open,closed'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return view('reports.relief.print', [
            'pageTitle' => 'طباعة تقرير الإغاثة',
            'filters' => $filters,
            'projectStatusLabels' => config('massar.project_status_labels'),
            ...$this->reliefReportService->build($filters),
        ]);
    }
}
