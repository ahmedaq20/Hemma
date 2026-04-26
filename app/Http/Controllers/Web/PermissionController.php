<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function index(): View
    {
        return view('access.permissions.index', [
            'permissions' => Permission::with('roles')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        $permission = Permission::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);
        $this->activityLog->log('permission.created.web', $permission, null, $permission->toArray());

        return redirect()->route('access.permissions.index')->with('status', 'تم إنشاء الصلاحية.');
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name,'.$permission->id],
        ]);

        $old = $permission->toArray();
        $permission->update(['name' => $data['name']]);
        $this->activityLog->log('permission.updated.web', $permission, $old, $permission->toArray());

        return redirect()->route('access.permissions.index')->with('status', 'تم تحديث الصلاحية.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $old = $permission->toArray();
        $permission->delete();
        $this->activityLog->log('permission.deleted.web', null, $old, null);

        return redirect()->route('access.permissions.index')->with('status', 'تم حذف الصلاحية.');
    }
}
