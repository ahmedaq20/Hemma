<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreEmployeeRequest;
use App\Http\Requests\Education\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\School;
use App\Services\EducationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): View
    {
        return view('education.employees.index', [
            'employees' => Employee::query()->with('school')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('education.employees.form', $this->formPayload(
            new Employee(),
            'إضافة موظف',
            route('education.employees.store'),
            'POST'
        ));
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->educationService->storeEmployee($request->validated());

        return redirect()->route('education.employees.index')->with('status', 'تم إنشاء الموظف.');
    }

    public function edit(Employee $employee): View
    {
        return view('education.employees.form', $this->formPayload(
            $employee,
            'تعديل موظف',
            route('education.employees.update', $employee),
            'PUT'
        ));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->educationService->updateEmployee($employee, $request->validated());

        return redirect()->route('education.employees.index')->with('status', 'تم تحديث الموظف.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->educationService->deleteEmployee($employee);

        return redirect()->route('education.employees.index')->with('status', 'تم حذف الموظف.');
    }

    private function formPayload(Employee $employee, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'employee' => $employee,
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'degrees' => config('massar.employee_scientific_degrees', []),
            'degreeLabels' => config('massar.employee_scientific_degree_labels'),
            'sgazaLookupUrl' => route('education.sgaza.lookup'),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}
