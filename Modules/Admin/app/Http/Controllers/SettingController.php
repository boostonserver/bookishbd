<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Setting\UpdateSettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settingService)
    {
        //
    }

    /**
     * Display the grouped settings page.
     */
    public function index(): View
    {
        $groups = collect($this->settingService->grouped())
            ->reject(fn ($settings, $groupName) => in_array(strtolower((string) $groupName), ['seo', 'general', 'contact', 'announcement', 'payment_gateways'], true))
            ->all();

        return view('admin::settings.index', [
            'groups' => $groups,
        ]);
    }

    /**
     * Update all submitted settings.
     */
    public function update(
        UpdateSettingRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        $this->settingService->updateMany(
            values: $validated['settings'] ?? [],
            files: $request->file('files', [])
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }

    /**
     * Send a test email to verify SMTP connection.
     */
    public function testMail(
        \Illuminate\Http\Request $request
    ): RedirectResponse|\Illuminate\Http\JsonResponse {
        $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        try {
            $recipient = (string) $request->input('test_email');
            $appName = config('mail.from.name') ?: config('app.name', 'Granthobazar');

            $submittedSettings = (array) $request->input('settings', []);
            $host = $request->input('mail_host', $submittedSettings['mail_host'] ?? null);
            $port = $request->input('mail_port', $submittedSettings['mail_port'] ?? null);
            $username = $request->input('mail_username', $submittedSettings['mail_username'] ?? null);
            $password = $request->input('mail_password', $submittedSettings['mail_password'] ?? null);
            $encryption = $request->input('mail_encryption', $submittedSettings['mail_encryption'] ?? null);
            $fromAddress = $request->input('mail_from_address', $submittedSettings['mail_from_address'] ?? null);
            $fromName = $request->input('mail_from_name', $submittedSettings['mail_from_name'] ?? null);

            if ($host) {
                if ($encryption === 'null' || $encryption === 'none' || empty($encryption)) {
                    $encryption = null;
                }

                \Illuminate\Support\Facades\Config::set([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.transport' => 'smtp',
                    'mail.mailers.smtp.host' => $host,
                    'mail.mailers.smtp.port' => (int) ($port ?: 587),
                    'mail.mailers.smtp.encryption' => $encryption,
                    'mail.mailers.smtp.username' => $username,
                    'mail.mailers.smtp.password' => $password,
                    'mail.from.address' => $fromAddress ?: config('mail.from.address'),
                    'mail.from.name' => $fromName ?: config('mail.from.name'),
                ]);

                if (app()->bound('mail.manager')) {
                    app('mail.manager')->forgetMailers();
                }
            }

            \Illuminate\Support\Facades\Mail::raw(
                "Hello!\n\nThis is a test email sent from the {$appName} Admin Panel.\nYour SMTP settings are configured properly and active.\n\nTimestamp: " . now()->toDateTimeString(),
                function ($message) use ($recipient, $appName) {
                    $message->to($recipient)
                        ->subject("🎉 SMTP Test Email - {$appName}");
                }
            );

            $msg = "Test email sent successfully to {$recipient}. Please check your inbox or spam folder!";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                ]);
            }

            return redirect()
                ->route('admin.settings.index')
                ->with('success', $msg);
        } catch (\Throwable $e) {
            $errMsg = 'Failed to send test email: ' . $e->getMessage();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errMsg,
                ], 422);
            }

            return redirect()
                ->route('admin.settings.index')
                ->withErrors(['test_mail' => $errMsg]);
        }
    }
}

