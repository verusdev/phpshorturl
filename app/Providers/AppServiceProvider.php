<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('links', function (Request $request) {
            $user = $request->user();

            if ($user && !$user->isFree()) {
                return Limit::none();
            }

            return Limit::perMinute(30)->by(
                $user?->id ?: $request->ip()
            );
        });
    }
}
