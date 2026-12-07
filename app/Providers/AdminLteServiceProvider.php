<?php

namespace App\Providers;

use App\Enums\OrderStatus;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;
use Modules\Customer\Support\CustomerMenuBuilder;

class AdminLteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CustomerMenuBuilder::class);
    }

    public function boot(): void
    {
        $this->setAdminLteLayout();

        Event::listen(BuildingMenu::class, function (BuildingMenu $event): void {
            $request = request();

            if ($request->is('admin', 'admin/*')) {
                $this->addAdminMenu($event);
            } elseif ($request->is('customer', 'customer/*')) {
                $this->addGuardMenu('customer', 'customer', $event);
            } elseif ($request->is('author', 'author/*')) {
                $this->addGuardMenu('author', 'author', $event);
            } elseif ($request->is('publisher', 'publisher/*')) {
                $this->addGuardMenu('publisher', 'publisher', $event);
            } else {
                if (auth()->guard('admin')->check()) {
                    $this->addAdminMenu($event);
                } elseif (auth()->guard('customer')->check()) {
                    $this->addGuardMenu('customer', 'customer', $event);
                } elseif (auth()->guard('author')->check()) {
                    $this->addGuardMenu('author', 'author', $event);
                } elseif (auth()->guard('publisher')->check()) {
                    $this->addGuardMenu('publisher', 'publisher', $event);
                }
            }
        });
    }

    private function addGuardMenu(string $guard, string $menuKey, BuildingMenu $event): void
    {
        $user = auth()->guard($guard)->user();

        if ($user === null) {
            return;
        }

        $items = config("adminlte.menus.{$menuKey}", []);

        if (! is_array($items)) {
            return;
        }

        if ($guard === 'customer' && $user instanceof Customer) {
            $items = app(CustomerMenuBuilder::class)->build($items, $user);
        }

        foreach ($items as $item) {
            $event->menu->add($item);
        }
    }

    private function addAdminMenu(BuildingMenu $event): void
    {
        if (! auth()->guard('admin')->check()) {
            return;
        }

        /** @var Admin $admin */
        $admin = auth()->guard('admin')->user();
        unset($admin); // Available for permission-aware menu logic.

        $adminMenu = config('adminlte.menus.admin', []);

        if (! is_array($adminMenu)) {
            return;
        }

        // The uploaded Order model exposes scopeStatus(), not matchStatus().
        $pendingOrders = Order::query()->status(OrderStatus::Pending)->count();

        foreach ($adminMenu as $item) {
            if (is_array($item)) {
                $item = $this->injectPendingOrderBadge($item, $pendingOrders);
            }

            $event->menu->add($item);
        }
    }

    /** @param array<string, mixed> $item */
    private function injectPendingOrderBadge(array $item, int $pendingOrders): array
    {
        if (($item['text'] ?? null) === 'Pending Orders') {
            $item['label'] = $pendingOrders ?: null;
            $item['label_color'] = 'warning';
        }

        if (isset($item['submenu']) && is_array($item['submenu'])) {
            $item['submenu'] = array_map(
                fn (mixed $child): mixed => is_array($child)
                    ? $this->injectPendingOrderBadge($child, $pendingOrders)
                    : $child,
                $item['submenu'],
            );
        }

        return $item;
    }

    private function setAdminLteLayout(): void
    {
        $request = request();

        if ($request->is('admin', 'admin/*')) {
            Config::set([
                'adminlte.dashboard_url' => 'admin.dashboard',
                'adminlte.logout_url' => 'admin.logout',
                'adminlte.login_url' => 'admin.login',
                'adminlte.register_url' => 'admin.register',
                'adminlte.password_reset_url' => 'admin.password.request',
                'adminlte.password_email_url' => 'admin.password.email',
                'adminlte.usermenu_enabled' => true,
            ]);
        } elseif ($request->is('author', 'author/*')) {
            Config::set([
                'adminlte.dashboard_url' => 'author.dashboard',
                'adminlte.logout_url' => 'author.logout',
                'adminlte.login_url' => 'author.login',
                'adminlte.register_url' => false,
                'adminlte.password_reset_url' => false,
                'adminlte.password_email_url' => false,
                'adminlte.usermenu_enabled' => true,
            ]);
        } elseif ($request->is('publisher', 'publisher/*')) {
            Config::set([
                'adminlte.dashboard_url' => 'publisher.dashboard',
                'adminlte.logout_url' => 'publisher.logout',
                'adminlte.login_url' => 'publisher.login',
                'adminlte.register_url' => false,
                'adminlte.password_reset_url' => false,
                'adminlte.password_email_url' => false,
                'adminlte.usermenu_enabled' => true,
            ]);
        } elseif ($request->is('customer', 'customer/*')) {
            Config::set([
                'adminlte.dashboard_url' => 'customer.dashboard',
                'adminlte.logout_url' => 'customer.logout',
                'adminlte.login_url' => 'customer.login',
                'adminlte.register_url' => 'customer.register',
                'adminlte.password_reset_url' => 'customer.password.request',
                'adminlte.password_email_url' => 'customer.password.email',
                'adminlte.usermenu_enabled' => true,
            ]);
        }
    }
}
