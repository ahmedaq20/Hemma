<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreSchoolRequest;
use App\Http\Requests\Education\UpdateSchoolRequest;
use App\Models\School;
use App\Models\User;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): View
    {
        return view('education.schools.index', [
            'schools' => School::query()
                ->with(['manager', 'setting'])
                ->withCount(['rooms', 'students', 'employees'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('education.schools.form', $this->formPayload(
            new School(),
            'إضافة مدرسة',
            route('education.schools.store'),
            'POST'
        ));
    }

    public function store(StoreSchoolRequest $request): RedirectResponse
    {
        $this->educationService->storeSchool($request->validated());

        return redirect()->route('education.schools.index')->with('status', 'تم إنشاء المدرسة.');
    }

    public function edit(School $school): View
    {
        return view('education.schools.form', $this->formPayload(
            $school->load('setting'),
            'تعديل المدرسة',
            route('education.schools.update', $school),
            'PUT'
        ));
    }

    public function update(UpdateSchoolRequest $request, School $school): RedirectResponse
    {
        $this->educationService->updateSchool($school, $request->validated());

        return redirect()->route('education.schools.index')->with('status', 'تم تحديث المدرسة.');
    }

    public function destroy(School $school): RedirectResponse
    {
        $this->educationService->deleteSchool($school);

        return redirect()->route('education.schools.index')->with('status', 'تم حذف المدرسة.');
    }

    private function formPayload(School $school, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'school' => $school,
            'managers' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
            'schoolStatuses' => config('massar.school_statuses', ['active', 'inactive']),
            'schoolStatusLabels' => config('massar.school_status_labels'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}
