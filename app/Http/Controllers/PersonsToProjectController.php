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
            'beneficiaries_number' => 'required|integer',
            'persons' => 'required|array',
            'persons.*' => 'required|integer|exists:people,id',
        ]);

        $project_id = $validatedData['project_id'];
        $persons = $validatedData['persons'];

        $data = [];
        foreach ($persons as $person_id) {
            $data[] = [
                'project_id' => $project_id,
                'person_id' => $person_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

//        dd($data);
        DB::table('projects_persons')->insert($data);

        return redirect()->back();

    }

}
