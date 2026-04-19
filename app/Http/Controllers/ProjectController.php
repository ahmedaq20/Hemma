<?php

namespace App\Http\Controllers;

use App\Exports\PersonToProjectsExport;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Area;
use App\Models\Cycle;
use App\Models\Project;
use App\Services\ProjectService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ProjectController extends Controller
{
    public function __construct(
        private ProjectService $projectService
    ) {}

    /**
     * Display a listing of the resources.
     */
    public function index()
    {
        $projects = Project::all();
        $cycles = Cycle::all();
        $areas = Area::all();

        return view('project.index', compact('projects', 'cycles', 'areas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $project = $this->projectService->create($request->all());

        if (!$project) {
            return Redirect::back()->withInput();
        }

        return redirect()->route('projects.index')
            ->with('success', 'تم إضافة المشروع بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $user = Auth::user();
        $areaId = $user->hasRole('مدير النظام') ? null : $user->area_id;

        $project = $this->projectService->getProjectWithPersons($project->id, $areaId);

        if (!$project) {
            return redirect()->route('projects.index')
                ->with('error', 'المشروع غير موجود');
        }

        return view('project.show', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $updated = $this->projectService->update($project->id, $request->all());

        if (!$updated) {
            return redirect()->back()->withInput();
        }

        return redirect()->route('projects.index')
            ->with('success', 'تم تعديل المشروع بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'تم حذف المشروع بنجاح');
    }

    /**
     * Export project beneficiaries to Excel.
     */
    public function export($id)
    {
        $project = Project::findOrFail($id);
        $user = Auth::user();

        $persons = $project->persons()
            ->when(!$user->hasRole('مدير النظام'), fn($q) => $q->where('area_id', $user->area_id))
            ->get();

        $personsArray = $persons->map(fn($person, $index) => [
            $index + 1,
            $person->id_number,
            $person->f_name . " " . $person->s_name . " " . $person->g_name . " " . $person->l_name,
        ])->toArray();

        $export = new PersonToProjectsExport($personsArray);

        $areaName = $user->area?->name ?? 'الجميع';
        $fileName = 'مشروع ' . $project->name . ' لمنطقة ' . $areaName . ' ' . Carbon::now()->format('d-m-Y');

        return Excel::download($export, $fileName . '.xlsx');
    }
}
