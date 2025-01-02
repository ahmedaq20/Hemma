<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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

    public function multiCreate($roomId)
    {
        $room = Room::findOrFail($roomId);
        return view('dashboard.edu.student.create', compact('room'));
    }

    public function multiStore(Request $request): JsonResponse
    {
//        dd($request->all());
//        $validated = $request->validate([
//            'students.*.branch' => 'nullable|string|max:255',
//            'students.*.level' => 'nullable|integer|between:1,12',
//            'students.*.room_id' => 'required|exists:rooms,id',
//            'students.*.school_id' => 'required|exists:schools,id',
//        ]);

        $level = $request->students[0]['value'];
        $branch = $request->students[1]['value'];
        $room_id = $request->students[2]['value'];
        $school_id = $request->students[3]['value'];

        if ($level === null) {
            return response()->json([
                'errors' => 'لا يوجد قيمة للمرحلة الدراسية للطلاب',
            ], 421);
        }


        $newStudents = [];
        $student = $request->students;
        $length = count($student);
        for ($i = 4; $i < $length; $i++) {
            preg_match('/students\[(.+)]\[(.+)]/', $student[$i]['name'], $matches);
            $studentIndex = $matches[1] ?? null;
            $studentName = $matches[2] ?? null;

            $newStudents[$studentIndex][$studentName]  =  $student[$i]['value'];
        }

        // Validation rules
        $rules = [
            '*.id_number' => 'required|digits:9|unique:students,id_number',
            '*.name' => 'required|string|max:255',
            '*.name_en' => 'nullable|string|max:255',
            '*.dob' => 'required|date|before:today',
            '*.phone' => 'nullable|string|max:15|regex:/^\+?[0-9]{10,15}$/',
            '*.old_school' => 'nullable|string|max:255',
            '*.new_address' => 'nullable|string|max:255',
            '*.last_address' => 'nullable|string|max:255',
            '*.gender' => 'required|string|in:male,female',
        ];

            // Validate the array
        $validator = Validator::make($newStudents, $rules);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }


        $count = 0;
        foreach ($newStudents as $student) {
            Student::create([
                "id_number" => $student['id_number'],
                "name" => $student['name'],
                "name_en" => $student['name_en'],
                "dob" => $student['dob'],
                "phone" => $student['phone'],
                "old_school" => $student['old_school'],
                "new_address" => $student['new_address'],
                "last_address" => $student['last_address'],
                "gender" => $student['gender'],
                'branch' => $branch,
                'level' => $level,
                'room_id' => $room_id,
                'school_id' => $school_id,
            ]);
            $count++;
        }

        $room = Room::findOrFail($room_id);
        $room->number_of_students += $count;
        $room->save();

        if ($room->number_of_students >= 30){
            $room->status = 'closed';
            $room->save();
        }


        return response()->json(['success' => 'Done Successfully']) ;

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
