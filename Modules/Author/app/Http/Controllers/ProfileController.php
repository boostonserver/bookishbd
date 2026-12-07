<?php

declare(strict_types=1);

namespace Modules\Author\Http\Controllers;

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
        $author = Auth::guard('author')->user();
        return view('author::profile.edit', compact('author'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\Author $author */
        $author = Auth::guard('author')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:authors,email,' . $author->id],
            'phone' => ['nullable', 'string', 'max:32'],
            'website' => ['nullable', 'url', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'bio_bn' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        if ($request->hasFile('photo')) {
            $path = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $request->file('photo'),
                'authors',
                'public',
                800,
                800,
                85,
                'webp'
            );
            $author->photo = $path;
        }

        $author->name = $validated['name'];
        $author->name_bn = $validated['name_bn'] ?? null;
        $author->email = $validated['email'];
        $author->phone = $validated['phone'] ?? null;
        $author->website = $validated['website'] ?? null;
        $author->birth_date = $validated['birth_date'] ?? null;
        $author->bio = $validated['bio'] ?? null;
        $author->bio_bn = $validated['bio_bn'] ?? null;
        $author->save();

        Alert::success('সফল হয়েছে!', 'আপনার লেখক প্রোফাইল সফলভাবে আপডেট করা হয়েছে।');
        return redirect()->route('author.profile.edit')->with('success', 'প্রোফাইল সফলভাবে সংরক্ষিত হয়েছে।');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var \App\Models\Author $author */
        $author = Auth::guard('author')->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($validated['current_password'], $author->password)) {
            Alert::error('ভুল তথ্য', 'বর্তমান পাসওয়ার্ডটি সঠিক নয়।');
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ডটি সঠিক নয়।']);
        }

        $author->password = Hash::make($validated['password']);
        $author->save();

        Alert::success('সফল হয়েছে!', 'আপনার পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে।');
        return redirect()->route('author.profile.edit')->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে।');
    }
}
