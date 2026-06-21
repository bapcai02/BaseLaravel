<?php

namespace App\Providers;

use App\Constants\RateLimit;
use App\Listeners\DiagnoseApplicationHealth;
use App\Repositories\User\Contracts\UserRepositoryInterface;
use App\Repositories\User\Eloquent\UserRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(DiagnosingHealth::class, DiagnoseApplicationHealth::class);

        RateLimiter::for('auth-login', function (Request $request): array {
            $email = strtolower((string) $request->input('email', ''));

            return [
                Limit::perMinute(RateLimit::AUTH_LOGIN_PER_MINUTE)->by($request->ip()),
                Limit::perMinute(RateLimit::AUTH_LOGIN_PER_MINUTE)->by($email !== '' ? $email : $request->ip()),
            ];
        });

        RateLimiter::for('auth-refresh', function (Request $request): Limit {
            return Limit::perMinute(RateLimit::AUTH_REFRESH_PER_MINUTE)->by($request->ip());
        });
    }
}
