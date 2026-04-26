<?php

namespace App\Http\Controllers\Api\V1\Kitchens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreKitchenRequest;
use App\Http\Requests\Kitchens\UpdateKitchenRequest;
use App\Http\Resources\KitchenResource;
use App\Models\Kitchen;
use App\Services\KitchenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KitchenController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(): AnonymousResourceCollection
    {
        $kitchens = Kitchen::query()
            ->with('chef')
            ->withCount(['resources', 'orders'])
            ->paginate();

        return KitchenResource::collection($kitchens);
    }

    public function store(StoreKitchenRequest $request): KitchenResource
    {
        return new KitchenResource($this->kitchenService->storeKitchen($request->validated()));
    }

    public function show(Kitchen $kitchen): KitchenResource
    {
        return new KitchenResource($kitchen->load('chef')->loadCount(['resources', 'orders']));
    }

    public function update(UpdateKitchenRequest $request, Kitchen $kitchen): KitchenResource
    {
        return new KitchenResource($this->kitchenService->updateKitchen($kitchen, $request->validated()));
    }

    public function destroy(Kitchen $kitchen): JsonResponse
    {
        $this->kitchenService->deleteKitchen($kitchen);

        return response()->json(['message' => 'تم حذف المطبخ.']);
    }
}

