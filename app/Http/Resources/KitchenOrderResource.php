<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KitchenOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kitchen_id' => $this->kitchen_id,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'delivered_by' => $this->delivered_by,
            'delivered_at' => $this->delivered_at,
            'kitchen' => $this->whenLoaded('kitchen', fn () => [
                'id' => $this->kitchen?->id,
                'name' => $this->kitchen?->name,
            ]),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'resource_id' => $item->resource_id,
                'resource_name' => $item->resource?->name,
                'resource_unit' => $item->resource?->unit,
                'quantity' => (float) $item->quantity,
            ])->values()),
            'creator' => $this->whenLoaded('creator', fn () => [
                'id' => $this->creator?->id,
                'name' => $this->creator?->name,
            ]),
            'deliverer' => $this->whenLoaded('deliverer', fn () => [
                'id' => $this->deliverer?->id,
                'name' => $this->deliverer?->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

