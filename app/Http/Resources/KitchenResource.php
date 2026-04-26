<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KitchenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'chef_id' => $this->chef_id,
            'chef' => $this->whenLoaded('chef', fn () => [
                'id' => $this->chef?->id,
                'name' => $this->chef?->name,
            ]),
            'resources_count' => $this->whenCounted('resources'),
            'orders_count' => $this->whenCounted('orders'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

