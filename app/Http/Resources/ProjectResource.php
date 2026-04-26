<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'cycle' => $this->cycle?->name,
            'beneficiaries_number' => $this->beneficiaries_number,
            'assigned_people_count' => $this->whenCounted('people'),
            'area_limits' => $this->areaLimits->map(fn ($limit) => [
                'area_id' => $limit->area_id,
                'max_people' => $limit->max_people,
            ]),
        ];
    }
}
