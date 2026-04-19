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
        $users = User::all();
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
            'name' => ['required', 'string', 'max:255'],
            'phone' => 'required|numeric',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name',
        ]);

        if ($request->area_id == 'null'){
            $request->merge([
               'area_id' => null
            ]);
        }

        $user->update([
            'name' => $request->name,
            'area_id' => $request->area_id,
            'phone' => $request->phone,
        ]);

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
        $username = $request->username;
        $user = User::where('username', $username)
            ->first();

        if ($user !== null && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            $token = DB::table('personal_access_tokens')
                ->where('tokenable_id', $user->id) // Replace with your condition to retrieve the token
                ->value('token');

            if (Auth::check()) {
                return response()->json([
                    'user' => $user,
                    'token' => $token,
                ]);
            } else {
                return response()->json([
                    'error' => 'User authentication failed after login attempt.',
                    'code' => 401
                ]);
            }

        }
        return response()->json([
            'error' => '',
            'code' => 401
        ]);
    }
}
