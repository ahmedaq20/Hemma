<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\TransferStudentsRequest;
use App\Models\Room;
use App\Models\RoomSection;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentTransfer;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentTransferController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(Request $request): View
    {
        $selectedSchoolId = (int) $request->query('school_id', 0);
        $selectedRoomId = (int) $request->query('room_id', 0);
        $search = trim((string) $request->query('search', ''));

        $students = Student::query()
            ->with(['school', 'room', 'section'])
            ->when($selectedSchoolId > 0, fn ($query) => $query->where('school_id', $selectedSchoolId))
            ->when($selectedRoomId > 0, fn ($query) => $query->where('room_id', $selectedRoomId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('id_number', 'like', '%'.$search.'%')
                        ->orWhere('name', 'like', '%'.$search.'%')
                        ->orWhere('name_ar', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->limit(500)
            ->get();

        return view('education.transfers.index', [
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'rooms' => Room::query()->with(['school.setting'])->withCount('students')->orderBy('name')->get(['id', 'name', 'school_id', 'type', 'track']),
            'sections' => RoomSection::query()->orderBy('name')->get(['id', 'name', 'room_id', 'status']),
            'students' => $students,
            'recentTransfers' => StudentTransfer::query()
                ->with(['student', 'fromRoom', 'toRoom'])
                ->latest('transferred_at')
                ->limit(20)
                ->get(),
            'selectedSchoolId' => $selectedSchoolId > 0 ? $selectedSchoolId : null,
            'selectedRoomId' => $selectedRoomId > 0 ? $selectedRoomId : null,
        ]);
    }

    public function store(TransferStudentsRequest $request): RedirectResponse
    {
        $result = $this->educationService->transferStudents($request->validated(), $request->user());

        return redirect()->route('education.transfers.index')
            ->with('status', "تم نقل {$result['transferred_count']} طالب/ة بنجاح.");
    }
}

