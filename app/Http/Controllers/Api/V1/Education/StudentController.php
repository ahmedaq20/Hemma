<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreStudentRequest;
use App\Http\Requests\Education\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Services\EducationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StudentController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): AnonymousResourceCollection
    {
        $students = Student::query()
            ->with(['school', 'room', 'section'])
            ->when(request('school'), fn ($query, $school) => $query->where('school_id', $school))
            ->when(request('room'), fn ($query, $room) => $query->where('room_id', $room))
            ->when(request('section'), fn ($query, $section) => $query->where('room_section_id', $section))
            ->when(request('gender'), fn ($query, $gender) => $query->where('gender', $gender))
            ->when(request('grade_level'), fn ($query, $gradeLevel) => $query->where('grade_level', $gradeLevel))
            ->when(request('academic_track'), fn ($query, $track) => $query->where('academic_track', $track))
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('name_ar', 'like', '%'.$search.'%')
                        ->orWhere('name_en', 'like', '%'.$search.'%')
                        ->orWhere('id_number', 'like', '%'.$search.'%');
                });
            })
            ->paginate();

        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request): StudentResource
    {
        return new StudentResource($this->educationService->storeStudent($request->validated()));
    }

    public function show(Student $student): StudentResource
    {
        return new StudentResource($student->load(['school', 'room', 'section']));
    }

    public function update(UpdateStudentRequest $request, Student $student): StudentResource
    {
        return new StudentResource($this->educationService->updateStudent($student, $request->validated()));
    }

    public function destroy(Student $student): \Illuminate\Http\JsonResponse
    {
        $this->educationService->deleteStudent($student);

        return response()->json(['message' => 'تم حذف الطالب.']);
    }
}
