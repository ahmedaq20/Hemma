<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreRoomRequest;
use App\Http\Requests\Education\UpdateRoomRequest;
use App\Models\Room;
use App\Models\School;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): View
    {
        return view('education.rooms.index', [
            'rooms' => Room::query()->with(['school'])->withCount('students')->latest()->get(),
            'roomStatusLabels' => config('massar.room_status_labels'),
            'roomTypeLabels' => config('massar.room_type_labels'),
            'trackLabels' => config('massar.education_track_labels'),
        ]);
    }

    public function create(): View
    {
        return view('education.rooms.form', $this->formPayload(
            new Room(),
            'إضافة صف',
            route('education.rooms.store'),
            'POST'
        ));
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $this->educationService->storeRoom($request->validated());

        return redirect()->route('education.rooms.index')->with('status', 'تم إنشاء الصف.');
    }

    public function edit(Room $room): View
    {
        return view('education.rooms.form', $this->formPayload(
            $room,
            'تعديل الصف',
            route('education.rooms.update', $room),
            'PUT'
        ));
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $this->educationService->updateRoom($room, $request->validated());

        return redirect()->route('education.rooms.index')->with('status', 'تم تحديث الصف.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->educationService->deleteRoom($room);

        return redirect()->route('education.rooms.index')->with('status', 'تم حذف الصف.');
    }

    private function formPayload(Room $room, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'room' => $room,
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'roomStatuses' => config('massar.room_statuses', ['open', 'closed']),
            'roomStatusLabels' => config('massar.room_status_labels'),
            'roomTypes' => config('massar.room_types', ['kindergarten', 'primary', 'preparatory', 'secondary']),
            'roomTypeLabels' => config('massar.room_type_labels'),
            'tracks' => config('massar.education_tracks', ['scientific', 'literary', 'sharia', 'industrial']),
            'trackLabels' => config('massar.education_track_labels'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}
