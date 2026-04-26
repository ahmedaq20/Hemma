<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreBulkStudentsRequest;
use App\Http\Requests\Education\StoreStudentRequest;
use App\Http\Requests\Education\UpdateStudentRequest;
use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\Student;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): View
    {
        return view('education.students.index', [
            'students' => Student::query()->with(['school', 'room', 'section'])->latest()->get(),
            'roomStatusLabels' => config('massar.room_status_labels'),
        ]);
    }

    public function create(): View
    {
        return view('education.students.form', $this->formPayload(
            new Student(),
            'إضافة طالب',
            route('education.students.store'),
            'POST'
        ));
    }

    public function createBulk(Request $request): View
    {
        $schools = School::query()->orderBy('name')->get(['id', 'name']);
        $rooms = Room::query()
            ->with(['school.setting'])
            ->withCount('students')
            ->orderBy('name')
            ->get(['id', 'name', 'school_id', 'status', 'type', 'track']);

        $selectedSchoolId = (int) ($request->query('school_id') ?: old('school_id'));
        $selectedRoomId = (int) ($request->query('room_id') ?: old('room_id'));
        $lockRoomSelection = $request->boolean('lock_room', false);

        if ($selectedRoomId > 0) {
            $room = $rooms->firstWhere('id', $selectedRoomId);
            if ($room) {
                $selectedSchoolId = (int) $room->school_id;
            }
        }

        return view('education.students.bulk-form', [
            'pageTitle' => 'إضافة طلاب دفعة واحدة',
            'formAction' => route('education.students.bulk.store'),
            'schools' => $schools,
            'rooms' => $rooms,
            'selectedSchoolId' => $selectedSchoolId > 0 ? $selectedSchoolId : null,
            'selectedRoomId' => $selectedRoomId > 0 ? $selectedRoomId : null,
            'lockRoomSelection' => $lockRoomSelection,
            'gradeLevels' => config('massar.grade_levels', []),
            'gradeLevelLabels' => config('massar.grade_level_labels'),
            'tracks' => config('massar.education_tracks', []),
            'trackLabels' => config('massar.education_track_labels'),
            'sgazaLookupUrl' => route('education.sgaza.lookup'),
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->educationService->storeStudent($request->validated());

        return redirect()->route('education.students.index')->with('status', 'تم إنشاء الطالب.');
    }

    public function edit(Student $student): View
    {
        return view('education.students.form', $this->formPayload(
            $student,
            'تعديل الطالب',
            route('education.students.update', $student),
            'PUT'
        ));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->educationService->updateStudent($student, $request->validated());

        return redirect()->route('education.students.index')->with('status', 'تم تحديث الطالب.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->educationService->deleteStudent($student);

        return redirect()->route('education.students.index')->with('status', 'تم حذف الطالب.');
    }

    public function storeBulk(StoreBulkStudentsRequest $request): RedirectResponse
    {
        $result = $this->educationService->storeStudentsBulk($request->validated());

        return redirect()->route('education.students.index')
            ->with('status', "تم إنشاء {$result['created_count']} طالب/ة بنجاح.");
    }

    private function formPayload(Student $student, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'student' => $student,
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'rooms' => Room::query()->orderBy('name')->get(['id', 'name', 'school_id', 'status', 'type', 'track']),
            'sections' => RoomSection::query()->orderBy('name')->get(['id', 'name', 'room_id', 'status']),
            'roomStatuses' => config('massar.room_statuses', ['open', 'closed']),
            'roomStatusLabels' => config('massar.room_status_labels'),
            'gradeLevels' => config('massar.grade_levels', []),
            'gradeLevelLabels' => config('massar.grade_level_labels'),
            'tracks' => config('massar.education_tracks', []),
            'trackLabels' => config('massar.education_track_labels'),
            'sgazaLookupUrl' => route('education.sgaza.lookup'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}
