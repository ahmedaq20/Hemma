<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string|max:255',
            'type' => 'required|string|in:primary,middle,secondary,kindergarten',
            'branch' => 'nullable|string',
            'school_id' => 'required|exists:schools,id',
        ]);

        $room = Room::create([
            'name' => $validated['name'],
            'note' => $validated['note'],
            'number_of_students' => 0,
            'type' => $validated['type'],
            'branch' => $validated['branch'],
            'status' => 'open',
            'school_id' => $validated['school_id'],
        ]);
        return redirect()->back()->with('success', 'Record created successfully!');

    }
}
