<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use Illuminate\Http\Request;

class CycleController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cycles = Cycle::all();
        return view('cycle.index', compact('cycles'));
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
        ]);

        $cycle = Cycle::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('cycles.index')
            ->with('success', 'تم إضافة الدورة بنجاح');

    }

    /**
     * Display the specified resource.
     */
    public function show(Cycle $cycle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cycle $cycle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cycle $cycle)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $cycle->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('cycles.index')
            ->with('success', 'تم تعديل الدورة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cycle $cycle)
    {
        $cycle->delete();
        return redirect()->route('cycles.index')
            ->with('success', 'تم حذف الدورة بنجاح');
    }
}
