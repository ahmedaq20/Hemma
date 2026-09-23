<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LocaleController extends Controller
{
    /**
     * Supported locales.
     *
     * @var array<string>
     */
    protected array $supportedLocales = ['ar', 'en'];

    /**
     * Switch application locale.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, $this->supportedLocales, true)) {
            $request->session()->put('locale', $locale);

            if (auth()->check() && Schema::hasColumn('users', 'locale')) {
                /** @var \App\Models\User $user */
                $user = auth()->user();
                $user->update(['locale' => $locale]);
            }
        }

        return redirect()->back();
    }
}
