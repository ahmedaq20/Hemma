<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class UserController
{
    public function index()
    {
        $users = User::with(['area:id,name', 'roles:id,name'])->paginate(50);
        $roles = Role::pluck('name', 'name')->all();
        $areas = Area::all();
        return view('dashboard.user.index', compact('users', 'areas', 'roles'));
    }

    public function getUsersJson(): JsonResponse
    {
        $users = User::with('area:id,name')->with('roles:id,name')->get();
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'max:15', 'string', 'unique:' . User::class],
            'password' => ['required', 'string', 'min:8'],
            'area_id' => 'required|exists:areas,id',
            'phone' => 'required|numeric',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name',
        ]);
        $request->merge([
            'email' => $request->username . '@massarpal.org',
        ]);

        if ($request->area_id == 'null'){
            $request->merge([
                'area_id' => null
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'area_id' => $request->area_id,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->roles);

        $user->createToken('auth_token')->plainTextToken;

        return response()->json(['success' => 'Done Successfully']) ;
//        return redirect()->route('user.index')->with('success', 'تمت إضافة المستخدم ' . $request->name . ' بنجاح');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'phone'             => 'required|numeric',
            'roles'             => 'required|array',
            'roles.*'           => 'exists:roles,name',
            'password'          => ['nullable', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['nullable', 'string'],
        ]);

        if ($request->area_id == 'null'){
            $request->merge([
               'area_id' => null
            ]);
        }

        $updateData = [
            'name'    => $request->name,
            'area_id' => $request->area_id,
            'phone'   => $request->phone,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        $user->roles()->detach();
        $user->assignRole($request->roles);

        return redirect()->back()->with('success', 'تم تعديل المستخدم ' . $request->name . ' بنجاح');
    }

    public function destroy(User $user)
    {
        $user = User::findOrFail($user->id)->delete();

        return Redirect::back()->with('success', 'تم حذف المستخدم بنجاح');
    }


    public function getToken(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user !== null && Hash::check($request->password, $user->password)) {
            // Revoke all previous tokens and issue a fresh one so the
            // plaintext token is returned exactly once (never stored).
            $user->tokens()->delete();
            $newToken = $user->createToken('api_token');

            return response()->json([
                'user' => $user->only(['id', 'name', 'username', 'area_id']),
                'token' => $newToken->plainTextToken,
            ]);
        }

        return response()->json([
            'error' => 'بيانات الاعتماد غير صحيحة',
            'code' => 401,
        ], 401);
    }
}
