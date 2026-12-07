<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrapFour();

        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
                return true;
            }
            return null;
        });

        $this->bootDynamicMailSettings();

        \Illuminate\Auth\Notifications\ResetPassword::createUrlUsing(function (object $notifiable, string $token): string {
            if ($notifiable instanceof \App\Models\Customer) {
                return route('customer.password.reset', [
                    'token' => $token,
                    'email' => $notifiable->getEmailForPasswordReset(),
                ]);
            }

            if ($notifiable instanceof \App\Models\Admin) {
                return route('admin.password.reset', [
                    'token' => $token,
                    'email' => $notifiable->getEmailForPasswordReset(),
                ]);
            }

            return url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
        });
    }

    /**
     * Dynamically override mail configuration from database settings.
     */
    private function bootDynamicMailSettings(): void
    {
        try {
            if (Schema::hasTable('settings')) {
                $mailSettings = Setting::query()
                    ->where('group', 'mail')
                    ->pluck('value', 'key');

                if ($mailSettings->isNotEmpty()) {
                    $mailer = $mailSettings['mail_mailer'] ?? config('mail.default');
                    $encryption = $mailSettings['mail_encryption'] ?? config('mail.mailers.smtp.encryption');
                    if ($encryption === 'null' || $encryption === 'none' || empty($encryption)) {
                        $encryption = null;
                    }

                    Config::set([
                        'mail.default' => $mailer ?: 'smtp',
                        'mail.mailers.smtp.transport' => 'smtp',
                        'mail.mailers.smtp.host' => $mailSettings['mail_host'] ?? config('mail.mailers.smtp.host'),
                        'mail.mailers.smtp.port' => (int) ($mailSettings['mail_port'] ?? config('mail.mailers.smtp.port')),
                        'mail.mailers.smtp.encryption' => $encryption,
                        'mail.mailers.smtp.username' => $mailSettings['mail_username'] ?? config('mail.mailers.smtp.username'),
                        'mail.mailers.smtp.password' => $mailSettings['mail_password'] ?? config('mail.mailers.smtp.password'),
                        'mail.from.address' => $mailSettings['mail_from_address'] ?: config('mail.from.address'),
                        'mail.from.name' => $mailSettings['mail_from_name'] ?: config('mail.from.name'),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Failsafe during setup/migrations
        }
    }
}
