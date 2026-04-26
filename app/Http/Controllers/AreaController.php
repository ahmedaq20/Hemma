<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Person;
use App\Models\Project;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\AreaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AreaController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
    {
        $areas = Area::all();

        return view('dashboard.area.index', compact('areas'));
    }

    public function getAreaJson(): JsonResponse
    {
        $areas = Area::all();
        return response()->json($areas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $area = new Area();

        return view('area.create', compact('area'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AreaRequest $request): RedirectResponse
    {
        Area::create($request->validated());

        return Redirect::route('areas.index')
            ->with('success', ' تم إضافة منطقة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): \Illuminate\Contracts\View\View
    {
        $area = Area::find($id);
        return view('dashboard.area.show', compact('area'));
    }

    public function relief($id): \Illuminate\Contracts\View\View
    {
        $area = Area::find($id);
        $projects = Project::all();
        return view('dashboard.area.details.relief', compact('area', 'projects'));
    }
    public function getAreaPersonsJson($id): JsonResponse
    {
        $area = Area::find($id);
        $persons = $area->persons;
        return response()->json($persons);
    }
    public function edu($id): \Illuminate\Contracts\View\View
    {
        $area = Area::find($id);
        $userIds = User::role('مدير مدرسة فني')->where('area_id', $area->id)->pluck('id');
        $schools = School::whereIn('user_id', $userIds)->get();
        return view('dashboard.area.details.edu', compact('area', 'schools'));
    }
    public function users($id): \Illuminate\Contracts\View\View
    {
        $area = Area::find($id);
        $users = User::where('area_id', $area->id)->with('roles:id,name')->get();
        return view('dashboard.area.details.users', compact('area', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $area = Area::find($id);

        return view('area.edit', compact('area'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AreaRequest $request, Area $area): RedirectResponse
    {
        $area->update($request->validated());

        return Redirect::route('areas.index')
            ->with('success', 'تم تعديل منطقة بنجاح');
    }

    public function destroy($id): RedirectResponse
    {
        Area::find($id)->delete();

        return Redirect::route('areas.index')
            ->with('success', 'تم حذف منطقة بنجاح');
    }
}
