@extends('adminlte::page')

@section('title', 'Pages / পৃষ্ঠা ব্যবস্থাপনা')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-file-alt mr-2 text-primary"></i>Pages / পৃষ্ঠা ব্যবস্থাপনা
            </h1>
            <small class="text-muted">
                স্টোরফ্রন্টের শর্তাবলী, পলিসি এবং অন্যান্য তথ্যবহুল পৃষ্ঠা পরিচালনা করুন।
            </small>
        </div>
        <div>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary font-weight-bold shadow-sm">
                <i class="fas fa-plus mr-1"></i> Add New Page (নতুন পৃষ্ঠা তৈরি করুন)
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (session('error'))
        <x-adminlte-alert theme="danger" title="Alert" dismissable>
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
        </x-adminlte-alert>
    @endif

    <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.pages.index') }}" class="form-row align-items-center">
                <div class="col-md-5 my-1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="পৃষ্ঠার নাম বা স্লাগ খুঁজুন..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 my-1">
                    <select name="status" class="form-control">
                        <option value="">সকল স্ট্যাটাস</option>
                        <option value="published" @selected(request('status') === 'published')>প্রকাশিত (Published)</option>
                        <option value="draft" @selected(request('status') === 'draft')>ড্রাফট (Draft)</option>
                    </select>
                </div>
                <div class="col-md-4 my-1 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary mr-2">
                        <i class="fas fa-filter mr-1"></i> ফিল্টার
                    </button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-light border">
                            <i class="fas fa-undo mr-1"></i> রিসেট
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border" style="border-radius: 8px;">
        <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-list mr-2 text-secondary"></i>সকল পৃষ্ঠা ({{ $pages->total() }}টি)
            </h5>
            <small class="text-muted"><i class="fas fa-info-circle mr-1"></i>সিস্টেম পেজগুলো মুছে ফেলা যাবে না, তবে কন্টেন্ট এডিট করা যাবে</small>
        </div>

        <div class="card-body p-0">
            @if ($pages->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                    <h5 class="font-weight-bold text-dark">কোনো পৃষ্ঠা পাওয়া যায়নি</h5>
                    <p class="text-muted">নতুন পৃষ্ঠা তৈরি করতে ওপরের 'Add New Page' বাটনে ক্লিক করুন।</p>
                    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary btn-sm font-weight-bold mt-2">
                        <i class="fas fa-plus mr-1"></i> Create First Page
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>পৃষ্ঠার শিরোনাম (Title)</th>
                                <th>স্লাগ (URL Slug)</th>
                                <th class="text-center" style="width: 120px;">স্ট্যাটাস</th>
                                <th style="width: 160px;">সর্বশেষ আপডেট</th>
                                <th class="text-right" style="width: 180px;">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pages as $page)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $page->title }}</div>
                                        @if($page->is_system)
                                            <span class="badge badge-info" style="font-size: 10px;">
                                                <i class="fas fa-cog mr-1"></i>সিস্টেম পলিসি
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <code>/{{ $page->slug }}</code>
                                    </td>
                                    <td class="text-center">
                                        @if ($page->status === 'published')
                                            <span class="badge badge-success px-2 py-1">
                                                <i class="fas fa-check-circle mr-1"></i>প্রকাশিত
                                            </span>
                                        @else
                                            <span class="badge badge-secondary px-2 py-1">
                                                <i class="fas fa-clock mr-1"></i>ড্রাফট
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $page->updated_at->format('d M Y, h:i A') }}</small>
                                    </td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ $page->url }}" target="_blank" class="btn btn-default" title="স্টোরফ্রন্টে দেখুন">
                                                <i class="fas fa-external-link-alt text-info"></i>
                                            </a>
                                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-default" title="এডিট করুন">
                                                <i class="fas fa-edit text-primary"></i>
                                            </a>
                                            @if(!$page->is_system)
                                                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই পৃষ্ঠাটি মুছে ফেলতে চান?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-default" title="মুছে ফেলুন">
                                                        <i class="fas fa-trash text-danger"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($pages->hasPages())
            <div class="card-footer py-2">
                {{ $pages->links() }}
            </div>
        @endif
    </div>
@stop
