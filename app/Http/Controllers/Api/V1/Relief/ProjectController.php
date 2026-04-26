<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\AssignPersonToProjectRequest;
use App\Http\Requests\Relief\BulkAssignBeneficiariesRequest;
use App\Http\Requests\Relief\BulkRemoveBeneficiariesRequest;
use App\Http\Requests\Relief\PreviewProjectAssignmentRequest;
use App\Http\Resources\PersonResource;
use App\Http\Requests\Relief\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Person;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}

    public function store(StoreProjectRequest $request): ProjectResource
    {
        $project = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $limits = $data['area_limits'] ?? [];
            unset($data['area_limits']);

            $project = Project::create($data);
            $project->areaLimits()->createMany($limits);

            return $project->load(['cycle', 'areaLimits']);
        });

        return new ProjectResource($project);
    }

    public function assignPerson(AssignPersonToProjectRequest $request, Project $project): JsonResponse
    {
        $person = Person::findOrFail($request->integer('person_id'));
        $this->projectService->assignPersonToProject($project, $person);

        return response()->json(['message' => __('تم إلحاق المستفيد بالمشروع.')]);
    }

    public function previewAssignments(PreviewProjectAssignmentRequest $request, Project $project)
    {
        $query = $this->projectService->previewBeneficiaries($project, $request->filters());
        $people = $query->paginate();

        return PersonResource::collection($people)->additional([
            'project_id' => $project->id,
            'count' => $people->total(),
        ]);
    }

    public function assignBeneficiaries(BulkAssignBeneficiariesRequest $request, Project $project): JsonResponse
    {
        $method = $request->string('assignment_method')->toString();

        $result = $method === 'manual'
            ? $this->projectService->assignBeneficiariesToProject($project, $request->input('beneficiary_ids', []), $request->filters())
            : $this->projectService->assignBeneficiariesByFilters($project, $request->filters());

        return response()->json([
            'message' => __('تم تنسيب المستفيدين بنجاح.'),
            'result' => $result,
        ]);
    }

    public function removeBeneficiaries(BulkRemoveBeneficiariesRequest $request, Project $project): JsonResponse
    {
        $result = $this->projectService->removeBeneficiariesFromProject($project, $request->input('beneficiary_ids', []));

        return response()->json([
            'message' => __('تمت إزالة المستفيدين من المشروع.'),
            'result' => $result,
        ]);
    }
}
