<?php

namespace App\Http\Controllers;

use App\Models\Kitchen;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KitchenController
{
    /**
     * Display a kitchens page.
     */
    public function index()
    {
        $users = User::all();
        $resources = Resource::all();
        return view('dashboard.kitchens.kitchens.index', compact('users', 'resources'));
    }

    /**
     * Get a listing of the kitchens.
     */
    public function getKitchensJson(): JsonResponse
    {
        $kitchens = Kitchen::with('chef:id,name')->get();
        return response()->json($kitchens);
    }

    /**
     * Store a newly created kitchens in storage.
     */
    public function store(Request $request) : JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'chef_id' => 'required|exists:users,id',
            'chef_phone' => 'required|string',
        ]);

        Kitchen::create($validated);
        return response()->json(['success' => 'Done Successfully']) ;
    }

    /**
     * Update the specified kitchens in storage.
     */
    public function update(Request $request, Kitchen $kitchen) : JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'chef_id' => 'required|exists:users,id',
            'chef_phone' => 'required|string',
        ]);

        $kitchen->update($validated);
        return response()->json(['success' => 'Done Successfully']) ;
    }

    /**
     * Remove the specified kitchens from storage.
     */
    public function destroy($id) : JsonResponse
    {
        Kitchen::findOrFail($id)->delete();
        return response()->json(['success' => 'Done Successfully']) ;
    }
}
