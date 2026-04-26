<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Http\Requests\Relief\StoreAidHistoryRequest;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

class AidHistoryController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}

    public function store(StoreAidHistoryRequest $request): JsonResponse
    {
        return response()->json([
            'data' => $this->projectService->recordAid($request->validated()),
        ], 201);
    }
}
