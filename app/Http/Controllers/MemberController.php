<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MemberController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->hasRole('مدير النظام')){
            $members = Member::all();
            return view('members.index', compact('members'));
        }

        $members = Member::where('user_id', Auth::id())->get();
        return view('members.index2', compact('members'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('area_id', '!=', null)->get();
        $member = null;
        return view('members.create', compact('users', 'member'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'cv' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        $photoPath = $request->file('photo') ? $request->file('photo')->store('memberPhotos', 'public') : null;

        Member::create([
            'name' => $request->name,
            'photo' => $photoPath,
            'cv' => $request->cv,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    /**
     * Abort with 403 if the current user does not own this member record.
     */
    private function authorizeOwnership(Member $member): void
    {
        if (!Auth::user()->hasRole('مدير النظام') && $member->user_id !== Auth::id()) {
            abort(403);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $this->authorizeOwnership($member);
        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $this->authorizeOwnership($member);
        $users = User::where('area_id', '!=', null)->get();
        return view('members.edit', compact('member', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $this->authorizeOwnership($member);
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'cv' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($request->file('photo')) {
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $photoPath = $request->file('photo')->store('memberPhotos', 'public');
        } else {
            $photoPath = $member->photo;
        }

        $member->update([
            'name' => $request->name,
            'photo' => $photoPath,
            'cv' => $request->cv,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('members.index')->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $this->authorizeOwnership($member);

        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }
        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
}
