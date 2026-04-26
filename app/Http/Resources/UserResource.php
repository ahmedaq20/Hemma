<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'area' => $this->area?->name,
            'roles' => method_exists($this, 'getRoleNames') ? $this->getRoleNames()->values() : [],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
