<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kitchen_id' => $this->kitchen_id,
            'resource_id' => $this->resource_id,
            'type' => $this->type,
            'quantity' => (float) $this->quantity,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'kitchen' => $this->whenLoaded('kitchen', fn () => [
                'id' => $this->kitchen?->id,
                'name' => $this->kitchen?->name,
            ]),
            'resource' => $this->whenLoaded('resource', fn () => [
                'id' => $this->resource?->id,
                'name' => $this->resource?->name,
                'unit' => $this->resource?->unit,
            ]),
            'creator' => $this->whenLoaded('creator', fn () => [
                'id' => $this->creator?->id,
                'name' => $this->creator?->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

