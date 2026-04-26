<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\AssignPersonToCycleRequest;
use App\Http\Requests\Relief\StoreCycleRequest;
use App\Models\Cycle;
use App\Models\Person;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

class CycleController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}

    public function store(StoreCycleRequest $request): JsonResponse
    {
        return response()->json(['data' => Cycle::create($request->validated())], 201);
    }

    public function assignPerson(AssignPersonToCycleRequest $request, Cycle $cycle): JsonResponse
    {
        $person = Person::findOrFail($request->integer('person_id'));
        $this->projectService->assignPersonToCycle($cycle, $person);

        return response()->json(['message' => __('تم إلحاق المستفيد بالدورة.')]);
    }
}
