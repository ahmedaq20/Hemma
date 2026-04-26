<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResourceController
{
    /**
     * Display a listing of the resources.
     */
    public function index()
    {
        return view('dashboard.kitchens.resources.index');
    }

    public function getResourceJson(): JsonResponse
    {
        $resources = Resource::all();
        return response()->json($resources);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:food,equipment,other',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        Resource::create($validated);
        return response()->json(['success' => 'Done Successfully']) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resource $resource) : JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:food,equipment,other',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        $resource->update($validated);
        return response()->json(['success' => 'Done Successfully']) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) : JsonResponse
    {
        Resource::findOrFail($id)->delete();
        return response()->json(['success' => 'Done Successfully']) ;
    }
}
