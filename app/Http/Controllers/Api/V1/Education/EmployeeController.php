<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreEmployeeRequest;
use App\Http\Requests\Education\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use App\Services\EducationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EmployeeController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): AnonymousResourceCollection
    {
        $employees = Employee::query()
            ->with('school')
            ->when(request('school'), fn ($query, $school) => $query->where('school_id', $school))
            ->when(request('scientific_degree'), fn ($query, $degree) => $query->where('scientific_degree', $degree))
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('id_number', 'like', '%'.$search.'%')
                        ->orWhere('name', 'like', '%'.$search.'%')
                        ->orWhere('first_name', 'like', '%'.$search.'%')
                        ->orWhere('second_name', 'like', '%'.$search.'%')
                        ->orWhere('third_name', 'like', '%'.$search.'%')
                        ->orWhere('last_name', 'like', '%'.$search.'%')
                        ->orWhere('job_title', 'like', '%'.$search.'%');
                });
            })
            ->paginate();

        return EmployeeResource::collection($employees);
    }

    public function store(StoreEmployeeRequest $request): EmployeeResource
    {
        return new EmployeeResource($this->educationService->storeEmployee($request->validated()));
    }

    public function show(Employee $employee): EmployeeResource
    {
        return new EmployeeResource($employee->load('school'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): EmployeeResource
    {
        return new EmployeeResource($this->educationService->updateEmployee($employee, $request->validated()));
    }

    public function destroy(Employee $employee): \Illuminate\Http\JsonResponse
    {
        $this->educationService->deleteEmployee($employee);

        return response()->json(['message' => 'تم حذف الموظف.']);
    }
}
