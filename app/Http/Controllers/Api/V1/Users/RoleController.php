<?php

namespace App\Http\Controllers\Api\V1\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => class_exists(Role::class) ? Role::query()->orderBy('name')->get() : [],
        ]);
    }

    public function assign(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'roles' => ['required', 'array'],
            'roles.*' => ['string'],
        ]);

        $user = User::findOrFail($data['user_id']);
        method_exists($user, 'syncRoles') && $user->syncRoles($data['roles']);

        return response()->json(['message' => __('تم تحديث الأدوار.')]);
    }
}
