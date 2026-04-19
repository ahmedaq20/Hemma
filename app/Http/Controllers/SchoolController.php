<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Room;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolController
{
    public function index()
    {
        $users = User::whereHas('roles', function($query) {
            $query->where('name', 'مدير مدرسة فني');
        })->get(['id', 'name']);

        if (Auth::user()->hasRole('مدير النظام')){
            $schools = School::with('user:id,name')->get();
        }else{
            $schools = School::where('user_id', Auth::user()->id)->with('user:id,name')->get();
        }

        return view('dashboard.edu.school.index', compact('users','schools'));

    }

    public function getSchoolsJson(): JsonResponse
    {
        if (Auth::user()->hasRole('مدير النظام')){
            $schools = School::with('user:id,name')->get();
        }else{
            $schools = School::where('user_id', Auth::user()->id)->with('user:id,name')->get();
        }

        return response()->json($schools);
    }

    public function show($id)
    {
        $school = School::findOrFail($id);

        if (!Auth::user()->hasRole('مدير النظام') && $school->user_id !== Auth::id()) {
            abort(403);
        }

        $rooms = Room::where('school_id', $id)->get();
        return view('dashboard.edu.school.details.overview', compact('school', 'rooms'));
    }

    public function store(Request $request): JsonResponse
    {
//        dd($request->all());
        $newSchool = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
            'logo' => 'nullable|string', // add validate for image size and type
            'status' => 'required|string|in:active,inactive',
            'user_id' => 'required|exists:users,id',
        ]);

        $school = School::create($newSchool);

//        Room::create([
//            'number_of_students' => 0,
//            'status' => 'open',
//            'school_id' => $school->id,
//        ]);

//        $user = User::findOrFail($newSchool['user_id']);
//        $user?->assignRole('مدير مدرسة فني');

        return response()->json(['success' => 'Done Successfully']) ;
    }

    public function destroy($id): JsonResponse
    {
        $school = School::findOrFail($id);

        if (!Auth::user()->hasRole('مدير النظام') && $school->user_id !== Auth::id()) {
            abort(403);
        }

        $school->delete();
        return response()->json(['success' => 'تم حذف بنجاح']);
    }
}
