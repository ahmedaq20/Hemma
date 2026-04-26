<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\TransferStudentsRequest;
use App\Http\Resources\StudentTransferResource;
use App\Models\StudentTransfer;
use App\Services\EducationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransferController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $transfers = StudentTransfer::query()
            ->with(['student', 'fromRoom', 'toRoom', 'fromSection', 'toSection'])
            ->when($request->input('student_id'), fn ($query, $studentId) => $query->where('student_id', $studentId))
            ->when($request->input('from'), fn ($query, $from) => $query->whereDate('transferred_at', '>=', $from))
            ->when($request->input('to'), fn ($query, $to) => $query->whereDate('transferred_at', '<=', $to))
            ->latest('transferred_at')
            ->paginate();

        return StudentTransferResource::collection($transfers);
    }

    public function store(TransferStudentsRequest $request): JsonResponse
    {
        $result = $this->educationService->transferStudents($request->validated(), $request->user());

        return response()->json([
            'message' => 'تم نقل الطلاب بنجاح.',
            'transferred_count' => $result['transferred_count'],
            'transferred_ids' => $result['transferred_ids'],
        ], 201);
    }
}

