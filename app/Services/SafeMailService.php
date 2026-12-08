<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SafeMailService
{
    /**
     * Determine whether the SMTP service is configured with valid credentials.
     */
    public static function isConfigured(): bool
    {
        $mailer = (string) (Config::get('mail.default') ?: 'smtp');

        // Log driver is always allowed in local/testing
        if ($mailer === 'log' || $mailer === 'array') {
            return true;
        }

        $host = (string) Config::get('mail.mailers.smtp.host');
        $port = Config::get('mail.mailers.smtp.port');
        $username = (string) Config::get('mail.mailers.smtp.username');
        $password = (string) Config::get('mail.mailers.smtp.password');

        // Must have host, port, username, and password
        return !empty(trim($host)) &&
               !empty($port) &&
               !empty(trim($username)) &&
               !empty(trim($password)) &&
               $host !== '127.0.0.1' &&
               $host !== 'localhost';
    }

    /**
     * Safely send a mailable to a recipient. If SMTP is not configured or fails,
     * it gracefully skips or logs without throwing an exception or crashing the application.
     */
    public static function send(mixed $to, Mailable $mailable): bool
    {
        if (empty($to)) {
            return false;
        }

        if (!self::isConfigured()) {
            Log::info('[SafeMailService] SMTP is not fully configured or is blank. Safely skipped mail to: ' . (is_string($to) ? $to : json_encode($to)));
            return false;
        }

        try {
            $currentTimeout = Config::get('mail.mailers.smtp.timeout');
            if ($currentTimeout === null || (int) $currentTimeout > 5) {
                Config::set('mail.mailers.smtp.timeout', 5);
            }

            Mail::to($to)->send($mailable);
            Log::info('[SafeMailService] Email sent successfully to: ' . (is_string($to) ? $to : json_encode($to)));
            return true;
        } catch (Throwable $e) {
            Log::warning('[SafeMailService] Email delivery failed gracefully: ' . $e->getMessage(), [
                'to' => $to,
                'mailable' => get_class($mailable),
            ]);
            return false;
        }
    }

    /**
     * Dispatch email delivery after the HTTP response is sent to avoid blocking user requests.
     */
    public static function sendAfterResponse(mixed $to, Mailable $mailable): void
    {
        if (empty($to)) {
            return;
        }

        dispatch(static function () use ($to, $mailable): void {
            self::send($to, $mailable);
        })->afterResponse();
    }
}

