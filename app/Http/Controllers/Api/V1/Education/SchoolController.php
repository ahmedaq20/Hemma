<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreSchoolRequest;
use App\Http\Requests\Education\UpdateSchoolRequest;
use App\Http\Resources\SchoolResource;
use App\Models\School;
use App\Services\EducationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SchoolController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): AnonymousResourceCollection
    {
        $schools = School::query()
            ->with(['manager', 'setting'])
            ->withCount(['rooms', 'students', 'employees'])
            ->when(request('search'), fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->paginate();

        return SchoolResource::collection($schools);
    }

    public function store(StoreSchoolRequest $request): SchoolResource
    {
        return new SchoolResource($this->educationService->storeSchool($request->validated()));
    }

    public function show(School $school): SchoolResource
    {
        return new SchoolResource($school->load(['manager', 'setting'])->loadCount(['rooms', 'students', 'employees']));
    }

    public function update(UpdateSchoolRequest $request, School $school): SchoolResource
    {
        return new SchoolResource($this->educationService->updateSchool($school, $request->validated()));
    }

    public function destroy(School $school): \Illuminate\Http\JsonResponse
    {
        $this->educationService->deleteSchool($school);

        return response()->json(['message' => 'تم حذف المدرسة.']);
    }
}
