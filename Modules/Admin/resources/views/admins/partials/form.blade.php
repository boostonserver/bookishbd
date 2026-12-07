@inject('permService', 'App\Services\PermissionService')

{{-- Admin Credentials Section --}}
<div class="row">
    <div class="col-md-6 form-group mb-3">
        <label for="name" class="font-weight-bold text-dark">
            Full Name (পূর্ণ নাম) <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
            </div>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', optional($admin)->name) }}" required placeholder="অ্যাডমিনের পুরো নাম লিখুন">
        </div>
        @error('name')
            <span class="text-danger small mt-1 d-block">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-md-6 form-group mb-3">
        <label for="email" class="font-weight-bold text-dark">
            Email Address (ইমেইল ঠিকানা) <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
            </div>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', optional($admin)->email) }}" required placeholder="admin@granthobazar.com">
        </div>
        @error('email')
            <span class="text-danger small mt-1 d-block">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-md-6 form-group mb-3">
        <label for="password" class="font-weight-bold text-dark">
            Password (লগইন পাসওয়ার্ড) @if(empty($admin)) <span class="text-danger">*</span> @endif
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white"><i class="fas fa-key text-muted"></i></span>
            </div>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   {{ empty($admin) ? 'required' : '' }} minlength="8" placeholder="কমপক্ষে ৮ অক্ষরের পাসওয়ার্ড">
        </div>
        @if(!empty($admin))
            <small class="form-text text-muted">পাসওয়ার্ড পরিবর্তন না করতে চাইলে ফাঁকা রাখুন।</small>
        @endif
        @error('password')
            <span class="text-danger small mt-1 d-block">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-md-6 form-group mb-3">
        <label for="password_confirmation" class="font-weight-bold text-dark">
            Confirm Password (কনফার্ম পাসওয়ার্ড) @if(empty($admin)) <span class="text-danger">*</span> @endif
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white"><i class="fas fa-check-double text-muted"></i></span>
            </div>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="form-control" {{ empty($admin) ? 'required' : '' }} minlength="8" placeholder="পাসওয়ার্ডটি পুনরায় লিখুন">
        </div>
    </div>
</div>

<hr class="my-4" style="border-top: 2px dashed #cbd5e1;">

{{-- Permissions Matrix Section (Table Matrix Option B) --}}
@if(isset($permissions) && $permissions->count() > 0)
    <div class="permissions-section">
        {{-- Section Header & Global Action Bar --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 p-3 bg-white rounded border shadow-sm" style="border-left: 4px solid #2271b1 !important;">
            <div>
                <h5 class="font-weight-bold text-dark mb-1 d-flex align-items-center">
                    <i class="fas fa-table text-primary mr-2"></i> Access Control & Permissions Matrix (অনুমোদন নির্ধারণ টেবিল)
                </h5>
                <small class="text-muted">
                    নিচের টেবিলে প্রতিটি মডিউলের জন্য প্রয়োজনীয় একশনগুলোতে টিক চিহ্ন দিন। লগইন করার পর অ্যাডমিন কেবল অনুমোদিত অপশনগুলোই দেখতে ও ব্যবহার করতে পারবে।
                </small>
            </div>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0 flex-wrap">
                <span class="badge badge-pill badge-primary px-3 py-2 mr-2" style="font-size: 12.5px; letter-spacing: 0.3px;">
                    <i class="fas fa-check-circle mr-1"></i> <span id="selectedPermCount">0</span> / {{ $permissions->count() }} Selected
                </span>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold mr-1" id="globalSelectAll">
                    <i class="fas fa-check-double mr-1"></i> Select All (সব সিলেক্ট)
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold" id="globalDeselectAll">
                    <i class="fas fa-times mr-1"></i> Deselect All (সব আনচেক)
                </button>
            </div>
        </div>

        {{-- Table Matrix Card --}}
        <div class="card shadow-sm border" style="border-radius: 8px; overflow: hidden; border-color: #cbd5e1 !important;">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-sm mb-0 align-middle perm-matrix-table" style="font-size: 12.5px;">
                    <thead style="background: #1e293b; color: #f8fafc;">
                        <tr>
                            <th style="min-width: 220px; vertical-align: middle; padding: 10px 14px;" class="font-weight-bold">
                                Module / System Feature (মডিউল)
                            </th>
                            <th class="text-center" style="width: 100px; vertical-align: middle;">
                                <span class="badge badge-info px-2 py-1 mb-1 d-block">VIEW</span>
                                <span class="small font-weight-normal text-light" style="font-size: 11px;">(দেখা)</span>
                            </th>
                            <th class="text-center" style="width: 100px; vertical-align: middle;">
                                <span class="badge badge-success px-2 py-1 mb-1 d-block">CREATE</span>
                                <span class="small font-weight-normal text-light" style="font-size: 11px;">(তৈরি)</span>
                            </th>
                            <th class="text-center" style="width: 100px; vertical-align: middle;">
                                <span class="badge badge-warning text-dark px-2 py-1 mb-1 d-block">UPDATE</span>
                                <span class="small font-weight-normal text-light" style="font-size: 11px;">(সম্পাদন)</span>
                            </th>
                            <th class="text-center" style="width: 100px; vertical-align: middle;">
                                <span class="badge badge-danger px-2 py-1 mb-1 d-block">DELETE</span>
                                <span class="small font-weight-normal text-light" style="font-size: 11px;">(মুছে ফেলা)</span>
                            </th>
                            <th class="text-center" style="min-width: 180px; vertical-align: middle;">
                                <span class="badge badge-secondary px-2 py-1 mb-1 d-inline-block">RESTORE / OTHER</span>
                                <span class="small font-weight-normal text-light d-block" style="font-size: 11px;">(পুনরুদ্ধার ও বিশেষ অনুমতি)</span>
                            </th>
                            <th class="text-center" style="width: 90px; vertical-align: middle;">
                                <span class="small font-weight-bold text-light">TOGGLE</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $grouped = $permissions->groupBy(function ($perm) use ($permService) {
                                return $permService->getModule($perm->name);
                            });
                        @endphp

                        @foreach ($grouped as $moduleKey => $modulePermissions)
                            @php
                                $permsByName = $modulePermissions->keyBy(function($p) {
                                    $parts = explode('.', $p->name);
                                    return $parts[count($parts) - 1];
                                });

                                // Specific lookup helpers
                                $viewPerm = $permsByName->get('view');
                                $createPerm = $permsByName->get('create');
                                $updatePerm = $permsByName->get('update');
                                $deletePerm = $permsByName->get('delete');
                                
                                // Remaining / special permissions for this module
                                $otherPerms = $modulePermissions->reject(function($p) {
                                    $parts = explode('.', $p->name);
                                    $last = $parts[count($parts) - 1];
                                    return in_array($last, ['view', 'create', 'update', 'delete'], true);
                                });
                            @endphp
                            <tr class="module-perm-row">
                                {{-- Module Title Column --}}
                                <td style="padding: 10px 14px; background: #f8fafc;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <strong class="text-dark" style="font-size: 13px;">
                                            {{ $permService->getModuleTitle($moduleKey) }}
                                        </strong>
                                        <span class="badge badge-light border text-muted row-counter" style="font-size: 10.5px;">
                                            0/{{ $modulePermissions->count() }}
                                        </span>
                                    </div>
                                </td>

                                {{-- VIEW Column --}}
                                <td class="text-center" style="vertical-align: middle;">
                                    @if($viewPerm)
                                        @php $checked = in_array($viewPerm->name, $adminPermissions ?? [], true); @endphp
                                        <label class="matrix-check-label mb-0" for="perm_{{ $viewPerm->id }}" title="{{ $viewPerm->name }}">
                                            <input type="checkbox"
                                                   class="perm-checkbox"
                                                   id="perm_{{ $viewPerm->id }}"
                                                   name="permissions[]"
                                                   value="{{ $viewPerm->name }}"
                                                   style="width: 17px; height: 17px; cursor: pointer; accent-color: #2271b1;"
                                                   {{ $checked ? 'checked' : '' }}>
                                        </label>
                                    @else
                                        <span class="text-muted" style="opacity: 0.4;">—</span>
                                    @endif
                                </td>

                                {{-- CREATE Column --}}
                                <td class="text-center" style="vertical-align: middle;">
                                    @if($createPerm)
                                        @php $checked = in_array($createPerm->name, $adminPermissions ?? [], true); @endphp
                                        <label class="matrix-check-label mb-0" for="perm_{{ $createPerm->id }}" title="{{ $createPerm->name }}">
                                            <input type="checkbox"
                                                   class="perm-checkbox"
                                                   id="perm_{{ $createPerm->id }}"
                                                   name="permissions[]"
                                                   value="{{ $createPerm->name }}"
                                                   style="width: 17px; height: 17px; cursor: pointer; accent-color: #10b981;"
                                                   {{ $checked ? 'checked' : '' }}>
                                        </label>
                                    @else
                                        <span class="text-muted" style="opacity: 0.4;">—</span>
                                    @endif
                                </td>

                                {{-- UPDATE Column --}}
                                <td class="text-center" style="vertical-align: middle;">
                                    @if($updatePerm)
                                        @php $checked = in_array($updatePerm->name, $adminPermissions ?? [], true); @endphp
                                        <label class="matrix-check-label mb-0" for="perm_{{ $updatePerm->id }}" title="{{ $updatePerm->name }}">
                                            <input type="checkbox"
                                                   class="perm-checkbox"
                                                   id="perm_{{ $updatePerm->id }}"
                                                   name="permissions[]"
                                                   value="{{ $updatePerm->name }}"
                                                   style="width: 17px; height: 17px; cursor: pointer; accent-color: #f59e0b;"
                                                   {{ $checked ? 'checked' : '' }}>
                                        </label>
                                    @else
                                        <span class="text-muted" style="opacity: 0.4;">—</span>
                                    @endif
                                </td>

                                {{-- DELETE Column --}}
                                <td class="text-center" style="vertical-align: middle;">
                                    @if($deletePerm)
                                        @php $checked = in_array($deletePerm->name, $adminPermissions ?? [], true); @endphp
                                        <label class="matrix-check-label mb-0" for="perm_{{ $deletePerm->id }}" title="{{ $deletePerm->name }}">
                                            <input type="checkbox"
                                                   class="perm-checkbox"
                                                   id="perm_{{ $deletePerm->id }}"
                                                   name="permissions[]"
                                                   value="{{ $deletePerm->name }}"
                                                   style="width: 17px; height: 17px; cursor: pointer; accent-color: #ef4444;"
                                                   {{ $checked ? 'checked' : '' }}>
                                        </label>
                                    @else
                                        <span class="text-muted" style="opacity: 0.4;">—</span>
                                    @endif
                                </td>

                                {{-- RESTORE / OTHER Column --}}
                                <td style="vertical-align: middle; padding: 6px 10px;">
                                    @if($otherPerms->count() > 0)
                                        <div class="d-flex flex-wrap align-items-center gap-1" style="gap: 6px;">
                                            @foreach($otherPerms as $op)
                                                @php
                                                    $checked = in_array($op->name, $adminPermissions ?? [], true);
                                                    $label = $permService->permissionLabel($op->name);
                                                    $isRestore = str_contains(strtolower($label), 'restore');
                                                    $isForce = str_contains(strtolower($label), 'force');
                                                    $badgeStyle = $isRestore ? 'badge-success' : ($isForce ? 'badge-danger' : 'badge-secondary');
                                                @endphp
                                                <label class="perm-pill-item d-inline-flex align-items-center mb-0 px-2 py-1 rounded {{ $checked ? 'pill-active' : '' }}"
                                                       for="perm_{{ $op->id }}"
                                                       style="cursor: pointer; border: 1px solid {{ $checked ? '#93c5fd' : '#e2e8f0' }}; background: {{ $checked ? '#eff6ff' : '#f8fafc' }}; font-size: 11.5px;">
                                                    <input type="checkbox"
                                                           class="perm-checkbox mr-1"
                                                           id="perm_{{ $op->id }}"
                                                           name="permissions[]"
                                                           value="{{ $op->name }}"
                                                           style="cursor: pointer; accent-color: #2271b1;"
                                                           {{ $checked ? 'checked' : '' }}>
                                                    <span class="font-weight-normal text-dark">{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center text-muted" style="opacity: 0.4;">—</div>
                                    @endif
                                </td>

                                {{-- Row Toggle Column --}}
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-xs btn-outline-secondary row-toggle-btn px-2 py-1 font-weight-bold"
                                            style="border-radius: 4px; font-size: 11px;" title="এই সারির সবগুলো টগল করুন">
                                        Toggle
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

@section('css')
    @parent
    <style>
        .perm-matrix-table tbody tr:hover {
            background-color: #f1f5f9 !important;
        }
        .matrix-check-label {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border-radius: 4px;
            transition: transform 0.1s ease;
        }
        .matrix-check-label:hover {
            transform: scale(1.15);
        }
        .perm-pill-item {
            transition: all 0.15s ease;
            user-select: none;
        }
        .perm-pill-item.pill-active {
            background-color: #dbeafe !important;
            border-color: #60a5fa !important;
        }
        .perm-pill-item:hover {
            border-color: #3b82f6 !important;
        }
    </style>
@stop

@section('js')
    @parent
    <script>
        function updateMatrixCounter() {
            var totalChecked = $('.perm-checkbox:checked').length;
            $('#selectedPermCount').text(totalChecked);

            // Update each row's counter badge
            $('.module-perm-row').each(function () {
                var total = $(this).find('.perm-checkbox').length;
                var checked = $(this).find('.perm-checkbox:checked').length;
                var badge = $(this).find('.row-counter');
                badge.text(checked + '/' + total);

                if (checked === total && total > 0) {
                    badge.removeClass('badge-light text-muted badge-info').addClass('badge-success text-white');
                } else if (checked > 0) {
                    badge.removeClass('badge-light text-muted badge-success').addClass('badge-info text-white');
                } else {
                    badge.removeClass('badge-success badge-info text-white').addClass('badge-light text-muted');
                }
            });
        }

        $(function () {
            updateMatrixCounter();

            // Single checkbox change
            $(document).on('change', '.perm-checkbox', function () {
                var pill = $(this).closest('.perm-pill-item');
                if (pill.length) {
                    if ($(this).is(':checked')) {
                        pill.addClass('pill-active').css('border-color', '#60a5fa');
                    } else {
                        pill.removeClass('pill-active').css('border-color', '#e2e8f0');
                    }
                }
                updateMatrixCounter();
            });

            // Global Select All
            $('#globalSelectAll').on('click', function () {
                $('.perm-checkbox').prop('checked', true);
                $('.perm-pill-item').addClass('pill-active').css('border-color', '#60a5fa');
                updateMatrixCounter();
            });

            // Global Deselect All
            $('#globalDeselectAll').on('click', function () {
                $('.perm-checkbox').prop('checked', false);
                $('.perm-pill-item').removeClass('pill-active').css('border-color', '#e2e8f0');
                updateMatrixCounter();
            });

            // Row-level Toggle
            $('.row-toggle-btn').on('click', function () {
                var row = $(this).closest('.module-perm-row');
                var checkboxes = row.find('.perm-checkbox');
                var allChecked = checkboxes.length === checkboxes.filter(':checked').length;
                checkboxes.prop('checked', !allChecked);

                row.find('.perm-pill-item').each(function () {
                    var chk = $(this).find('.perm-checkbox');
                    if (chk.is(':checked')) {
                        $(this).addClass('pill-active').css('border-color', '#60a5fa');
                    } else {
                        $(this).removeClass('pill-active').css('border-color', '#e2e8f0');
                    }
                });

                updateMatrixCounter();
            });
        });
    </script>
@stop
