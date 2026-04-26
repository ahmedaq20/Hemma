<?php

namespace App\Http\Controllers\Api\V1\Relief;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\JsonResponse;

class AreaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Area::orderBy('name')->get()]);
    }
}
