<?php

namespace App\Http\Controllers;

use App\Exports\PersonToProjectsExport;
use App\Models\Area;
use App\Models\Cycle;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ProjectController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        $cycles = Cycle::all();
        $areas = Area::all();
        return view('project.index', compact('projects', 'cycles', 'areas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cycle_id' => 'required|exists:cycles,id',
            'beneficiaries_number' => 'required|numeric',
            'beneficiaries_number_for_area.*' => 'required|numeric',
            'beneficiaries_number_for_area' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $totalBeneficiaries = $request->input('beneficiaries_number');
                    $sum = array_sum($value);

                    if ($sum > $totalBeneficiaries) {
                        $fail('يجب أن يكون مجموع المستفيدين في كافة المناطق أقل من أو يساوي إجمالي عدد المستفيدين.');
                    }
                },
            ],
        ]);


        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'cycle_id' => $request->cycle_id,
            'beneficiaries_number' => $request->beneficiaries_number,
            'beneficiaries_number_for_area' => $request->beneficiaries_number_for_area,
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'تم إضافة المشروع بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project = Project::findOrFail($project->id);

        if (Auth::user()->hasRole('مدير النظام')){
            $persons = $project->persons()->get();
        }else{
            $persons = $project->persons()->where('area_id', Auth::user()->area_id)->get();
        }

        return view('project.show', compact('project', 'persons'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cycle_id' => 'required|exists:cycles,id',
            'beneficiaries_number' => 'required|numeric',
            'beneficiaries_number_for_area.*' => 'required|numeric',
            'beneficiaries_number_for_area' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $totalBeneficiaries = $request->input('beneficiaries_number');
                    $sum = array_sum($value);

                    if ($sum > $totalBeneficiaries) {
                        $fail('يجب أن يكون مجموع المستفيدين في كافة المناطق أقل من أو يساوي إجمالي عدد المستفيدين.');
                    }
                },
            ],
        ]);

        $project->update([
            'name' => $request->name,
            'description' => $request->description,
            'cycle_id' => $request->cycle_id,
            'beneficiaries_number' => $request->beneficiaries_number,
            'beneficiaries_number_for_area' => $request->beneficiaries_number_for_area,
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'تم تعديل المشروع بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع بنجاح');
    }

    public function export($id)
    {
        $project = Project::findOrFail($id);

        $persons = $project->persons()->where('area_id', Auth::user()->area_id)->get();

        $personsArray = [];
        $serialNumber = 1;
        foreach ($persons as $person) {
            $personsArray[] = [
                $serialNumber++, $person->id_number, $person->f_name . " " . $person->s_name . " " . $person->g_name . " " . $person->l_name,
            ];
        }
        $export = new PersonToProjectsExport($personsArray);


        if (Auth::user()->area == null){
            $areaName = ' الجميع ';
        }else {
            $areaName = Auth::user()->area->name;
        }

        $fileName = 'مشروع ' . $project->name . ' لمنطقة ' . $areaName . ' ' .Carbon::now()->format('d-m-Y');

        return Excel::download($export, $fileName . '.xlsx');
    }
}
