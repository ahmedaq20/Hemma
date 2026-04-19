<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use App\Models\Person;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PersonsToProjectController
{
    public function index(){
        $cycles = Cycle::all();

        if (Auth::user()->hasRole('مدير النظام')){
            $persons = Person::all();
        }else{
            $persons = Person::where('area_id', Auth::user()->area_id)->get();
        }
        return view('personsToProject.index', compact('cycles', 'persons'));
    }

    public function getProjects($cycleId)
    {
        $projects = Project::where('cycle_id', $cycleId)->get();
        return response()->json($projects);
    }

    public function getBeneficiaries($projectId) {
        $project = Project::findOrFail($projectId);
        return response()->json(['beneficiaries_number' => $project->beneficiaries_number]);
    }

    public function store(Request $request){

        $validatedData = $request->validate([
            'project_id' => 'required|integer|exists:projects,id',
            'persons'    => 'required|array|min:1',
            'persons.*'  => 'required|integer|exists:people,id',
        ]);

        $project_id = $validatedData['project_id'];
        $persons    = array_unique($validatedData['persons']);

        $project = Project::findOrFail($project_id);

        // Enforce beneficiaries cap
        $currentCount = DB::table('projects_persons')
            ->where('project_id', $project_id)
            ->count();

        if ($project->beneficiaries_number !== null &&
            ($currentCount + count($persons)) > $project->beneficiaries_number) {
            return redirect()->back()
                ->withErrors(['persons' => 'عدد المستفيدين المحددين يتجاوز الحد المسموح به للمشروع (' . $project->beneficiaries_number . ')']);
        }

        // Skip persons already enrolled in this project
        $alreadyEnrolled = DB::table('projects_persons')
            ->where('project_id', $project_id)
            ->whereIn('person_id', $persons)
            ->pluck('person_id')
            ->all();

        $newPersons = array_values(array_diff($persons, $alreadyEnrolled));

        if (empty($newPersons)) {
            return redirect()->back()
                ->with('info', 'جميع المستفيدين المحددين مضافون بالفعل إلى هذا المشروع');
        }

        $data = [];
        $now  = now();
        foreach ($newPersons as $person_id) {
            $data[] = [
                'project_id' => $project_id,
                'person_id'  => $person_id,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::transaction(function () use ($data) {
            DB::table('projects_persons')->insert($data);
        });

        return redirect()->back()
            ->with('success', 'تمت إضافة ' . count($newPersons) . ' مستفيد للمشروع بنجاح');
    }

}
