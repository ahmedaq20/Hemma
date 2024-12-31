<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController
{
    public function store(Request $request)
    {
//        dd($request->all());

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string|max:255',
            'type' => 'required|string|in:primary,middle,secondary',
            'branch' => 'nullable|string',
            'school_id' => 'required|exists:schools,id',
        ]);

        // Create the record
        $room = Room::create([
            'name' => $validated['name'],
            'note' => $validated['note'],
            'number_of_students' => 0,
            'type' => $validated['type'],
            'branch' => $validated['branch'],
            'status' => 'open',
            'school_id' => $validated['school_id'],
            ]);



        // Return a response
        return redirect()->back()->with('success', 'Record created successfully!');

    }
}
