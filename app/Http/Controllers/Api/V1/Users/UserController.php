<?php

namespace App\Http\Controllers\Api\V1\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(User::with(['area', 'roles'])->paginate());
    }

    public function store(StoreUserRequest $request): UserResource
    {
        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        method_exists($user, 'syncRoles') && $user->syncRoles($roles);
        $this->activityLog->log('user.created', $user, null, $user->toArray());

        return new UserResource($user->load(['area', 'roles']));
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user->load(['area', 'roles']));
    }

    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $old = $user->toArray();
        $user->update($data);
        method_exists($user, 'syncRoles') && $user->syncRoles($roles);
        $this->activityLog->log('user.updated', $user, $old, $user->toArray());

        return new UserResource($user->load(['area', 'roles']));
    }
}
