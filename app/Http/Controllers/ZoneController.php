<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ZoneController
{
    public function index()
    {
        $zones = Zone::all();
        $areas = Area::all();
        return view('dashboard.area.zone', compact('zones', 'areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
            'delegate_name' => 'required|string|max:255',
            'area_id' => 'required|exists:areas,id',
        ]);

        $room = Zone::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'note' => $validated['note'],
            'status' => 'active',
            'number_of_persons' => 0,
            'delegate_name' => $validated['delegate_name'],
            'area_id' => $validated['area_id'],
        ]);
        return redirect()->back()->with('success', 'Record created successfully!');

    }
}
