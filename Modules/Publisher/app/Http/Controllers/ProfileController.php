<?php

declare(strict_types=1);

namespace Modules\Publisher\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $publisher = Auth::guard('publisher')->user();
        return view('publisher::profile.edit', compact('publisher'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\Publisher $publisher */
        $publisher = Auth::guard('publisher')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:publishers,email,' . $publisher->id],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        if ($request->hasFile('photo')) {
            $path = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $request->file('photo'),
                'publishers',
                'public',
                800,
                800,
                85,
                'webp'
            );
            $publisher->photo = $path;
        }

        $publisher->name = $validated['name'];
        $publisher->email = $validated['email'];
        $publisher->phone = $validated['phone'] ?? null;
        $publisher->address = $validated['address'] ?? null;
        $publisher->website = $validated['website'] ?? null;
        $publisher->description = $validated['description'] ?? null;
        $publisher->save();

        Alert::success('সফল হয়েছে!', 'আপনার প্রকাশনীর তথ্য সফলভাবে আপডেট করা হয়েছে।');
        return redirect()->route('publisher.profile.edit')->with('success', 'প্রোফাইল সফলভাবে সংরক্ষিত হয়েছে।');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var \App\Models\Publisher $publisher */
        $publisher = Auth::guard('publisher')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($validated['current_password'], $publisher->password)) {
            Alert::error('ভুল তথ্য', 'বর্তমান পাসওয়ার্ডটি সঠিক নয়।');
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ডটি সঠিক নয়।']);
        }

        $publisher->password = Hash::make($validated['password']);
        $publisher->save();

        Alert::success('সফল হয়েছে!', 'আপনার পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে।');
        return redirect()->route('publisher.profile.edit')->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে।');
    }
}
