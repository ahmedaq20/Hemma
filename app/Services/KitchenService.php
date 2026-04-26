<?php

namespace App\Services;

use App\Models\FoodItem;
use App\Models\InventoryLog;
use App\Models\Kitchen;
use App\Models\KitchenOrder;
use App\Models\KitchenResource;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KitchenService
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function storeKitchen(array $data): Kitchen
    {
        $kitchen = Kitchen::create($data);
        $this->activityLog->log('kitchen.created', $kitchen, null, $kitchen->toArray());

        return $kitchen->fresh(['chef']);
    }

    public function updateKitchen(Kitchen $kitchen, array $data): Kitchen
    {
        $old = $kitchen->toArray();
        $kitchen->update($data);
        $this->activityLog->log('kitchen.updated', $kitchen, $old, $kitchen->toArray());

        return $kitchen->fresh(['chef']);
    }

    public function deleteKitchen(Kitchen $kitchen): void
    {
        $old = $kitchen->toArray();
        $kitchen->delete();
        $this->activityLog->log('kitchen.deleted', null, $old, null);
    }

    public function storeCatalogResource(array $data): KitchenResource
    {
        $resource = KitchenResource::create($data);
        $this->activityLog->log('kitchen.resource.created', $resource, null, $resource->toArray());

        return $resource;
    }

    public function updateCatalogResource(KitchenResource $resource, array $data): KitchenResource
    {
        $old = $resource->toArray();
        $resource->update($data);
        $this->activityLog->log('kitchen.resource.updated', $resource, $old, $resource->toArray());

        return $resource;
    }

    public function deleteCatalogResource(KitchenResource $resource): void
    {
        $old = $resource->toArray();
        $resource->delete();
        $this->activityLog->log('kitchen.resource.deleted', null, $old, null);
    }

    public function storeInventoryLog(array $data, ?User $actor = null): InventoryLog
    {
        return DB::transaction(function () use ($data, $actor) {
            $kitchen = Kitchen::query()->whereKey($data['kitchen_id'])->lockForUpdate()->firstOrFail();
            $resource = KitchenResource::query()->whereKey($data['resource_id'])->lockForUpdate()->firstOrFail();
            $type = $data['type'];
            $quantity = (float) $data['quantity'];

            $pivotRow = DB::table('kitchen_resources')
                ->where('kitchen_id', $kitchen->id)
                ->where('resource_id', $resource->id)
                ->lockForUpdate()
                ->first();

            $currentQuantity = (float) ($pivotRow->quantity ?? 0);
            $nextQuantity = $type === 'in'
                ? $currentQuantity + $quantity
                : $currentQuantity - $quantity;

            if ($nextQuantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'لا يمكن تنفيذ صرف أكبر من الكمية المتاحة في المخزون.',
                ]);
            }

            DB::table('kitchen_resources')->updateOrInsert(
                [
                    'kitchen_id' => $kitchen->id,
                    'resource_id' => $resource->id,
                ],
                [
                    'quantity' => $nextQuantity,
                    'minimum_quantity' => $pivotRow->minimum_quantity ?? 0,
                    'updated_at' => now(),
                    'created_at' => $pivotRow->created_at ?? now(),
                ]
            );

            $log = InventoryLog::create([
                'kitchen_id' => $kitchen->id,
                'resource_id' => $resource->id,
                'type' => $type,
                'quantity' => $quantity,
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor?->id,
            ]);

            $this->activityLog->log('kitchen.inventory.logged', $log, null, [
                'kitchen_id' => $kitchen->id,
                'resource_id' => $resource->id,
                'type' => $type,
                'quantity' => $quantity,
                'balance_after' => $nextQuantity,
            ]);

            return $log->fresh(['kitchen', 'resource', 'creator']);
        });
    }

    public function storeOrder(array $data, ?User $actor = null): KitchenOrder
    {
        return DB::transaction(function () use ($data, $actor) {
            $order = KitchenOrder::create([
                'kitchen_id' => $data['kitchen_id'],
                'status' => $data['status'] ?? 'pending',
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor?->id,
            ]);

            $this->syncOrderItems($order, $data['items'] ?? []);
            $this->activityLog->log('kitchen.order.created', $order, null, $order->load('items')->toArray());

            return $order->fresh(['kitchen', 'items.resource', 'creator']);
        });
    }

    public function updateOrder(KitchenOrder $order, array $data): KitchenOrder
    {
        return DB::transaction(function () use ($order, $data) {
            $old = $order->load('items')->toArray();
            $order->update([
                'kitchen_id' => $data['kitchen_id'],
                'status' => $data['status'] ?? $order->status,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->syncOrderItems($order, $data['items'] ?? []);
            $this->activityLog->log('kitchen.order.updated', $order, $old, $order->fresh()->load('items')->toArray());

            return $order->fresh(['kitchen', 'items.resource', 'creator']);
        });
    }

    public function deleteOrder(KitchenOrder $order): void
    {
        $old = $order->load('items')->toArray();
        $order->delete();
        $this->activityLog->log('kitchen.order.deleted', null, $old, null);
    }

    public function deliverOrder(KitchenOrder $order, ?User $actor = null): KitchenOrder
    {
        return DB::transaction(function () use ($order, $actor) {
            $order = KitchenOrder::query()
                ->with(['items'])
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'delivered') {
                return $order->fresh(['kitchen', 'items.resource', 'creator', 'deliverer']);
            }

            $shortages = [];

            foreach ($order->items as $item) {
                $stock = DB::table('kitchen_resources')
                    ->where('kitchen_id', $order->kitchen_id)
                    ->where('resource_id', $item->resource_id)
                    ->lockForUpdate()
                    ->first();

                $available = (float) ($stock->quantity ?? 0);
                if ($available < (float) $item->quantity) {
                    $shortages[] = [
                        'resource_id' => $item->resource_id,
                        'required' => (float) $item->quantity,
                        'available' => $available,
                    ];
                }
            }

            if (! empty($shortages)) {
                throw ValidationException::withMessages([
                    'status' => 'لا يمكن تسليم الطلب بسبب نقص المخزون لبعض المواد.',
                ]);
            }

            foreach ($order->items as $item) {
                $stock = DB::table('kitchen_resources')
                    ->where('kitchen_id', $order->kitchen_id)
                    ->where('resource_id', $item->resource_id)
                    ->lockForUpdate()
                    ->first();

                $available = (float) ($stock->quantity ?? 0);
                $next = $available - (float) $item->quantity;

                DB::table('kitchen_resources')->updateOrInsert(
                    [
                        'kitchen_id' => $order->kitchen_id,
                        'resource_id' => $item->resource_id,
                    ],
                    [
                        'quantity' => $next,
                        'minimum_quantity' => $stock->minimum_quantity ?? 0,
                        'updated_at' => now(),
                        'created_at' => $stock->created_at ?? now(),
                    ]
                );

                InventoryLog::create([
                    'kitchen_id' => $order->kitchen_id,
                    'resource_id' => $item->resource_id,
                    'type' => 'out',
                    'quantity' => (float) $item->quantity,
                    'created_by' => $actor?->id,
                    'notes' => "صرف تلقائي عند تسليم الطلب #{$order->id}",
                ]);
            }

            $old = $order->toArray();
            $order->update([
                'status' => 'delivered',
                'delivered_at' => now(),
                'delivered_by' => $actor?->id,
            ]);

            $this->activityLog->log('kitchen.order.delivered', $order, $old, $order->toArray());

            return $order->fresh(['kitchen', 'items.resource', 'creator', 'deliverer']);
        });
    }

    protected function syncOrderItems(KitchenOrder $order, array $items): void
    {
        $order->items()->delete();

        $payload = collect($items)
            ->filter(fn ($item) => ! empty($item['resource_id']) && ! empty($item['quantity']))
            ->map(fn ($item) => [
                'order_id' => $order->id,
                'resource_id' => (int) $item['resource_id'],
                'quantity' => (float) $item['quantity'],
                'created_at' => now(),
                'updated_at' => now(),
            ])
            ->values()
            ->all();

        if (! empty($payload)) {
            FoodItem::insert($payload);
        }
    }

    public function updateStockThreshold(int $kitchenId, int $resourceId, float $minimumQuantity, ?User $actor = null): void
    {
        DB::transaction(function () use ($kitchenId, $resourceId, $minimumQuantity, $actor) {
            $pivotRow = DB::table('kitchen_resources')
                ->where('kitchen_id', $kitchenId)
                ->where('resource_id', $resourceId)
                ->lockForUpdate()
                ->first();

            DB::table('kitchen_resources')->updateOrInsert(
                [
                    'kitchen_id' => $kitchenId,
                    'resource_id' => $resourceId,
                ],
                [
                    'quantity' => $pivotRow->quantity ?? 0,
                    'minimum_quantity' => $minimumQuantity,
                    'updated_at' => now(),
                    'created_at' => $pivotRow->created_at ?? now(),
                ]
            );

            $this->activityLog->log('kitchen.inventory.threshold.updated', null, [
                'kitchen_id' => $kitchenId,
                'resource_id' => $resourceId,
                'old_minimum_quantity' => (float) ($pivotRow->minimum_quantity ?? 0),
            ], [
                'kitchen_id' => $kitchenId,
                'resource_id' => $resourceId,
                'minimum_quantity' => $minimumQuantity,
                'updated_by' => $actor?->id,
            ]);
        });
    }
}
