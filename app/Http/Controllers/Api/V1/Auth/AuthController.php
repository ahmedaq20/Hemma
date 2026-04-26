<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\ActivityLogService;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly ActivityLogService $activityLog
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $user = $this->authService->attempt($request->validated());
        $token = $this->authService->issueToken($user, 'massar-api');

        $this->activityLog->log('auth.login', $user, null, ['token_issued' => true]);

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user->load('area')),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();
        $this->activityLog->log('auth.logout', $request->user());

        return response()->json(['message' => __('تم تسجيل الخروج.')]);
    }
}
