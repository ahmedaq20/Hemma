<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\StoreFamilyRequest;
use App\Services\FamilyService;
use Illuminate\Http\JsonResponse;

class FamilyController extends Controller
{
    public function __construct(private readonly FamilyService $familyService) {}

    public function store(StoreFamilyRequest $request): JsonResponse
    {
        return response()->json([
            'data' => $this->familyService->store($request->validated()),
        ], 201);
    }
}
