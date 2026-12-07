@extends('adminlte::page')

@section('title', 'Edit Page / পৃষ্ঠা সম্পাদনা - ' . $page->title)

@section('plugins.Summernote', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-edit mr-2 text-primary"></i>পৃষ্ঠা সম্পাদনা: {{ $page->title }}
            </h1>
            <small class="text-muted">ক্লাসিক এডিটরে বিষয়বস্তু পরিবর্তন ও সংরক্ষণ করুন।</small>
        </div>
        <div>
            <a href="{{ $page->url }}" target="_blank" class="btn btn-outline-info font-weight-bold mr-2">
                <i class="fas fa-external-link-alt mr-1"></i> ভিউ পৃষ্ঠা
            </a>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary font-weight-bold shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> Back to Pages
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <x-adminlte-alert theme="danger" title="Validation Error" dismissable>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-adminlte-alert>
    @endif

    <form method="POST" action="{{ route('admin.pages.update', $page) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-edit mr-2 text-primary"></i>পৃষ্ঠার মূল তথ্য ও কন্টেন্ট
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title" class="font-weight-bold text-dark">
                                পৃষ্ঠার শিরোনাম (Title) <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $page->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="slug" class="font-weight-bold text-dark">
                                ইউআরএল স্লাগ (Slug) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light font-mono text-xs">{{ url('/') }}/</span>
                                </div>
                                <input type="text" name="slug" id="slug" class="form-control font-mono @error('slug') is-invalid @enderror" value="{{ old('slug', $page->slug) }}" required>
                            </div>
                            @error('slug')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="page-content" class="font-weight-bold text-dark d-flex justify-content-between">
                                <span>কন্টেন্ট ও বিস্তারিত বিবরণ (Classic Editor)</span>
                                <small class="text-muted">টেক্সট, হেডিং, লিস্ট, টেবিল ও লিংক ব্যবহার করুন</small>
                            </label>
                            <textarea name="content" id="page-content" class="form-control @error('content') is-invalid @enderror">{{ old('content', $page->content) }}</textarea>
                            @error('content')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-search mr-2 text-secondary"></i>সার্চ ইঞ্জিন অপ্টিমাইজেশন (SEO Meta)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="meta_title" class="font-weight-bold text-dark">মেটা টাইটেল (Meta Title)</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title) }}" placeholder="গুগল সার্চে প্রদর্শিত টাইটেল...">
                        </div>
                        <div class="form-group mb-0">
                            <label for="meta_description" class="font-weight-bold text-dark">মেটা বিবরণ (Meta Description)</label>
                            <textarea name="meta_description" id="meta_description" rows="3" class="form-control" placeholder="গুগল সার্চের জন্য ১-২ লাইনের বিবরণ...">{{ old('meta_description', $page->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-paper-plane mr-2 text-success"></i>পাবলিকেশন সেটিংস
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="status" class="font-weight-bold text-dark">স্ট্যাটাস</label>
                            <select name="status" id="status" class="form-control">
                                <option value="published" @selected(old('status', $page->status) === 'published')>প্রকাশিত (Published)</option>
                                <option value="draft" @selected(old('status', $page->status) === 'draft')>ড্রাফট (Draft)</option>
                            </select>
                        </div>

                        @if($page->is_system)
                            <div class="alert alert-info py-2 px-3 small">
                                <i class="fas fa-shield-alt mr-1"></i> এটি একটি আবশ্যকীয় সিস্টেম পলিসি পেজ।
                            </div>
                        @endif

                        <hr>

                        <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold shadow-sm">
                            <i class="fas fa-save mr-1"></i> আপডেট সংরক্ষণ করুন (Update Page)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#page-content').summernote({
            placeholder: 'এখানে পৃষ্ঠার বিস্তারিত বিবরণ লিখুন...',
            tabsize: 2,
            height: 380,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'hr']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });
</script>
@stop
