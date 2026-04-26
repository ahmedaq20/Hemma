<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\BulkAssignBeneficiariesRequest;
use App\Http\Requests\Relief\BulkRemoveBeneficiariesRequest;
use App\Http\Requests\Relief\PreviewProjectAssignmentRequest;
use App\Models\Area;
use App\Models\Project;
use App\Models\Zone;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectAssignmentController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}

    public function index(PreviewProjectAssignmentRequest $request): View
    {
        $data = $request->validated();
        $project = isset($data['project_id']) ? Project::with(['cycle', 'areaLimits.area'])->find($data['project_id']) : null;
        $assignmentMethod = $data['assignment_method'] ?? 'location';
        $filters = $request->filters();

        $preview = null;
        $previewCount = 0;
        $assignedPeople = null;

        if ($project) {
            $previewQuery = $this->projectService->previewBeneficiaries($project, $filters);
            $preview = $previewQuery->get();
            $previewCount = $preview->count();

            $assignedPeople = $project->people()
                ->with(['area', 'zone', 'health'])
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get();
        }

        return view('relief.projects.bulk-assignment', [
            'pageTitle' => 'تنسيب المستفيدين للمشاريع',
            'projects' => Project::with('cycle')->orderBy('name')->get(),
            'project' => $project,
            'areas' => Area::orderBy('name')->get(),
            'zones' => Zone::orderBy('name')->get(),
            'preview' => $preview,
            'previewCount' => $previewCount,
            'assignedPeople' => $assignedPeople,
            'assignmentMethod' => $assignmentMethod,
            'activeFilters' => $filters,
            'healthStatuses' => config('massar.health_statuses'),
            'healthStatusLabels' => config('massar.health_status_labels'),
            'damageTypes' => config('massar.damage_types'),
            'damageTypeLabels' => config('massar.damage_type_labels'),
            'maritalStatuses' => config('massar.marital_statuses'),
            'maritalStatusLabels' => config('massar.marital_status_labels'),
            'personStatusLabels' => config('massar.person_status_labels'),
        ]);
    }

    public function store(BulkAssignBeneficiariesRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->integer('project_id'));
        $method = $request->string('assignment_method')->toString();

        $result = $method === 'manual'
            ? $this->projectService->assignBeneficiariesToProject($project, $request->input('beneficiary_ids', []), $request->filters())
            : $this->projectService->assignBeneficiariesByFilters($project, $request->filters());

        return redirect()
            ->route('relief.projects.assignments.index', array_merge([
                'project_id' => $project->id,
                'assignment_method' => $method,
            ], $request->filters()))
            ->with('status', __('تم تنسيب :count مستفيد/ة إلى المشروع.', ['count' => $result['assigned_count']]));
    }

    public function destroy(BulkRemoveBeneficiariesRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->integer('project_id'));
        $result = $this->projectService->removeBeneficiariesFromProject($project, $request->input('beneficiary_ids', []));

        return redirect()
            ->route('relief.projects.assignments.index', ['project_id' => $project->id, 'assignment_method' => 'manual'])
            ->with('status', __('تمت إزالة :count مستفيد/ة من المشروع.', ['count' => $result['removed_count']]));
    }
}
