<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService,
        private readonly SeoService $seoService
    ) {
    }

    /**
     * Display General Appearance settings (Site Title, Tagline, Logo, Favicon, Locale).
     */
    public function general(): View
    {
        $settings = $this->settingService->all();

        return view('admin::appearance.general', compact('settings'));
    }

    /**
     * Update General Appearance settings.
     */
    public function updateGeneral(Request $request): RedirectResponse
    {
        $rules = [
            'settings.site_name' => ['required', 'string', 'max:120'],
            'settings.site_tagline' => ['nullable', 'string', 'max:180'],
            'settings.timezone' => ['required', 'string'],
            'settings.default_locale' => ['required', 'string', 'in:en,bn'],
            'settings.date_format' => ['required', 'string'],
            'settings.time_format' => ['required', 'string'],
            'settings.site_logo' => ['nullable', 'string', 'max:500'],
            'settings.favicon' => ['nullable', 'string', 'max:500'],
            'settings.homepage_newly_released_limit' => ['nullable', 'integer', 'in:6,12,18,24'],
            'settings.catalog_products_per_page' => ['nullable', 'integer', 'in:12,18,24,30,36,48'],
        ];

        if ($request->hasFile('files.site_logo') && $request->file('files.site_logo')->isValid()) {
            $rules['files.site_logo'] = ['file', 'image', 'mimes:png,jpeg,jpg,webp,svg', 'max:3072'];
        }
        if ($request->hasFile('files.favicon') && $request->file('files.favicon')->isValid()) {
            $rules['files.favicon'] = ['file', 'mimes:ico,png,svg,webp', 'max:1024'];
        }

        $validated = $request->validate($rules);

        $this->settingService->updateMany(
            values: $request->input('settings', []),
            files: $request->file('files', [])
        );

        \Illuminate\Support\Facades\Cache::increment('catalog:version');

        return back()->with('success', 'General Appearance (সাইট পরিচিতি ও লোগো) সফলভাবে সংরক্ষিত হয়েছে।');
    }

    /**
     * Display Contact Info settings (Support Email, Phone, Address).
     */
    public function contact(): View
    {
        $settings = $this->settingService->all();

        return view('admin::appearance.contact', compact('settings'));
    }

    /**
     * Update Contact Info settings.
     */
    public function updateContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings.support_email' => ['required', 'email', 'max:255'],
            'settings.support_phone' => ['required', 'string', 'max:50'],
            'settings.business_address' => ['nullable', 'string', 'max:500'],
        ]);

        $this->settingService->updateMany(
            values: $validated['settings'] ?? [],
            files: []
        );

        return back()->with('success', 'Contact Info (যোগাযোগ ও ঠিকানা তথ্য) সফলভাবে সংরক্ষিত হয়েছে।');
    }

    /**
     * Display Announcement Bar settings.
     */
    public function announcement(): View
    {
        $settings = $this->settingService->all();

        return view('admin::appearance.announcement', compact('settings'));
    }

    /**
     * Update Announcement Bar settings.
     */
    public function updateAnnouncement(Request $request): RedirectResponse
    {
        $values = $request->input('settings', []);
        $values['announcement_bar_enabled'] = $request->has('settings.announcement_bar_enabled') ? '1' : '0';

        $this->settingService->updateMany(
            values: $values,
            files: []
        );

        return back()->with('success', 'Announcement Bar (টপ নোটিশ বার) সফলভাবে সংরক্ষিত হয়েছে।');
    }

    /**
     * Display Footer & Trust Bar settings.
     */
    public function footer(): View
    {
        $settings = $this->settingService->all();

        return view('admin::appearance.footer', compact('settings'));
    }

    /**
     * Update Footer & Trust Bar settings.
     */
    public function updateFooter(Request $request): RedirectResponse
    {
        $values = $request->input('settings', []);
        $values['footer_trust_bar_enabled'] = $request->has('settings.footer_trust_bar_enabled') ? '1' : '0';
        $values['footer_policy_links_enabled'] = $request->has('settings.footer_policy_links_enabled') ? '1' : '0';

        // Ensure all submitted footer keys exist in the settings table
        foreach ($values as $key => $val) {
            \App\Models\Setting::query()->firstOrCreate(
                ['key' => $key],
                [
                    'group' => 'footer',
                    'value' => (string) ($val ?? ''),
                    'type' => is_numeric($val) ? 'integer' : 'string',
                    'is_public' => true,
                ]
            );
        }

        $this->settingService->updateMany(
            values: $values,
            files: []
        );

        return back()->with('success', 'Footer & Trust Bar (ফুটার ও ট্রাস্ট বার সেটিংস) সফলভাবে সংরক্ষিত হয়েছে।');
    }
}
