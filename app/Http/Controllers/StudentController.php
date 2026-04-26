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
        if (Auth::user()->hasRole('مدير النظام')){
            $rooms = Room::all();
        }else{
            $schoolIds = School::where('user_id', Auth::user()->id)->pluck('id');
            $rooms = Room::whereIn('school_id', $schoolIds)->get();
        }

        return view('dashboard.edu.student.index', compact('schools', 'rooms'));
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

        if (!Auth::user()->hasRole('مدير النظام')) {
            $ownedSchoolIds = School::where('user_id', Auth::id())->pluck('id');
            if (!$ownedSchoolIds->contains($room->school_id)) {
                abort(403);
            }
        }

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

        // Find metadata fields by name rather than by positional index
        $findValue = static function (array $items, string $fieldName): mixed {
            foreach ($items as $item) {
                if (($item['name'] ?? null) === $fieldName) {
                    return $item['value'] ?? null;
                }
            }
            return null;
        };

        $students  = $request->students ?? [];
        $level     = $findValue($students, 'level');
        $branch    = $findValue($students, 'branch');
        $room_id   = $findValue($students, 'room_id');
        $school_id = $findValue($students, 'school_id');

        if ($level === null) {
            return response()->json([
                'errors' => 'لا يوجد قيمة للمرحلة الدراسية للطلاب',
            ], 422);
        }

        if (!$room_id || !$school_id) {
            return response()->json([
                'errors' => 'بيانات الغرفة أو المدرسة مفقودة',
            ], 422);
        }

        $newStudents = [];
        $length = count($students);
        for ($i = 0; $i < $length; $i++) {
            $name = $students[$i]['name'] ?? '';
            preg_match('/students\[(.+)]\[(.+)]/', $name, $matches);
            if (count($matches) < 3) {
                continue; // skip metadata fields (level, branch, room_id, school_id)
            }
            $studentIndex = $matches[1];
            $studentName  = $matches[2];
            $newStudents[$studentIndex][$studentName] = $students[$i]['value'];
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

        $validator = Validator::make($newStudents, $rules);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $room = Room::findOrFail($room_id);

        // Ownership check for bulk store
        if (!Auth::user()->hasRole('مدير النظام')) {
            $ownedSchoolIds = School::where('user_id', Auth::id())->pluck('id');
            if (!$ownedSchoolIds->contains((int) $school_id)) {
                abort(403);
            }
        }

        foreach ($newStudents as $student) {
            // Enforce capacity cap before inserting
            if ($room->number_of_students >= 30) {
                $room->status = 'closed';
                break;
            }

            Student::create([
                'id_number'   => $student['id_number'],
                'name'        => $student['name'],
                'name_en'     => $student['name_en'] ?? null,
                'dob'         => $student['dob'],
                'phone'       => $student['phone'] ?? null,
                'old_school'  => $student['old_school'] ?? null,
                'new_address' => $student['new_address'] ?? null,
                'last_address'=> $student['last_address'] ?? null,
                'gender'      => $student['gender'],
                'branch'      => $branch,
                'level'       => $level,
                'room_id'     => $room_id,
                'school_id'   => $school_id,
            ]);

            ++$room->number_of_students;

            if ($room->number_of_students >= 30) {
                $room->status = 'closed';
            }
        }

        $room->save();
        return response()->json(['success' => 'Done Successfully']);

    }

    public function showStudents($id)
    {
        $room = Room::findOrFail($id);

        if (!Auth::user()->hasRole('مدير النظام')) {
            $ownedSchoolIds = School::where('user_id', Auth::id())->pluck('id');
            if (!$ownedSchoolIds->contains($room->school_id)) {
                abort(403);
            }
        }

        $students = Student::where('room_id', $id)->get();
        $school = $room->school;

        return view('dashboard.edu.student.show', compact('students', 'school', 'room'));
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
            'room_id' => 'required|exists:rooms,id',
            'gender' => 'required|in:male,female',
            'level'  => 'required|integer|min:1|max:12',

        ]);

        $student = Student::create($newStudent);
        return response()->json(['success' => 'Done Successfully']) ;
    }

    public function destroy($id): JsonResponse
    {
        $student = Student::findOrFail($id);

        if (!Auth::user()->hasRole('مدير النظام')) {
            $ownedSchoolIds = School::where('user_id', Auth::id())->pluck('id');
            if (!$ownedSchoolIds->contains($student->school_id)) {
                abort(403);
            }
        }

        $student->delete();
        return response()->json(['success' => 'تم حذف بنجاح']);
    }
}
