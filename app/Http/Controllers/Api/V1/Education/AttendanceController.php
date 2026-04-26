<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreStudentAttendanceRequest;
use App\Http\Resources\StudentAttendanceResource;
use App\Models\StudentAttendance;
use App\Services\EducationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $attendance = StudentAttendance::query()
            ->with(['student', 'school', 'room', 'section'])
            ->when($request->input('attendance_date'), fn ($query, $date) => $query->whereDate('attendance_date', $date))
            ->when($request->input('school_id'), fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->when($request->input('room_id'), fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->when($request->input('room_section_id'), fn ($query, $sectionId) => $query->where('room_section_id', $sectionId))
            ->paginate();

        return StudentAttendanceResource::collection($attendance);
    }

    public function store(StoreStudentAttendanceRequest $request): JsonResponse
    {
        $result = $this->educationService->storeAttendanceBulk($request->validated(), $request->user());

        return response()->json([
            'message' => 'تم حفظ الحضور.',
            'saved_count' => $result['saved_count'],
        ], 201);
    }
}

