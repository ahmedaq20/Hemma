<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Cycle;
use App\Models\Project;
use Illuminate\Http\Request;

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
        ]);

        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'cycle_id' => $request->cycle_id,
            'beneficiaries_number' => $request->beneficiaries_number,
        ]);

        return redirect()->route('projects.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
}
