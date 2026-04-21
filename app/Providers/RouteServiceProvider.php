<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Default path to redirect after login (tidak digunakan langsung karena kita pakai redirectToRole()).
     */
    public const HOME = '/dashboard';

    /**
     * Custom redirect berdasarkan role setelah login.
     * Dipanggil dari AuthenticatedSessionController.
     */
    public static function redirectToRole(): string
    {
        $user = Auth::user();

        if (!$user) {
            return '/login'; // fallback jika user null
        }

        return match ($user->role) {
            'admin'   => '/admin/dashboard',
            'founder' => '/founder/dashboard',
            'manager' => '/manager/dashboard',
            'staff'   => '/staff/dashboard',
            default   => '/',
        };
    }

    /**
     * Boot method untuk mendefinisikan route routes/web.php dan routes/api.php
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });
    }

    /**
     * Konfigurasi rate limiter.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(
                $request->user()?->id ?: $request->ip()
            );
        });
    }
}
