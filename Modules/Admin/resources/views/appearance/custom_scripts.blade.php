@extends('adminlte::page')

@section('title', 'Custom Scripts & Ads (বিজ্ঞাপন ও কোড ইনজেকশন)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-code mr-2 text-primary"></i>Custom Scripts & Ads (বিজ্ঞাপন ও কোড ইনজেকশন)
            </h1>
            <small class="text-muted">
                Google AdSense, ব্যানার অ্যাড কোড, লাইভ চ্যাটবট ও কাস্টম জাভাস্ক্রিপ্ট/সিএসএস কোড ইনজেক্ট করুন।
            </small>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-success font-weight-bold shadow-sm">
            <i class="fas fa-external-link-alt mr-1"></i> View Live Store
        </a>
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (isset($errors) && $errors->any())
        <x-adminlte-alert theme="danger" title="Error" dismissable>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-adminlte-alert>
    @endif

    <form action="{{ route('admin.appearance.custom-scripts.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
            <div class="card-header bg-light py-3">
                <h5 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fas fa-terminal mr-2 text-dark"></i>Header & Footer Scripts (হেডার ও ফুটার কোড)
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="form-group mb-4">
                    <label for="seo_custom_head_scripts" class="font-weight-bold text-dark">
                        <i class="fas fa-code mr-1 text-primary"></i> Custom &lt;head&gt; Scripts (হেডার কোড - যেমন: AdSense, Custom CSS, Tracking Tags)
                    </label>
                    <textarea name="seo_custom_head_scripts" id="seo_custom_head_scripts"
                              class="form-control font-monospace" rows="8"
                              style="font-family: 'Courier New', monospace; font-size: 13px; background: #0f172a; color: #38bdf8; border-radius: 6px;"
                              placeholder="<!-- Paste Google AdSense auto ads code, meta tags, or analytics scripts here -->">{{ old('seo_custom_head_scripts', $seoSettings['seo_custom_head_scripts'] ?? '') }}</textarea>
                    <small class="form-text text-muted">এই কোডটি সরাসরি ওয়েবসাইটের <code>&lt;head&gt;</code> ট্যাগের ভেতর ইনজেক্ট হবে।</small>
                </div>

                <div class="form-group mb-0">
                    <label for="seo_custom_footer_scripts" class="font-weight-bold text-dark">
                        <i class="fas fa-laptop-code mr-1 text-success"></i> Custom &lt;body&gt; / Footer Scripts (ফুটার কোড - যেমন: Live Chat Widget, Conversion Pixel)
                    </label>
                    <textarea name="seo_custom_footer_scripts" id="seo_custom_footer_scripts"
                              class="form-control font-monospace" rows="8"
                              style="font-family: 'Courier New', monospace; font-size: 13px; background: #0f172a; color: #4ade80; border-radius: 6px;"
                              placeholder="<!-- Paste live chat widgets (Tawk.to, WhatsApp floating button), conversion scripts here -->">{{ old('seo_custom_footer_scripts', $seoSettings['seo_custom_footer_scripts'] ?? '') }}</textarea>
                    <small class="form-text text-muted">এই কোডটি সরাসরি ওয়েবসাইটের <code>&lt;/body&gt;</code> ট্যাগের ঠিক আগে আউটপুট হবে।</small>
                </div>
            </div>
            <div class="card-footer bg-light text-right p-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                    <i class="fas fa-save mr-1"></i> Save Custom Scripts & Ads (সংরক্ষণ করুন)
                </button>
            </div>
        </div>
    </form>
@stop
