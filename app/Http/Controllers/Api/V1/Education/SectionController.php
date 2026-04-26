<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreRoomSectionRequest;
use App\Http\Requests\Education\UpdateRoomSectionRequest;
use App\Http\Resources\RoomSectionResource;
use App\Models\RoomSection;
use App\Services\EducationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SectionController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): AnonymousResourceCollection
    {
        $sections = RoomSection::query()
            ->with('room')
            ->withCount('students')
            ->when(request('room_id'), fn ($query, $roomId) => $query->where('room_id', $roomId))
            ->paginate();

        return RoomSectionResource::collection($sections);
    }

    public function store(StoreRoomSectionRequest $request): RoomSectionResource
    {
        return new RoomSectionResource($this->educationService->storeSection($request->validated()));
    }

    public function show(RoomSection $section): RoomSectionResource
    {
        return new RoomSectionResource($section->load('room')->loadCount('students'));
    }

    public function update(UpdateRoomSectionRequest $request, RoomSection $section): RoomSectionResource
    {
        return new RoomSectionResource($this->educationService->updateSection($section, $request->validated()));
    }

    public function destroy(RoomSection $section): JsonResponse
    {
        $this->educationService->deleteSection($section);

        return response()->json(['message' => 'تم حذف الشعبة.']);
    }
}

