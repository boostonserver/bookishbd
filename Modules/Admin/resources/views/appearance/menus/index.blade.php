@extends('adminlte::page')

@section('title', 'Menus (মেনু কাস্টমাইজেশন)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-bars mr-2 text-primary"></i>Menus (মেনু কাস্টমাইজেশন ও ড্রপডাউন বিল্ডার)
            </h1>
            <small class="text-muted">
                ওয়ার্ডপ্রেসের মতো ডায়নামিক মেনু তৈরি করুন, লিংক সাজান এবং মাল্টি-লেভেল ড্রপডাউন মেনু নিয়ন্ত্রণ করুন।
            </small>
        </div>
        <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-success font-weight-bold shadow-sm">
                <i class="fas fa-external-link-alt mr-1"></i> লাইভ স্টোর দেখুন
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="সফল" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (session('error'))
        <x-adminlte-alert theme="danger" title="ত্রুটি" dismissable>
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
        </x-adminlte-alert>
    @endif

    @if ($errors->any())
        <x-adminlte-alert theme="danger" title="ত্রুটি" dismissable>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-adminlte-alert>
    @endif

    {{-- Top Menu Selector Bar --}}
    <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
        <div class="card-body py-2 px-3 bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
            <form action="{{ route('admin.appearance.menus.index') }}" method="GET" class="form-inline d-flex align-items-center flex-wrap gap-2">
                <label for="select-menu-id" class="mr-2 font-weight-bold text-dark mb-0">এডিট করার মেনু নির্বাচন করুন:</label>
                <select name="menu_id" id="select-menu-id" class="form-control form-control-sm mr-2" style="min-width: 220px;" onchange="this.form.submit()">
                    @forelse ($menus as $menu)
                        <option value="{{ $menu->id }}" @selected($selectedMenu && $selectedMenu->id === $menu->id)>
                            {{ $menu->name }} {{ $menu->location === 'primary_header' ? '(মূল হেডার মেনু)' : ($menu->location ? '(' . $menu->location . ')' : '') }}
                        </option>
                    @empty
                        <option value="">কোনো মেনু পাওয়া যায়নি</option>
                    @endforelse
                </select>
                <button type="submit" class="btn btn-sm btn-secondary">
                    <i class="fas fa-check mr-1"></i> নির্বাচন করুন
                </button>
                <span class="mx-2 text-muted">বা</span>
                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#createMenuModal">
                    <i class="fas fa-plus mr-1"></i> নতুন মেনু তৈরি করুন
                </button>
            </form>

            @if ($selectedMenu)
                <div class="text-right">
                    <span class="badge badge-{{ $selectedMenu->location === 'primary_header' ? 'success' : 'info' }} p-1.5 px-2" style="font-size: 12px;">
                        {{ $selectedMenu->location === 'primary_header' ? 'Active: Primary Header' : ($selectedMenu->location ?: 'No location assigned') }}
                    </span>
                </div>
            @endif
        </div>
    </div>

    @if ($selectedMenu)
        <div class="row">
            {{-- Left Column: Add Menu Items Accordion --}}
            <div class="col-lg-4 col-md-5">
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title font-weight-bold text-dark mb-0" style="font-size: 16px;">
                            <i class="fas fa-plus-circle mr-2 text-primary"></i>মেনু আইটেম যোগ করুন
                        </h5>
                    </div>

                    <div class="card-body p-0" id="accordionMenuItems">
                        {{-- 1. Custom Links --}}
                        <div class="border-bottom">
                            <div class="p-3 bg-light font-weight-bold text-dark d-flex justify-content-between align-items-center cursor-pointer"
                                 data-toggle="collapse" data-target="#collapseCustomLinks" aria-expanded="true" style="cursor: pointer;">
                                <span><i class="fas fa-link mr-2 text-muted"></i>কাস্টম লিংক (Custom Link)</span>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                            <div id="collapseCustomLinks" class="collapse show p-3" data-parent="#accordionMenuItems">
                                <div class="form-group mb-2">
                                    <label class="text-xs font-weight-bold mb-1">ইউআরএল (URL):</label>
                                    <input type="text" id="custom-link-url" class="form-control form-control-sm" placeholder="https://... বা /categories" value="https://">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="text-xs font-weight-bold mb-1">লিংক টেক্সট (নাম):</label>
                                    <input type="text" id="custom-link-title" class="form-control form-control-sm" placeholder="যেমন: বিশেষ অফার">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="text-xs font-weight-bold mb-1">আইকন / ইমোজি (ঐচ্ছিক):</label>
                                    <input type="text" id="custom-link-icon" class="form-control form-control-sm" placeholder="যেমন: 🔥 বা ⚡">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="text-xs font-weight-bold mb-1">ব্যাজ টেক্সট (ঐচ্ছিক):</label>
                                    <input type="text" id="custom-link-badge" class="form-control form-control-sm" placeholder="যেমন: নতুন বা হট">
                                </div>
                                <div class="form-group mb-3">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="custom-link-target">
                                        <label class="custom-control-label text-xs" for="custom-link-target">নতুন ট্যাবে খুলবে (_blank)</label>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <button type="button" id="btn-add-custom-link" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> মেনুতে যোগ করুন
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- 2. System Pages & Preset Links --}}
                        <div class="border-bottom">
                            <div class="p-3 bg-light font-weight-bold text-dark d-flex justify-content-between align-items-center cursor-pointer"
                                 data-toggle="collapse" data-target="#collapseSystemPages" style="cursor: pointer;">
                                <span><i class="fas fa-file-alt mr-2 text-muted"></i>সিস্টেম পেজ ও অফার</span>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                            <div id="collapseSystemPages" class="collapse p-3" data-parent="#accordionMenuItems">
                                <div class="max-h-56 overflow-auto border p-2 rounded mb-2 bg-white" style="max-height: 180px;">
                                    @foreach ($systemPages as $page)
                                        <div class="custom-control custom-checkbox mb-1.5">
                                            <input type="checkbox" class="custom-control-input js-system-page-cb"
                                                   id="sys-page-{{ $loop->index }}"
                                                   data-title="{{ $page['title'] }}"
                                                   data-url="{{ $page['url'] }}"
                                                   data-type="{{ $page['type'] }}"
                                                   data-icon="{{ $page['icon'] ?? '' }}">
                                            <label class="custom-control-label text-xs" for="sys-page-{{ $loop->index }}">
                                                @if(!empty($page['icon'])) <span class="mr-1">{{ $page['icon'] }}</span> @endif
                                                {{ $page['title'] }}
                                                <small class="text-muted">({{ $page['url'] }})</small>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-right">
                                    <button type="button" id="btn-add-system-pages" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> মেনুতে যোগ করুন
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Categories --}}
                        <div class="border-bottom">
                            <div class="p-3 bg-light font-weight-bold text-dark d-flex justify-content-between align-items-center cursor-pointer"
                                 data-toggle="collapse" data-target="#collapseCategories" style="cursor: pointer;">
                                <span><i class="fas fa-sitemap mr-2 text-muted"></i>বইয়ের ক্যাটাগরি (Categories)</span>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                            <div id="collapseCategories" class="collapse p-3" data-parent="#accordionMenuItems">
                                <input type="text" class="form-control form-control-sm mb-2 js-filter-list" data-target="#category-list-box" placeholder="ক্যাটাগরি খুঁজুন...">
                                <div id="category-list-box" class="max-h-56 overflow-auto border p-2 rounded mb-2 bg-white" style="max-height: 200px;">
                                    @foreach ($categories as $cat)
                                        <div class="custom-control custom-checkbox mb-1.5 js-list-item">
                                            <input type="checkbox" class="custom-control-input js-category-cb"
                                                   id="cat-item-{{ $cat->id }}"
                                                   data-title="{{ $cat->name }}"
                                                   data-url="/categories/{{ $cat->slug }}"
                                                   data-type="category">
                                            <label class="custom-control-label text-xs" for="cat-item-{{ $cat->id }}">
                                                {{ $cat->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-right">
                                    <button type="button" id="btn-add-categories" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> মেনুতে যোগ করুন
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- 4. Authors --}}
                        <div class="border-bottom">
                            <div class="p-3 bg-light font-weight-bold text-dark d-flex justify-content-between align-items-center cursor-pointer"
                                 data-toggle="collapse" data-target="#collapseAuthors" style="cursor: pointer;">
                                <span><i class="fas fa-user-edit mr-2 text-muted"></i>লেখকবৃন্দ (Authors)</span>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                            <div id="collapseAuthors" class="collapse p-3" data-parent="#accordionMenuItems">
                                <input type="text" class="form-control form-control-sm mb-2 js-filter-list" data-target="#author-list-box" placeholder="লেখক খুঁজুন...">
                                <div id="author-list-box" class="max-h-56 overflow-auto border p-2 rounded mb-2 bg-white" style="max-height: 200px;">
                                    @foreach ($authors as $author)
                                        <div class="custom-control custom-checkbox mb-1.5 js-list-item">
                                            <input type="checkbox" class="custom-control-input js-author-cb"
                                                   id="author-item-{{ $author->id }}"
                                                   data-title="{{ $author->name_bn ?: $author->name }}"
                                                   data-url="/authors/{{ $author->slug }}"
                                                   data-type="author">
                                            <label class="custom-control-label text-xs" for="author-item-{{ $author->id }}">
                                                {{ $author->name_bn ?: $author->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-right">
                                    <button type="button" id="btn-add-authors" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> মেনুতে যোগ করুন
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- 5. Publishers --}}
                        <div>
                            <div class="p-3 bg-light font-weight-bold text-dark d-flex justify-content-between align-items-center cursor-pointer"
                                 data-toggle="collapse" data-target="#collapsePublishers" style="cursor: pointer;">
                                <span><i class="fas fa-book-open mr-2 text-muted"></i>প্রকাশনীসমূহ (Publishers)</span>
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                            <div id="collapsePublishers" class="collapse p-3" data-parent="#accordionMenuItems">
                                <input type="text" class="form-control form-control-sm mb-2 js-filter-list" data-target="#publisher-list-box" placeholder="প্রকাশনী খুঁজুন...">
                                <div id="publisher-list-box" class="max-h-56 overflow-auto border p-2 rounded mb-2 bg-white" style="max-height: 200px;">
                                    @foreach ($publishers as $pub)
                                        <div class="custom-control custom-checkbox mb-1.5 js-list-item">
                                            <input type="checkbox" class="custom-control-input js-publisher-cb"
                                                   id="pub-item-{{ $pub->id }}"
                                                   data-title="{{ $pub->name }}"
                                                   data-url="/publishers/{{ $pub->id }}"
                                                   data-type="publisher">
                                            <label class="custom-control-label text-xs" for="pub-item-{{ $pub->id }}">
                                                {{ $pub->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-right">
                                    <button type="button" id="btn-add-publishers" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus mr-1"></i> মেনুতে যোগ করুন
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Menu Structure & Tree Builder --}}
            <div class="col-lg-8 col-md-7">
                <form id="menu-settings-form" action="{{ route('admin.appearance.menus.update', $selectedMenu) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="card-title font-weight-bold text-dark mb-0 mr-2" style="font-size: 17px;">
                                    <i class="fas fa-bars mr-1 text-primary"></i>Menu Structure: <span class="text-primary">{{ $selectedMenu->name }}</span>
                                </h5>
                            </div>
                            <button type="button" class="btn btn-sm btn-success font-weight-bold js-save-menu-btn shadow-sm">
                                <i class="fas fa-save mr-1"></i> Save Menu (সংরক্ষণ করুন)
                            </button>
                        </div>

                        <div class="card-body bg-light pb-2">
                            <div class="row align-items-center mb-3 bg-white p-3 border rounded">
                                <div class="col-md-5 mb-2 mb-md-0">
                                    <label class="text-xs font-weight-bold text-dark mb-1">মেনুর নাম (Menu Name):</label>
                                    <input type="text" name="name" class="form-control form-control-sm font-weight-bold" value="{{ $selectedMenu->name }}" required>
                                </div>
                                <div class="col-md-5 mb-2 mb-md-0">
                                    <label class="text-xs font-weight-bold text-dark mb-1">ডিসপ্লে অবস্থান (Display Location):</label>
                                    <select name="location" class="form-control form-control-sm">
                                        <option value="">কোনো স্থান নির্দিষ্ট নয় (None)</option>
                                        <option value="primary_header" @selected($selectedMenu->location === 'primary_header')>
                                            Primary Header Navigation (মূল হেডার মেনু)
                                        </option>
                                        <option value="mobile_drawer" @selected($selectedMenu->location === 'mobile_drawer')>
                                            Mobile Navigation Drawer (মোবাইল ড্রয়ার)
                                        </option>
                                        <option value="footer_1" @selected($selectedMenu->location === 'footer_1')>
                                            Footer Column 1
                                        </option>
                                        <option value="footer_2" @selected($selectedMenu->location === 'footer_2')>
                                            Footer Column 2
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end pt-3">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" name="is_active" class="custom-control-input" id="menu_is_active" value="1" @checked($selectedMenu->is_active)>
                                        <label class="custom-control-label text-xs font-weight-bold" for="menu_is_active">সক্রিয়</label>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center" style="font-size: 13px;">
                                <i class="fas fa-info-circle mr-2 text-info" style="font-size: 16px;"></i>
                                <div>
                                    আইটেমগুলোর ডানে <strong>[Sub-item →]</strong> বাটনে ক্লিক করে সহজেই যেকোনো আইটেমকে ড্রপডাউন সাব-মেনু বানাতে পারবেন। <strong>[← Main-item]</strong> দিয়ে মূল মেনুতে ফেরত আনতে পারবেন।
                                </div>
                            </div>

                            {{-- Interactive Items Container --}}
                            <div id="menu-items-tree" class="menu-items-list mb-3">
                                @forelse ($selectedMenu->rootItems as $rootItem)
                                    @include('admin::appearance.menus.partials._item_card', ['item' => $rootItem, 'isChild' => false])
                                    @foreach ($rootItem->allChildren as $childItem)
                                        @include('admin::appearance.menus.partials._item_card', ['item' => $childItem, 'isChild' => true])
                                    @endforeach
                                @empty
                                    <div id="empty-menu-notice" class="text-center py-5 bg-white border border-dashed rounded text-muted">
                                        <i class="fas fa-mouse-pointer fa-2x mb-2 text-gray-300"></i>
                                        <p class="mb-0 font-weight-bold">এই মেনুতে এখনো কোনো আইটেম যোগ করা হয়নি।</p>
                                        <small>বাম পাশের প্যানেল থেকে লিংক বা ক্যাটাগরি সিলেক্ট করে মেনুতে যোগ করুন।</small>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#deleteMenuModal">
                                    <i class="fas fa-trash-alt mr-1"></i> Delete Menu (মুছে ফেলুন)
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span id="save-status-indicator" class="text-xs text-muted mr-2"></span>
                                <button type="button" class="btn btn-sm btn-success font-weight-bold js-save-menu-btn shadow-sm px-4">
                                    <i class="fas fa-save mr-1"></i> Save Menu (সংরক্ষণ করুন)
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Create Menu Modal --}}
    <div class="modal fade" id="createMenuModal" tabindex="-1" role="dialog" aria-labelledby="createMenuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 10px;">
                <form action="{{ route('admin.appearance.menus.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title font-weight-bold" id="createMenuModalLabel">
                            <i class="fas fa-plus mr-1"></i> নতুন মেনু তৈরি করুন
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark text-sm">মেনুর নাম (Menu Name) <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="যেমন: Header Menu, Mobile Menu, Footer Quick Links" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark text-sm">ডিসপ্লে লোকেশন (Display Location)</label>
                            <select name="location" class="form-control">
                                <option value="">কোনো স্থান নির্দিষ্ট নয় (None)</option>
                                <option value="primary_header">Primary Header Navigation (মূল হেডার মেনু)</option>
                                <option value="mobile_drawer">Mobile Navigation Drawer (মোবাইল ড্রয়ার)</option>
                                <option value="footer_1">Footer Column 1</option>
                                <option value="footer_2">Footer Column 2</option>
                            </select>
                            <small class="form-text text-muted">মূল হেডার হিসেবে ব্যবহার করতে চাইলে "Primary Header Navigation" সিলেক্ট করুন।</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-sm btn-primary font-weight-bold">
                            <i class="fas fa-check mr-1"></i> তৈরি করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Menu Modal --}}
    @if ($selectedMenu)
        <div class="modal fade" id="deleteMenuModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content shadow border-0" style="border-radius: 10px;">
                    <form action="{{ route('admin.appearance.menus.destroy', $selectedMenu) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header bg-danger text-white py-3">
                            <h5 class="modal-title font-weight-bold">
                                <i class="fas fa-exclamation-triangle mr-1"></i> মেনু মুছে ফেলার নিশ্চিতকরণ
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-0 text-dark">
                                আপনি কি নিশ্চিতভাবে <strong>"{{ $selectedMenu->name }}"</strong> মেনুটি মুছে ফেলতে চান? এর সকল সাব-আইটেম ও মেনু লিংক মুছে যাবে।
                            </p>
                        </div>
                        <div class="modal-footer bg-light py-2">
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">বাতিল</button>
                            <button type="submit" class="btn btn-sm btn-danger font-weight-bold">
                                <i class="fas fa-trash-alt mr-1"></i> হ্যাঁ, মুছে ফেলুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@stop

@section('css')
<style>
    .cursor-pointer { cursor: pointer; }
    .menu-item-card {
        border-radius: 6px;
        transition: all 0.15s ease;
        margin-bottom: 8px;
    }
    .menu-item-card.is-sub-item {
        margin-left: 36px;
        border-left: 4px solid #007bff !important;
        background-color: #f8faff;
    }
    .menu-item-header {
        background: #ffffff;
        padding: 9px 14px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        user-select: none;
    }
    .menu-item-card.is-sub-item .menu-item-header {
        border-color: #b8daff;
    }
    .menu-item-body {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 14px;
    }
    .drag-handle {
        cursor: grab;
        color: #adb5bd;
    }
    .drag-handle:active {
        cursor: grabbing;
    }
    .badge-subitem {
        font-size: 10px;
        background: #cce5ff;
        color: #004085;
        border-radius: 4px;
        padding: 2px 6px;
        font-weight: 700;
        margin-left: 6px;
    }
</style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const treeContainer = document.getElementById('menu-items-tree');
        const emptyNotice = document.getElementById('empty-menu-notice');
        const saveButtons = document.querySelectorAll('.js-save-menu-btn');
        const saveStatus = document.getElementById('save-status-indicator');

        // Search filtering for categories/authors/publishers lists
        document.querySelectorAll('.js-filter-list').forEach(input => {
            input.addEventListener('input', function () {
                const target = document.querySelector(this.dataset.target);
                const query = this.value.trim().toLowerCase();
                if (!target) return;
                target.querySelectorAll('.js-list-item').forEach(item => {
                    const text = item.textContent.trim().toLowerCase();
                    item.style.display = text.includes(query) ? '' : 'none';
                });
            });
        });

        // Toggle Item Body accordion
        treeContainer?.addEventListener('click', function (e) {
            const toggleBtn = e.target.closest('.js-toggle-item');
            if (toggleBtn) {
                const card = toggleBtn.closest('.menu-item-card');
                const body = card.querySelector('.menu-item-body');
                const icon = toggleBtn.querySelector('i');
                if (body.classList.contains('d-none')) {
                    body.classList.remove('d-none');
                    icon.className = 'fas fa-chevron-up text-muted';
                } else {
                    body.classList.add('d-none');
                    icon.className = 'fas fa-chevron-down text-muted';
                }
            }

            // Remove Item
            const removeBtn = e.target.closest('.js-remove-item');
            if (removeBtn) {
                const card = removeBtn.closest('.menu-item-card');
                if (confirm('আপনি কি এই মেনু আইটেমটি মুছে ফেলতে চান?')) {
                    card.remove();
                    checkEmpty();
                }
            }

            // Move Up
            const moveUpBtn = e.target.closest('.js-move-up');
            if (moveUpBtn) {
                const card = moveUpBtn.closest('.menu-item-card');
                const prev = card.previousElementSibling;
                if (prev && prev.classList.contains('menu-item-card')) {
                    treeContainer.insertBefore(card, prev);
                }
            }

            // Move Down
            const moveDownBtn = e.target.closest('.js-move-down');
            if (moveDownBtn) {
                const card = moveDownBtn.closest('.menu-item-card');
                const next = card.nextElementSibling;
                if (next && next.classList.contains('menu-item-card')) {
                    treeContainer.insertBefore(next, card);
                }
            }

            // Indent / Make Sub-item (Dropdown)
            const indentBtn = e.target.closest('.js-make-subitem');
            if (indentBtn) {
                const card = indentBtn.closest('.menu-item-card');
                const prev = card.previousElementSibling;
                if (!prev || !prev.classList.contains('menu-item-card')) {
                    alert('সাব-মেনু বানাতে উপরে অন্তত একটি প্যারেন্ট মেনু আইটেম থাকতে হবে।');
                    return;
                }
                card.classList.add('is-sub-item');
                let badge = card.querySelector('.badge-subitem');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'badge-subitem';
                    badge.textContent = '↳ সাব-মেনু (Dropdown)';
                    card.querySelector('.menu-item-title-wrap').appendChild(badge);
                }
            }

            // Outdent / Make Main-item
            const outdentBtn = e.target.closest('.js-make-mainitem');
            if (outdentBtn) {
                const card = outdentBtn.closest('.menu-item-card');
                card.classList.remove('is-sub-item');
                card.querySelector('.badge-subitem')?.remove();
            }
        });

        // Real-time title update
        treeContainer?.addEventListener('input', function (e) {
            if (e.target.classList.contains('js-input-title')) {
                const card = e.target.closest('.menu-item-card');
                const label = card.querySelector('.js-card-title-text');
                if (label) {
                    label.textContent = e.target.value.trim() || 'Menu Item';
                }
            }
        });

        function checkEmpty() {
            const items = treeContainer.querySelectorAll('.menu-item-card');
            if (items.length === 0 && emptyNotice) {
                emptyNotice.style.display = 'block';
            } else if (emptyNotice) {
                emptyNotice.style.display = 'none';
            }
        }

        function createItemNode(data) {
            if (emptyNotice) emptyNotice.style.display = 'none';
            const tempId = 'new_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
            const template = `
                <div class="menu-item-card border shadow-xs" data-temp-id="${tempId}">
                    <div class="menu-item-header">
                        <div class="d-flex align-items-center gap-2 menu-item-title-wrap">
                            <i class="fas fa-grip-vertical mr-2 text-muted"></i>
                            <strong class="text-dark js-card-title-text" style="font-size: 13.5px;">${escapeHtml(data.title)}</strong>
                            <span class="badge badge-light border text-muted ml-2" style="font-size: 11px;">${escapeHtml(data.type || 'custom')}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-xs btn-link text-muted js-toggle-item p-1" title="তথ্য সম্পাদন করুন">
                                <i class="fas fa-chevron-down text-muted"></i>
                            </button>
                        </div>
                    </div>

                    <div class="menu-item-body d-none">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="text-xs font-weight-bold mb-1">নেভিগেশন লেবেল (নাম):</label>
                                <input type="text" class="form-control form-control-sm js-input-title" value="${escapeHtml(data.title)}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="text-xs font-weight-bold mb-1">লিংক (URL):</label>
                                <input type="text" class="form-control form-control-sm js-input-url" value="${escapeHtml(data.url)}">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="text-xs font-weight-bold mb-1">আইকন / ইমোজি:</label>
                                <input type="text" class="form-control form-control-sm js-input-icon" value="${escapeHtml(data.icon || '')}" placeholder="যেমন: 🔥">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="text-xs font-weight-bold mb-1">ব্যাজ টেক্সট:</label>
                                <input type="text" class="form-control form-control-sm js-input-badge" value="${escapeHtml(data.badge_text || '')}" placeholder="যেমন: অফার">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="text-xs font-weight-bold mb-1">টার্গেট:</label>
                                <select class="form-control form-control-sm js-input-target">
                                    <option value="_self" ${data.target === '_blank' ? '' : 'selected'}>একই পেজে খুলবে (_self)</option>
                                    <option value="_blank" ${data.target === '_blank' ? 'selected' : ''}>নতুন ট্যাবে খুলবে (_blank)</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-2 mt-2 border-top">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary btn-xs js-move-up" title="উপরে তুলুন">▲ Up</button>
                                <button type="button" class="btn btn-outline-secondary btn-xs js-move-down" title="নিচে নামান">▼ Down</button>
                                <button type="button" class="btn btn-outline-primary btn-xs js-make-subitem" title="সাব-মেনু (ড্রপডাউন) বানান">↳ Sub-item</button>
                                <button type="button" class="btn btn-outline-secondary btn-xs js-make-mainitem" title="মূল মেনু বানান">← Main-item</button>
                            </div>
                            <button type="button" class="btn btn-xs btn-link text-danger font-weight-bold js-remove-item">
                                <i class="fas fa-trash-alt mr-1"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            `;
            const div = document.createElement('div');
            div.innerHTML = template.trim();
            treeContainer.appendChild(div.firstChild);
        }

        function escapeHtml(text) {
            return String(text || '')
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Add Custom Link
        document.getElementById('btn-add-custom-link')?.addEventListener('click', function () {
            const urlInput = document.getElementById('custom-link-url');
            const titleInput = document.getElementById('custom-link-title');
            const iconInput = document.getElementById('custom-link-icon');
            const badgeInput = document.getElementById('custom-link-badge');
            const targetInput = document.getElementById('custom-link-target');

            const url = urlInput.value.trim();
            const title = titleInput.value.trim();

            if (!title) {
                alert('অনুগ্রহ করে লিংক টেক্সট (নাম) লিখুন।');
                titleInput.focus();
                return;
            }

            createItemNode({
                title: title,
                url: url || '#',
                icon: iconInput.value.trim(),
                badge_text: badgeInput.value.trim(),
                target: targetInput.checked ? '_blank' : '_self',
                type: 'custom'
            });

            titleInput.value = '';
            urlInput.value = 'https://';
            iconInput.value = '';
            badgeInput.value = '';
            targetInput.checked = false;
        });

        // Add System Pages
        document.getElementById('btn-add-system-pages')?.addEventListener('click', function () {
            const checkboxes = document.querySelectorAll('.js-system-page-cb:checked');
            if (checkboxes.length === 0) {
                alert('অনুগ্রহ করে অন্তত একটি পেজ সিলেক্ট করুন।');
                return;
            }
            checkboxes.forEach(cb => {
                createItemNode({
                    title: cb.dataset.title,
                    url: cb.dataset.url,
                    icon: cb.dataset.icon || '',
                    type: cb.dataset.type || 'page',
                    target: '_self'
                });
                cb.checked = false;
            });
        });

        // Add Categories
        document.getElementById('btn-add-categories')?.addEventListener('click', function () {
            const checkboxes = document.querySelectorAll('.js-category-cb:checked');
            if (checkboxes.length === 0) {
                alert('অনুগ্রহ করে অন্তত একটি ক্যাটাগরি সিলেক্ট করুন।');
                return;
            }
            checkboxes.forEach(cb => {
                createItemNode({
                    title: cb.dataset.title,
                    url: cb.dataset.url,
                    type: 'category',
                    target: '_self'
                });
                cb.checked = false;
            });
        });

        // Add Authors
        document.getElementById('btn-add-authors')?.addEventListener('click', function () {
            const checkboxes = document.querySelectorAll('.js-author-cb:checked');
            if (checkboxes.length === 0) {
                alert('অনুগ্রহ করে অন্তত একজন লেখক সিলেক্ট করুন।');
                return;
            }
            checkboxes.forEach(cb => {
                createItemNode({
                    title: cb.dataset.title,
                    url: cb.dataset.url,
                    type: 'author',
                    target: '_self'
                });
                cb.checked = false;
            });
        });

        // Add Publishers
        document.getElementById('btn-add-publishers')?.addEventListener('click', function () {
            const checkboxes = document.querySelectorAll('.js-publisher-cb:checked');
            if (checkboxes.length === 0) {
                alert('অনুগ্রহ করে অন্তত একটি প্রকাশনী সিলেক্ট করুন।');
                return;
            }
            checkboxes.forEach(cb => {
                createItemNode({
                    title: cb.dataset.title,
                    url: cb.dataset.url,
                    type: 'publisher',
                    target: '_self'
                });
                cb.checked = false;
            });
        });

        // Serialize & Save Menu Structure
        saveButtons.forEach(btn => {
            btn.addEventListener('click', async function () {
                const form = document.getElementById('menu-settings-form');
                if (!form) return;

                const nameInput = form.querySelector('input[name="name"]');
                if (!nameInput.value.trim()) {
                    alert('অনুগ্রহ করে মেনুর নাম দিন।');
                    nameInput.focus();
                    return;
                }

                // First submit standard menu properties (name, location, is_active)
                const formData = new FormData(form);

                // Build tree structure from UI elements
                const cards = Array.from(treeContainer.querySelectorAll('.menu-item-card'));
                const tree = [];
                let currentRoot = null;

                cards.forEach((card, index) => {
                    const id = card.dataset.id || null;
                    const title = card.querySelector('.js-input-title')?.value.trim() || 'Menu Item';
                    const url = card.querySelector('.js-input-url')?.value.trim() || '#';
                    const icon = card.querySelector('.js-input-icon')?.value.trim() || null;
                    const badgeText = card.querySelector('.js-input-badge')?.value.trim() || null;
                    const target = card.querySelector('.js-input-target')?.value || '_self';
                    const type = card.dataset.type || 'custom';
                    const isSub = card.classList.contains('is-sub-item');

                    const node = {
                        id: id,
                        title: title,
                        url: url,
                        icon: icon,
                        badge_text: badgeText,
                        target: target,
                        type: type,
                        sort_order: index + 1,
                        children: []
                    };

                    if (isSub && currentRoot) {
                        currentRoot.children.push(node);
                    } else {
                        currentRoot = node;
                        tree.push(node);
                    }
                });

                btn.disabled = true;
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> সেভ হচ্ছে...';
                if (saveStatus) saveStatus.textContent = 'সংরক্ষণ করা হচ্ছে...';

                try {
                    // Update basic menu info first
                    await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    // Save tree structure
                    @if($selectedMenu)
                    const structureUrl = "{{ route('admin.appearance.menus.structure', $selectedMenu) }}";
                    const res = await fetch(structureUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ items: tree })
                    });
                    const resData = await res.json();
                    if (resData.success) {
                        if (saveStatus) {
                            saveStatus.innerHTML = '<span class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> সফলভাবে সংরক্ষিত!</span>';
                            setTimeout(() => { saveStatus.textContent = ''; }, 3000);
                        }
                        // Reload page to reflect IDs and fresh state
                        window.location.reload();
                    } else {
                        alert(resData.message || 'মেনু সেভ করতে সমস্যা হয়েছে।');
                    }
                    @endif
                } catch (err) {
                    console.error(err);
                    alert('নেটওয়ার্ক সমস্যার কারণে মেনু সংরক্ষণ করা সম্ভব হয়নি।');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            });
        });
    });
</script>
@stop
