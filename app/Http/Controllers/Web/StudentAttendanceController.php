<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreStudentAttendanceRequest;
use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentAttendanceController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(Request $request): View
    {
        $selectedSchoolId = (int) $request->query('school_id', 0);
        $selectedRoomId = (int) $request->query('room_id', 0);
        $selectedSectionId = (int) $request->query('room_section_id', 0);
        $attendanceDate = $request->query('attendance_date', now()->toDateString());

        $students = collect();
        $attendanceMap = collect();

        if ($selectedSchoolId > 0 && $selectedRoomId > 0) {
            $students = Student::query()
                ->where('school_id', $selectedSchoolId)
                ->where('room_id', $selectedRoomId)
                ->when($selectedSectionId > 0, fn ($query) => $query->where('room_section_id', $selectedSectionId))
                ->orderBy('name_ar')
                ->get(['id', 'id_number', 'name', 'name_ar', 'room_section_id']);

            $attendanceMap = StudentAttendance::query()
                ->whereDate('attendance_date', $attendanceDate)
                ->where('school_id', $selectedSchoolId)
                ->where('room_id', $selectedRoomId)
                ->whereIn('student_id', $students->pluck('id')->all())
                ->get()
                ->keyBy('student_id');
        }

        return view('education.attendance.index', [
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'rooms' => Room::query()->with('school')->orderBy('name')->get(['id', 'name', 'school_id']),
            'sections' => RoomSection::query()->orderBy('name')->get(['id', 'name', 'room_id', 'status']),
            'students' => $students,
            'attendanceMap' => $attendanceMap,
            'attendanceDate' => $attendanceDate,
            'selectedSchoolId' => $selectedSchoolId > 0 ? $selectedSchoolId : null,
            'selectedRoomId' => $selectedRoomId > 0 ? $selectedRoomId : null,
            'selectedSectionId' => $selectedSectionId > 0 ? $selectedSectionId : null,
            'attendanceStatuses' => config('massar.attendance_statuses', ['present', 'absent', 'excused']),
            'attendanceStatusLabels' => config('massar.attendance_status_labels'),
        ]);
    }

    public function store(StoreStudentAttendanceRequest $request): RedirectResponse
    {
        $result = $this->educationService->storeAttendanceBulk($request->validated(), $request->user());

        return redirect()->route('education.attendance.index', [
            'school_id' => $request->input('school_id'),
            'room_id' => $request->input('room_id'),
            'room_section_id' => $request->input('room_section_id'),
            'attendance_date' => $request->input('attendance_date'),
        ])->with('status', "تم حفظ {$result['saved_count']} سجل حضور.");
    }
}

