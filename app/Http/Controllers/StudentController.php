<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController
{
    public function index()
    {
        $schools = School::where('user_id', Auth::user()->id)->with('user:id,name')->get();
        return view('dashboard.edu.student.index', compact('schools'));

    }

    public function getStudentsJson(): JsonResponse
    {
        if (Auth::user()->hasRole('مدير النظام')){
            $students = Student::with('school:id,name')->get();
        }else{
            $schoolIds = School::where('user_id', Auth::user()->id)->pluck('id');
            $students = Student::with('school:id,name')->whereIn('school_id', $schoolIds)->get();
        }
        return response()->json($students);
    }

    public function store(Request $request): JsonResponse
    {

        $newStudent = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'id_number' => 'required|string|max:9|unique:students,id_number',
            'dob' => 'required|string|max:255',
            'old_school' => 'nullable|string|max:255',
            'last_address' => 'nullable|string|max:255',
            'new_address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:10',
            'branch' => 'required|string',
            'school_id' => 'required|exists:schools,id',
            'gender' => 'required|in:male,female',
            'level'  => 'required|integer|min:1|max:12',

        ]);

        $school = School::where('id', $newStudent['school_id'])->first();

        $lastOpenRoom = $school->rooms()
            ->where('status', 'open')
            ->latest()
            ->first();

        if ($lastOpenRoom) {
            $newStudent['room_id'] = $lastOpenRoom ? $lastOpenRoom->id : null;
            $lastOpenRoom->increment('number_of_students');
            if ($lastOpenRoom->number_of_students === 45) {
                $lastOpenRoom->status = 'closed';
                $lastOpenRoom->save();
            }
        } else {
            $newRom = Room::create([
                'number_of_students' => 0,
                'status' => 'open',
                'school_id' => $school->id,
            ]);
            $newStudent['room_id'] = $newRom ? $newRom->id : null;
            $newRom->increment('number_of_students');
        }


        $student = Student::create($newStudent);



        return response()->json(['success' => 'Done Successfully']) ;
    }

    public function destroy($id): JsonResponse
    {
        Student::findOrFail($id)->delete();
        return response()->json(['success' => 'تم حذف بنجاح']);
    }
}
