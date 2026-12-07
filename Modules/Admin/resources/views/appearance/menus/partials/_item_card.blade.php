<div class="menu-item-card border shadow-xs {{ $isChild ? 'is-sub-item' : '' }}"
     data-id="{{ $item->id }}"
     data-type="{{ $item->type }}">
    <div class="menu-item-header">
        <div class="d-flex align-items-center gap-2 menu-item-title-wrap">
            <i class="fas fa-grip-vertical mr-2 text-muted drag-handle"></i>
            <strong class="text-dark js-card-title-text" style="font-size: 13.5px;">{{ $item->title }}</strong>
            <span class="badge badge-light border text-muted ml-2" style="font-size: 11px;">{{ ucfirst($item->type ?: 'custom') }}</span>
            @if($isChild)
                <span class="badge-subitem">↳ সাব-মেনু (Dropdown)</span>
            @endif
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
                <input type="text" class="form-control form-control-sm js-input-title" value="{{ $item->title }}">
            </div>
            <div class="col-md-6 mb-2">
                <label class="text-xs font-weight-bold mb-1">লিংক (URL):</label>
                <input type="text" class="form-control form-control-sm js-input-url" value="{{ $item->url }}">
            </div>
            <div class="col-md-4 mb-2">
                <label class="text-xs font-weight-bold mb-1">আইকন / ইমোজি:</label>
                <input type="text" class="form-control form-control-sm js-input-icon" value="{{ $item->icon }}" placeholder="যেমন: 🔥">
            </div>
            <div class="col-md-4 mb-2">
                <label class="text-xs font-weight-bold mb-1">ব্যাজ টেক্সট:</label>
                <input type="text" class="form-control form-control-sm js-input-badge" value="{{ $item->badge_text }}" placeholder="যেমন: অফার">
            </div>
            <div class="col-md-4 mb-2">
                <label class="text-xs font-weight-bold mb-1">টার্গেট:</label>
                <select class="form-control form-control-sm js-input-target">
                    <option value="_self" @selected($item->target !== '_blank')>একই পেজে খুলবে (_self)</option>
                    <option value="_blank" @selected($item->target === '_blank')>নতুন ট্যাবে খুলবে (_blank)</option>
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
