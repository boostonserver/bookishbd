@extends('adminlte::page')

@section('title', 'নতুন সাপোর্ট টিকেট খুলুন')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-plus-circle text-primary mr-2"></i>নতুন সাপোর্ট টিকেট খুলুন
            </h1>
            <p class="text-muted small mb-0">অ্যাডমিন টিমের কাছে নতুন বইয়ের তথ্য, স্টক আপডেট বা প্রশ্ন পাঠান।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> টিকেট তালিকা
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <form action="{{ route('publisher.tickets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label font-weight-bold">টিকেটের বিষয়শ্রেণী (Category) <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                            <option value="book_request" @selected(old('category', request('category')) === 'book_request')>নতুন বই অন্তর্ভুক্তির রিকোয়েস্ট (New Book)</option>
                            <option value="stock_update" @selected(old('category', request('category')) === 'stock_update')>স্টক আপডেট রিকোয়েস্ট (Stock Update)</option>
                            <option value="payment" @selected(old('category', request('category')) === 'payment')>পেমেন্ট সংক্রান্ত বিষয় (Payment)</option>
                            <option value="general" @selected(old('category', request('category', 'general')) === 'general')>সাধারণ অনুসন্ধান (General Inquiry)</option>
                        </select>
                        @error('category')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="priority" class="form-label font-weight-bold">অগ্রাধিকার (Priority) <span class="text-danger">*</span></label>
                        <select name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror" required>
                            <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normal (সাধারণ)</option>
                            <option value="high" @selected(old('priority') === 'high')>High (জরুরি)</option>
                            <option value="urgent" @selected(old('priority') === 'urgent')>Urgent (অতি জরুরি)</option>
                        </select>
                        @error('priority')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label font-weight-bold">বিষয় (Subject) <span class="text-danger">*</span></label>
                    <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject', request('subject')) }}" placeholder="টিকেটের সংক্ষেপ বিষয় লিখুন..." required>
                    @error('subject')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label font-weight-bold">বিস্তারিত বিবরণ (Message) <span class="text-danger">*</span></label>
                    <textarea name="message" id="message" rows="6" class="form-control @error('message') is-invalid @enderror" placeholder="আপনার বার্তা বা রিকোয়েস্টের বিস্তারিত লিখুন..." required>{{ old('message') }}</textarea>
                    @error('message')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="attachments" class="form-label font-weight-bold">সংযুক্ত ফাইল (Attachments - ঐচ্ছিক)</label>
                    <input type="file" name="attachments[]" id="attachments" class="form-control-file @error('attachments.*') is-invalid @enderror" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                    <small class="form-text text-muted">ছবি, পিডিএফ বা এক্সেল ফাইল আপলোড করতে পারেন (সর্বোচ্চ ৫টি ফাইল)।</small>
                    @error('attachments.*')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="card-footer bg-light text-right">
                <button type="submit" class="btn btn-primary font-weight-bold px-4">
                    <i class="fas fa-paper-plane mr-1"></i> টিকেট সাবমিট করুন
                </button>
            </div>
        </form>
    </div>
@stop
