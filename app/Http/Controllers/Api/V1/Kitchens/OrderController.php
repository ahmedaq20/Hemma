<?php

namespace App\Http\Controllers\Api\V1\Kitchens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreOrderRequest;
use App\Http\Requests\Kitchens\UpdateOrderRequest;
use App\Http\Requests\Kitchens\UpdateOrderStatusRequest;
use App\Http\Resources\KitchenOrderResource;
use App\Models\KitchenOrder;
use App\Services\KitchenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(): AnonymousResourceCollection
    {
        $orders = KitchenOrder::query()
            ->with(['kitchen', 'creator', 'deliverer', 'items.resource'])
            ->when(request('kitchen_id'), fn ($query, $kitchenId) => $query->where('kitchen_id', $kitchenId))
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate();

        return KitchenOrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): KitchenOrderResource
    {
        return new KitchenOrderResource($this->kitchenService->storeOrder($request->validated(), $request->user()));
    }

    public function show(KitchenOrder $order): KitchenOrderResource
    {
        return new KitchenOrderResource($order->load(['kitchen', 'creator', 'deliverer', 'items.resource']));
    }

    public function update(UpdateOrderRequest $request, KitchenOrder $order): KitchenOrderResource
    {
        return new KitchenOrderResource($this->kitchenService->updateOrder($order, $request->validated()));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, KitchenOrder $order): KitchenOrderResource
    {
        if ($request->input('status') === 'delivered') {
            return new KitchenOrderResource($this->kitchenService->deliverOrder($order, $request->user()));
        }

        $updated = $this->kitchenService->updateOrder($order, [
            'kitchen_id' => $order->kitchen_id,
            'status' => $request->input('status'),
            'items' => $order->items()->get(['resource_id', 'quantity'])->toArray(),
            'notes' => $order->notes,
        ]);

        return new KitchenOrderResource($updated);
    }

    public function destroy(KitchenOrder $order): JsonResponse
    {
        $this->kitchenService->deleteOrder($order);

        return response()->json(['message' => 'تم حذف الطلب.']);
    }
}

