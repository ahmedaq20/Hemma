<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        return view('access.roles.index', [
            'roles' => Role::with(['permissions', 'users'])->orderBy('name')->get(),
            'permissions' => Permission::orderBy('name')->get(),
            'users' => User::with('roles')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('access.roles.form', [
            'role' => new Role(),
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function edit(Role $role): View
    {
        return view('access.roles.form', [
            'role' => $role,
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);
        $role->syncPermissions($data['permissions'] ?? []);
        $this->activityLog->log('role.created.web', $role, null, $role->load('permissions')->toArray());

        return redirect()->route('access.roles.index')->with('status', 'تم إنشاء الدور.');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,'.$role->id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $old = $role->load('permissions')->toArray();
        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);
        $this->activityLog->log('role.updated.web', $role, $old, $role->load('permissions')->toArray());

        return redirect()->route('access.roles.index')->with('status', 'تم تحديث الدور.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $old = $role->load('permissions')->toArray();
        $role->delete();
        $this->activityLog->log('role.deleted.web', null, $old, null);

        return redirect()->route('access.roles.index')->with('status', 'تم حذف الدور.');
    }
}
