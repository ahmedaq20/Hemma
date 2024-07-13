<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class UserController
{
    public function create(){
        $users = User::all();
        $roles = Role::pluck('name','name')->all();
        $areas = Area::all();
        return view('user.index', compact('users', 'areas', 'roles'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username'  => ['required', 'max:15', 'string', 'unique:'.User::class],
            'password' => ['required'],
            'area_id'  => 'required|exists:areas,id',
            'phone'  => 'required|numeric',
        ]);
        $request->merge([
            'email' => $request->username . '@almawasi-ass.com',
        ]);

//        dd($request->all());
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'area_id' => $request->area_id,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.create')->with('success', 'تمت إضافة المستخدم ' . $request->name . ' بنجاح');
    }
}
