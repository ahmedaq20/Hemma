<?php

namespace App\Http\Controllers\Api\V1\Kitchens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreInventoryLogRequest;
use App\Http\Resources\InventoryLogResource;
use App\Models\InventoryLog;
use App\Services\KitchenService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InventoryLogController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(): AnonymousResourceCollection
    {
        $logs = InventoryLog::query()
            ->with(['kitchen', 'resource', 'creator'])
            ->when(request('kitchen_id'), fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
            ->when(request('resource_id'), fn ($query, $resourceId) => $query->where('resource_id', $resourceId))
            ->when(request('type'), fn ($query, $type) => $query->where('type', $type))
            ->latest()
            ->paginate();

        return InventoryLogResource::collection($logs);
    }

    public function store(StoreInventoryLogRequest $request): InventoryLogResource
    {
        return new InventoryLogResource($this->kitchenService->storeInventoryLog($request->validated(), $request->user()));
    }
}

