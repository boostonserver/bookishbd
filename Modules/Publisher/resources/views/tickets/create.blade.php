@extends('adminlte::page')

@section('title', 'নতুন সাপোর্ট টিকেট খুলুন')

@php
    $requestedCategory = match (request('category')) {
        'book_request' => \App\Enums\TicketCategory::NewBookRequest->value,
        'payment' => \App\Enums\TicketCategory::RoyaltyPayment->value,
        'general' => \App\Enums\TicketCategory::GeneralInquiry->value,
        default => request('category', \App\Enums\TicketCategory::GeneralInquiry->value),
    };
    $selectedCategory = old('category', $requestedCategory);
    $selectedPriority = old('priority', \App\Enums\TicketPriority::Medium->value);
@endphp

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0" style="font-weight: 600; color: #181512; font-size: 1.5rem;">
                <i class="fas fa-plus-circle mr-2" style="color: #C9A84C;"></i>নতুন সাপোর্ট টিকেট খুলুন
            </h1>
            <p class="text-muted small mb-0">অ্যাডমিন টিমের কাছে নতুন বইয়ের তথ্য, স্টক আপডেট বা যেকোনো প্রশ্ন পাঠান।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> টিকেট তালিকা
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-none" style="border: 1px solid #e2e8f0; border-top: 3px solid #C9A84C; border-radius: 10px;">
                <div class="card-header bg-white py-3" style="border-bottom: 1px solid #e2e8f0;">
                    <h5 class="m-0" style="font-weight: 600; color: #181512;">
                        <i class="fas fa-edit mr-2" style="color: #C9A84C;"></i>টিকেটের বিবরণ লিখুন
                    </h5>
                </div>
                <form action="{{ route('publisher.tickets.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="category" style="font-weight: 500;">
                                    বিষয় / ক্যাটাগরি <span class="text-danger">*</span>
                                </label>
                                <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                                    @foreach(\App\Enums\TicketCategory::cases() as $cat)
                                        <option value="{{ $cat->value }}" @selected($selectedCategory === $cat->value)>
                                            {{ $cat->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="priority" style="font-weight: 500;">
                                    গুরুত্ব (Priority) <span class="text-danger">*</span>
                                </label>
                                <select name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror" required>
                                    @foreach(\App\Enums\TicketPriority::cases() as $prio)
                                        <option value="{{ $prio->value }}" @selected($selectedPriority === $prio->value)>
                                            {{ $prio->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('priority')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subject" style="font-weight: 500;">
                                সংক্ষিপ্ত শিরোনাম (Subject) <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="subject"
                                   id="subject"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   value="{{ old('subject') }}"
                                   placeholder="যেমন: নতুন বই 'অপেক্ষা' লিস্ট করার অনুরোধ অথবা স্টক আপডেট"
                                   required>
                            @error('subject')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="message" style="font-weight: 500;">
                                বিস্তারিত বার্তা <span class="text-danger">*</span>
                            </label>
                            <textarea name="message"
                                      id="message"
                                      class="form-control ticket-rich-editor @error('message') is-invalid @enderror"
                                      data-height="240"
                                      placeholder="বইয়ের নাম, লেখকের নাম, মূল্য, ISBN, অথবা পেমেন্ট/সমস্যার বিস্তারিত তথ্য লিখুন...">{!! old('message') !!}</textarea>
                            @error('message')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="attachments" style="font-weight: 500;">
                                ফাইল বা ছবি সংযুক্ত করুন <span class="text-muted small font-weight-normal">(ঐচ্ছিক — সর্বোচ্চ ৫টি, প্রতিটি ১০MB পর্যন্ত)</span>
                            </label>
                            <input type="file"
                                   name="attachments[]"
                                   id="attachments"
                                   class="form-control-file border rounded p-2 w-100 bg-light @error('attachments') is-invalid @enderror"
                                   multiple
                                   accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xlsx,.zip">
                            <small class="form-text text-muted">সমর্থিত ফরম্যাট: JPG, PNG, WEBP, PDF, DOC, DOCX, XLSX, ZIP</small>
                            @error('attachments')
                                <span class="text-danger small d-block">{{ $message }}</span>
                            @enderror
                            @error('attachments.*')
                                <span class="text-danger small d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between align-items-center" style="border-top: 1px solid #e2e8f0;">
                        <span class="text-muted small">
                            <i class="fas fa-shield-alt mr-1 text-success"></i>টিকেট সাবমিট করলে অ্যাডমিন টিম দ্রুত ইমেইল ও ড্যাশবোর্ডে নোটিফিকেশন পাবে।
                        </span>
                        <button type="submit" class="btn btn-primary px-4" style="font-weight: 500;">
                            <i class="fas fa-paper-plane mr-1"></i> টিকেট সাবমিট করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@include('partials.tickets.summernote')
