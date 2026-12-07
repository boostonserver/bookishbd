<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the logged-in admin profile settings page.
     */
    public function index(): View
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();
        $roles = $admin->roles()->pluck('name')->toArray();
        $permissions = $admin->getAllPermissions()->pluck('name')->toArray();

        return view('admin::profile.index', compact('admin', 'roles', 'permissions'));
    }

    /**
     * Update the logged-in admin's profile information (name, email, avatar).
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
            'avatar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,avif', 'max:10240'],
            'avatar_path' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            // Delete old avatar if exists
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }

            $path = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $request->file('avatar'),
                'admins',
                'public',
                600,
                600,
                85,
                'webp'
            );
            $admin->avatar = $path;
        } elseif ($request->filled('avatar_path')) {
            $admin->avatar = $request->input('avatar_path');
        }

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->save();

        return back()->with('success', 'আপনার অ্যাডমিন প্রোফাইল সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Update the logged-in admin's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'বর্তমান পাসওয়ার্ড প্রদান করুন।',
            'password.required' => 'নতুন পাসওয়ার্ড প্রদান করুন।',
            'password.min' => 'নতুন পাসওয়ার্ড অন্তত ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'কনফার্ম পাসওয়ার্ড মেলেনি।',
        ]);

        if (!Hash::check($validated['current_password'], $admin->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ডটি সঠিক নয়!'])->with('error', 'বর্তমান পাসওয়ার্ড সঠিক নয়।');
        }

        $admin->password = Hash::make($validated['password']);
        $admin->save();

        return back()->with('success', 'আপনার পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে।');
    }

    /**
     * Remove the logged-in admin's custom avatar.
     */
    public function removeAvatar(): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
            Storage::disk('public')->delete($admin->avatar);
        }

        $admin->avatar = null;
        $admin->save();

        return back()->with('success', 'প্রোফাইল ছবি সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
