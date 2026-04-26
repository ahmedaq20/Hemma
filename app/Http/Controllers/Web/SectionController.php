<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreRoomSectionRequest;
use App\Http\Requests\Education\UpdateRoomSectionRequest;
use App\Models\Room;
use App\Models\RoomSection;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): View
    {
        return view('education.sections.index', [
            'sections' => RoomSection::query()
                ->with(['room.school'])
                ->withCount('students')
                ->latest()
                ->get(),
            'sectionStatusLabels' => config('massar.section_status_labels'),
        ]);
    }

    public function create(): View
    {
        return view('education.sections.form', $this->formPayload(
            new RoomSection(),
            'إضافة شعبة',
            route('education.sections.store'),
            'POST'
        ));
    }

    public function store(StoreRoomSectionRequest $request): RedirectResponse
    {
        $this->educationService->storeSection($request->validated());

        return redirect()->route('education.sections.index')->with('status', 'تم إنشاء الشعبة.');
    }

    public function edit(RoomSection $section): View
    {
        return view('education.sections.form', $this->formPayload(
            $section,
            'تعديل الشعبة',
            route('education.sections.update', $section),
            'PUT'
        ));
    }

    public function update(UpdateRoomSectionRequest $request, RoomSection $section): RedirectResponse
    {
        $this->educationService->updateSection($section, $request->validated());

        return redirect()->route('education.sections.index')->with('status', 'تم تحديث الشعبة.');
    }

    public function destroy(RoomSection $section): RedirectResponse
    {
        $this->educationService->deleteSection($section);

        return redirect()->route('education.sections.index')->with('status', 'تم حذف الشعبة.');
    }

    private function formPayload(RoomSection $section, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'section' => $section,
            'rooms' => Room::query()->with('school')->orderBy('name')->get(),
            'statuses' => config('massar.section_statuses', ['active', 'inactive']),
            'statusLabels' => config('massar.section_status_labels'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}

