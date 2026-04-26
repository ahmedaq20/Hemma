<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function show(): View
    {
        return view('profile.show', [
            'pageTitle' => 'الملف الشخصي',
            'user' => auth()->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $oldValues = $user->only(['name', 'username', 'email']);

        $user->update($request->validated());

        $this->activityLog->log('profile.updated.web', $user, $oldValues, $user->fresh()->only(['name', 'username', 'email']));

        return back()->with('status', 'تم تحديث بيانات الملف الشخصي.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->forceFill([
            'password' => Hash::make($request->validated('password')),
        ])->save();

        $this->activityLog->log('profile.password.updated.web', $user, null, ['user_id' => $user->id]);

        return back()->with('status', 'تم تحديث كلمة المرور.');
    }
}
