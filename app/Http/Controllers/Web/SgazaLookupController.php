<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SgazaLookupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SgazaLookupController extends Controller
{
    public function __construct(private readonly SgazaLookupService $lookupService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_number' => ['required', 'string', 'max:50'],
        ]);

        $person = $this->lookupService->findByIdentityNumber($data['id_number']);

        if (! $person) {
            return response()->json([
                'found' => false,
                'message' => 'لم يتم العثور على بيانات في سجل sgaza.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'data' => $person,
        ]);
    }
}
