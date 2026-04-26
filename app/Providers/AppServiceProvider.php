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

        // General API throttle: 120 req/min per authenticated user, 30 per IP for guests
        RateLimiter::for('api', static function (Request $request) {
            return $request->user()
                ? Limit::perMinute(120)->by('user:'.$request->user()->id)
                : Limit::perMinute(30)->by('ip:'.$request->ip());
        });

        // Strict throttle for write operations: 30 req/min per user
        RateLimiter::for('api-write', static function (Request $request) {
            return $request->user()
                ? Limit::perMinute(30)->by('write:'.$request->user()->id)
                : Limit::perMinute(10)->by('write-ip:'.$request->ip());
        });

        // SGAZA lookup throttle: 20 lookups/min (external API)
        RateLimiter::for('sgaza', static function (Request $request) {
            return Limit::perMinute(20)->by('sgaza:'.($request->user()?->id ?? $request->ip()));
        });

        View::composer('layouts.app', function ($view) {
            $view->with('layoutUnreadMessagesCount', auth()->check()
                ? app(MessageService::class)->unreadCount(auth()->user())
                : 0);
        });
    }
}
