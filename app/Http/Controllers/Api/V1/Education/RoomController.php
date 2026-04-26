<?php

namespace App\Http\Controllers\Api\V1\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Education\StoreRoomRequest;
use App\Http\Requests\Education\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Services\EducationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoomController extends Controller
{
    public function __construct(private readonly EducationService $educationService) {}

    public function index(): AnonymousResourceCollection
    {
        $rooms = Room::query()
            ->with('school')
            ->withCount('students')
            ->when(request('school'), fn ($query, $school) => $query->where('school_id', $school))
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->when(request('type'), fn ($query, $type) => $query->where('type', $type))
            ->when(request('track'), fn ($query, $track) => $query->where('track', $track))
            ->when(request('search'), fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->paginate();

        return RoomResource::collection($rooms);
    }

    public function store(StoreRoomRequest $request): RoomResource
    {
        return new RoomResource($this->educationService->storeRoom($request->validated()));
    }

    public function show(Room $room): RoomResource
    {
        return new RoomResource($room->load('school')->loadCount('students'));
    }

    public function update(UpdateRoomRequest $request, Room $room): RoomResource
    {
        return new RoomResource($this->educationService->updateRoom($room, $request->validated()));
    }

    public function destroy(Room $room): \Illuminate\Http\JsonResponse
    {
        $this->educationService->deleteRoom($room);

        return response()->json(['message' => 'تم حذف الصف.']);
    }
}
