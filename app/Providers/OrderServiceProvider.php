<?php

namespace App\Providers;

use App\Repositories\Order\EloquentOrderRepository;
use App\Repositories\Order\OrderRepositoryInterface;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class OrderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
    }

    public function boot(): void
    {
        RateLimiter::for('checkout', function (Request $request): array {
            $identity = $this->requestIdentity($request);

            if ($request->routeIs('checkout.store')) {
                return [
                    Limit::perMinute(5)
                        ->by('checkout:store:minute:'.$identity),

                    Limit::perHour(20)
                        ->by('checkout:store:hour:'.$identity),
                ];
            }

            return [
                Limit::perMinute(30)
                    ->by('checkout:quote:minute:'.$identity),

                Limit::perHour(300)
                    ->by('checkout:quote:hour:'.$identity),
            ];
        });

        RateLimiter::for('order-tracking', function (Request $request): array {
            $identity = $this->requestIdentity($request);

            return [
                Limit::perMinute(10)
                    ->by('order-tracking:minute:'.$identity),

                Limit::perHour(60)
                    ->by('order-tracking:hour:'.$identity),
            ];
        });
    }

    private function requestIdentity(Request $request): string
    {
        foreach (['customer', 'admin', 'web'] as $guard) {
            $user = $request->user($guard);

            if ($user?->getAuthIdentifier() !== null) {
                return $guard.':'.$user->getAuthIdentifier();
            }
        }

        return 'ip:'.$request->ip();
    }
}
