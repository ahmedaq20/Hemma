<?php

namespace App\Http\Controllers;

use App\Models\Area;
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
    public function index(Request $request): View
    {
        $areas = Area::all();

        $i = 0;
        return view('dashboard.area.index', compact('areas', 'i'));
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
    public function show($id): View
    {
        //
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
