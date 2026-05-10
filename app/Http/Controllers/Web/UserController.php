<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\Area;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        return view('users.index', [
            'users' => User::with(['area', 'roles'])->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('users.form', [
            'user' => new User(),
            'areas' => Area::orderBy('name')->get(),
            'roles' => class_exists(Role::class) ? Role::where('guard_name', 'web')->orderBy('name')->get() : collect(),
            'selectedRoles' => [],
            'pageTitle' => 'إضافة مستخدم',
            'formAction' => route('users.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        method_exists($user, 'syncRoles') && $user->syncRoles($roles);
        $this->activityLog->log('user.created.web', $user, null, $user->toArray());

        return redirect()->route('users.index')->with('status', 'تم إنشاء المستخدم.');
    }

    public function edit(User $user): View
    {
        return view('users.form', [
            'user' => $user,
            'areas' => Area::orderBy('name')->get(),
            'roles' => class_exists(Role::class) ? Role::where('guard_name', 'web')->orderBy('name')->get() : collect(),
            'selectedRoles' => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->toArray() : [],
            'pageTitle' => 'تعديل المستخدم',
            'formAction' => route('users.update', $user),
            'method' => 'PUT',
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);
        $old = $user->toArray();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        method_exists($user, 'syncRoles') && $user->syncRoles($roles);
        $this->activityLog->log('user.updated.web', $user, $old, $user->toArray());

        return redirect()->route('users.index')->with('status', 'تم تحديث المستخدم.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $old = $user->toArray();
        $user->delete();
        $this->activityLog->log('user.deleted.web', null, $old, null);

        return redirect()->route('users.index')->with('status', 'تم حذف المستخدم.');
    }
}
