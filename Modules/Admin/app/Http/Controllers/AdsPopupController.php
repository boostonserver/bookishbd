<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PopupService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdsPopupController extends Controller
{
    public function __construct(
        private readonly PopupService $popupService,
        private readonly SeoService $seoService
    ) {
    }

    /**
     * Display Header & Footer Scripts and Ad codes.
     */
    public function scripts(): View
    {
        $seoSettings = $this->seoService->all();

        return view('admin::ads_popup.scripts', compact('seoSettings'));
    }

    /**
     * Update Header & Footer Scripts and Ad codes.
     */
    public function updateScripts(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seo_custom_head_scripts' => ['nullable', 'string', 'max:20000'],
            'seo_custom_footer_scripts' => ['nullable', 'string', 'max:20000'],
        ]);

        $this->seoService->updateAll($validated);

        return back()->with('success', 'Scripts & Ad Codes saved successfully.');
    }

    /**
     * Display Promotional Popup settings.
     */
    public function popup(): View
    {
        $popupSettings = $this->popupService->all();
        $popupImageUrl = $this->popupService->getImageUrl();
        $loggedInPopupImageUrl = $this->popupService->getLoggedInImageUrl();

        return view('admin::ads_popup.popup', compact('popupSettings', 'popupImageUrl', 'loggedInPopupImageUrl'));
    }

    /**
     * Update Promotional Popup settings.
     */
    public function updatePopup(Request $request): RedirectResponse
    {
        $rules = [
            'popup_enabled' => ['nullable', 'string', 'in:0,1'],
            'popup_title' => ['nullable', 'string', 'max:150'],
            'popup_description' => ['nullable', 'string', 'max:500'],
            'popup_link' => ['nullable', 'string', 'max:255'],
            'popup_logged_in_title' => ['nullable', 'string', 'max:150'],
            'popup_logged_in_link' => ['nullable', 'string', 'max:255'],
            'popup_logged_in_fallback' => ['required', 'string', 'in:fallback_guest,hide_when_empty'],
            'popup_open_new_tab' => ['nullable', 'string', 'in:0,1'],
            'popup_delay_seconds' => ['required', 'numeric', 'min:0', 'max:60'],
            'popup_frequency' => ['required', 'string', 'in:always,session,once_daily,once_weekly'],
            'popup_target_page' => ['required', 'string', 'in:homepage,all'],
            'popup_image_path' => ['nullable', 'string', 'max:500'],
            'popup_logged_in_image_path' => ['nullable', 'string', 'max:500'],
        ];

        if ($request->hasFile('popup_image_file') && $request->file('popup_image_file')->isValid()) {
            $rules['popup_image_file'] = ['file', 'image', 'mimes:webp,png,jpeg,jpg,avif', 'max:5120'];
        }

        if ($request->hasFile('popup_logged_in_image_file') && $request->file('popup_logged_in_image_file')->isValid()) {
            $rules['popup_logged_in_image_file'] = ['file', 'image', 'mimes:webp,png,jpeg,jpg,avif', 'max:5120'];
        }

        $validated = $request->validate($rules);

        $data = [
            'popup_enabled' => $request->has('popup_enabled') ? '1' : '0',
            'popup_title' => $validated['popup_title'] ?? '',
            'popup_description' => $validated['popup_description'] ?? '',
            'popup_link' => $validated['popup_link'] ?? '/offers',
            'popup_logged_in_title' => $validated['popup_logged_in_title'] ?? '',
            'popup_logged_in_link' => $validated['popup_logged_in_link'] ?? '',
            'popup_logged_in_fallback' => $validated['popup_logged_in_fallback'] ?? 'fallback_guest',
            'popup_open_new_tab' => $request->has('popup_open_new_tab') ? '1' : '0',
            'popup_delay_seconds' => (string) ($validated['popup_delay_seconds'] ?? '2'),
            'popup_frequency' => $validated['popup_frequency'] ?? 'session',
            'popup_target_page' => $validated['popup_target_page'] ?? 'homepage',
            'popup_image_path' => $validated['popup_image_path'] ?? null,
            'popup_logged_in_image_path' => $validated['popup_logged_in_image_path'] ?? '',
        ];

        $imageFile = ($request->hasFile('popup_image_file') && $request->file('popup_image_file')->isValid())
            ? $request->file('popup_image_file')
            : null;

        $loggedInImageFile = ($request->hasFile('popup_logged_in_image_file') && $request->file('popup_logged_in_image_file')->isValid())
            ? $request->file('popup_logged_in_image_file')
            : null;

        $this->popupService->updateAll(
            data: $data,
            imageFile: $imageFile,
            loggedInImageFile: $loggedInImageFile
        );

        return back()->with('success', 'Promotional Popup (প্রমোশনাল পপআপ সেটিংস) সফলভাবে সংরক্ষিত হয়েছে।');
    }
}
