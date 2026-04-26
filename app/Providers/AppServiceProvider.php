<?php

namespace App\Providers;

use App\Services\MessageService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(static function ($user, string $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole('super-admin') ? true : null;
        });

        RateLimiter::for('login', static function (Request $request) {
            return Limit::perMinute(10)->by($request->string('username')->lower().'|'.$request->ip());
        });

        View::composer('layouts.app', function ($view) {
            $view->with('layoutUnreadMessagesCount', auth()->check()
                ? app(MessageService::class)->unreadCount(auth()->user())
                : 0);
        });
    }
}
