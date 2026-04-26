<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;

class ZoneController extends Controller
{
    public function index(): JsonResponse
    {
        $zones = Zone::query()
            ->when(request('area'), fn ($query, $area) => $query->where('area_id', $area))
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $zones]);
    }
}
