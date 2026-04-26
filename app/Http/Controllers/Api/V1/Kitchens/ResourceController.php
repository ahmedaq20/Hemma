<?php

namespace App\Http\Controllers\Api\V1\Kitchens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreCatalogResourceRequest;
use App\Http\Requests\Kitchens\UpdateCatalogResourceRequest;
use App\Http\Resources\CatalogResource;
use App\Models\KitchenResource;
use App\Services\KitchenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ResourceController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(): AnonymousResourceCollection
    {
        $resources = KitchenResource::query()
            ->when(request('type'), fn ($query, $type) => $query->where('type', $type))
            ->orderBy('name')
            ->paginate();

        return CatalogResource::collection($resources);
    }

    public function store(StoreCatalogResourceRequest $request): CatalogResource
    {
        return new CatalogResource($this->kitchenService->storeCatalogResource($request->validated()));
    }

    public function show(KitchenResource $resource): CatalogResource
    {
        return new CatalogResource($resource);
    }

    public function update(UpdateCatalogResourceRequest $request, KitchenResource $resource): CatalogResource
    {
        return new CatalogResource($this->kitchenService->updateCatalogResource($resource, $request->validated()));
    }

    public function destroy(KitchenResource $resource): JsonResponse
    {
        $this->kitchenService->deleteCatalogResource($resource);

        return response()->json(['message' => 'تم حذف المادة.']);
    }
}

