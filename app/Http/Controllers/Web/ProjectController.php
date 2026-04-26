<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\UpdateProjectRequest;
use App\Models\Area;
use App\Models\Cycle;
use App\Models\Person;
use App\Models\Project;
use App\Services\ActivityLogService;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectService $projectService,
        private readonly ActivityLogService $activityLog
    ) {}

    public function index(): View
    {
        return view('relief.projects.index', [
            'projects' => Project::with(['cycle', 'areaLimits.area', 'closer'])->withCount(['people', 'aidHistories'])->latest()->get(),
            'projectStatusLabels' => config('massar.project_status_labels'),
        ]);
    }

    public function create(): View
    {
        return view('relief.projects.form', $this->formPayload(new Project(), 'إضافة مشروع', route('relief.projects.store'), 'POST'));
    }

    public function store(UpdateProjectRequest $request): RedirectResponse
    {
        $this->persistProject(new Project(), $request->validated(), 'project.created.web');

        return redirect()->route('relief.projects.index')->with('status', 'تم إنشاء المشروع.');
    }

    public function edit(Project $project): View
    {
        return view('relief.projects.form', $this->formPayload($project->load(['areaLimits', 'people']), 'تعديل المشروع', route('relief.projects.update', $project), 'PUT'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->persistProject($project, $request->validated(), 'project.updated.web');

        return redirect()->route('relief.projects.index')->with('status', 'تم تحديث المشروع.');
    }

    public function assignPerson(Project $project): RedirectResponse
    {
        $data = request()->validate(['person_id' => ['required', 'exists:people,id']]);
        $person = Person::findOrFail($data['person_id']);
        $this->projectService->assignPersonToProject($project, $person);

        return redirect()->route('relief.projects.edit', $project)->with('status', 'تم إلحاق المستفيد بالمشروع.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $old = $project->toArray();
        $project->delete();
        $this->activityLog->log('project.deleted.web', null, $old, null);

        return redirect()->route('relief.projects.index')->with('status', 'تم حذف المشروع.');
    }

    public function close(Project $project): RedirectResponse
    {
        abort_unless(request()->user()?->can('close-project'), 403);

        $this->projectService->closeProject($project, request()->user(), 'manual');

        return redirect()->route('relief.projects.index')->with('status', 'تم إغلاق المشروع.');
    }

    private function formPayload(Project $project, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'project' => $project,
            'cycles' => Cycle::orderBy('name')->get(),
            'areas' => Area::orderBy('name')->get(),
            'people' => Person::orderBy('first_name')->get(),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }

    private function persistProject(Project $project, array $data, string $action): void
    {
        DB::transaction(function () use ($project, $data, $action) {
            $old = $project->exists ? $project->load('areaLimits')->toArray() : null;
            $limits = collect($data['area_limits'] ?? [])->filter(fn ($limit) => filled($limit['area_id'] ?? null));
            unset($data['area_limits']);

            $project->fill($data)->save();
            $project->areaLimits()->delete();
            $project->areaLimits()->createMany($limits->values()->all());

            $this->activityLog->log($action, $project, $old, $project->load('areaLimits')->toArray());
        });
    }
}
