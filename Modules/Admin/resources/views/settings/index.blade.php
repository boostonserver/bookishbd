@extends('adminlte::page')

@section('title', 'Application Settings')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Application Settings</h1>
            <small class="text-muted">
                Manage website and ecommerce configuration.
            </small>
        </div>
        @can('delivery-charge.view')
            <a href="{{ route('admin.delivery-rates.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-truck mr-1"></i> Delivery Charges
            </a>
        @endcan
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                &times;
            </button>

            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Please correct the following errors:
            </h5>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-3">
                <div class="card card-outline card-primary sticky-top">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list mr-1"></i>
                            Setting Groups
                        </h3>
                    </div>

                    <div class="card-body p-0">
                        <div class="nav flex-column nav-pills" id="settings-tabs" role="tablist">
                            @foreach ($groups as $group => $settings)
                                <a class="nav-link rounded-0
                                        {{ $loop->first ? 'active' : '' }}"
                                    id="{{ $group }}-tab" data-toggle="pill" href="#{{ $group }}-settings"
                                    role="tab">
                                    <i class="{{ setting_group_icon($group) }} mr-2"></i>

                                    {{ str($group)->replace('_', ' ')->title() }}

                                    <span class="badge badge-light float-right">
                                        {{ count($settings) }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="tab-content">
                    @foreach ($groups as $group => $settings)
                        <div class="tab-pane fade
                                {{ $loop->first ? 'show active' : '' }}"
                            id="{{ $group }}-settings" role="tabpanel">
                            <div class="card card-outline card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="{{ setting_group_icon($group) }} mr-1"></i>
                                        {{ str($group)->replace('_', ' ')->title() }}
                                    </h3>
                                </div>

                                <div class="card-body">
                                    @php
                                        $displaySettings = $settings;
                                        if ($group === 'mail') {
                                            $displaySettings = collect($settings)->sortBy(function ($item) {
                                                return $item['key'] === 'customer_email_verification' ? 0 : 1;
                                            })->values()->all();
                                        }
                                    @endphp
                                    @foreach ($displaySettings as $setting)
                                        @php
                                            $key = $setting['key'];
                                            $type = $setting['type'];
                                            $properties = $setting['properties'];
                                            $input = $properties['input'] ?? 'text';
                                            $label = $properties['label'] ?? str($key)->replace('_', ' ')->title();
                                            $rawValue = old("settings.{$key}", $setting['raw_value']);
                                            $description = $properties['description'] ?? null;
                                        @endphp

                                        <div class="form-group row border-bottom pb-3 mb-3">
                                            <label for="setting-{{ $key }}" class="col-md-4 col-form-label">
                                                {{ $label }}

                                                @if ($setting['is_public'])
                                                    <span class="badge badge-info ml-1"
                                                        title="May be exposed through the public API">
                                                        Public
                                                    </span>
                                                @endif
                                            </label>

                                            <div class="col-md-8">
                                                @switch($input)
                                                    @case('switch')
                                                        <input type="hidden" name="settings[{{ $key }}]" value="0">

                                                        <div class="custom-control custom-switch mt-2">
                                                            <input type="checkbox"
                                                                class="custom-control-input
                                                                    @error("settings.{$key}") is-invalid @enderror"
                                                                id="setting-{{ $key }}"
                                                                name="settings[{{ $key }}]" value="1"
                                                                @checked(filter_var($rawValue, FILTER_VALIDATE_BOOLEAN))>

                                                            <label class="custom-control-label" for="setting-{{ $key }}">
                                                                Enabled
                                                            </label>
                                                        </div>
                                                    @break

                                                    @case('textarea')
                                                        <textarea id="setting-{{ $key }}" name="settings[{{ $key }}]" rows="4"
                                                            class="form-control
                                                                @error("settings.{$key}") is-invalid @enderror">{{ $rawValue }}</textarea>
                                                    @break

                                                    @case('select')
                                                        <select id="setting-{{ $key }}"
                                                            name="settings[{{ $key }}]"
                                                            class="form-control @error("settings.{$key}") is-invalid @enderror">
                                                            @if ($key === 'timezone')
                                                                @foreach (timezone_identifiers_list() as $timezone)
                                                                    <option value="{{ $timezone }}"
                                                                        @selected((string) $rawValue === $timezone)>
                                                                        {{ $timezone }}
                                                                    </option>
                                                                @endforeach
                                                            @else
                                                                @foreach ($properties['options'] ?? [] as $optionValue => $optionLabel)
                                                                    <option value="{{ $optionValue }}"
                                                                        @selected((string) $rawValue === (string) $optionValue)>
                                                                        {{ $optionLabel }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    @break

                                                    @case('file')
                                                        @php
                                                            $previewUrl = null;
                                                            $storedPath = $setting['raw_value'];

                                                            if (filled($storedPath)) {
                                                                if (
                                                                    \Illuminate\Support\Str::startsWith($storedPath, [
                                                                        'http://',
                                                                        'https://',
                                                                    ])
                                                                ) {
                                                                    $previewUrl = $storedPath;
                                                                } elseif (
                                                                    \Illuminate\Support\Facades\Storage::disk(
                                                                        'public',
                                                                    )->exists($storedPath)
                                                                ) {
                                                                    $previewUrl = asset('storage/' . ltrim($storedPath, '/'));
                                                                } else {
                                                                    $previewUrl = asset($storedPath);
                                                                }
                                                            }
                                                        @endphp

                                                        @if ($previewUrl)
                                                            <div class="mb-3">
                                                                <img src="{{ $previewUrl }}" alt="{{ $label }}"
                                                                    class="img-thumbnail setting-image-preview">
                                                            </div>
                                                        @endif

                                                        <div class="custom-file">
                                                            <input type="file" id="setting-{{ $key }}"
                                                                name="files[{{ $key }}]"
                                                                class="custom-file-input
                                                                    @error("files.{$key}") is-invalid @enderror"
                                                                accept="{{ $properties['accept'] ?? '' }}">

                                                            <label class="custom-file-label" for="setting-{{ $key }}">
                                                                Choose a new file
                                                            </label>
                                                        </div>

                                                        <small class="form-text text-muted">
                                                            Leave empty to retain the existing file.
                                                        </small>
                                                    @break

                                                    @default
                                                        <div class="input-group">
                                                            <input type="{{ setting_input_type($input, $type) }}"
                                                                id="setting-{{ $key }}"
                                                                name="settings[{{ $key }}]" value="{{ $rawValue }}"
                                                                class="form-control
                                                                    @error("settings.{$key}") is-invalid @enderror"
                                                                @if (isset($properties['min'])) min="{{ $properties['min'] }}" @endif
                                                                @if (isset($properties['max'])) max="{{ $properties['max'] }}" @endif
                                                                @if (isset($properties['step'])) step="{{ $properties['step'] }}" @endif>

                                                            @if (isset($properties['suffix']))
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">
                                                                        {{ $properties['suffix'] }}
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                @endswitch

                                                @error("settings.{$key}")
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                @error("files.{$key}")
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                @if ($description)
                                                    <small class="form-text text-muted">
                                                        {{ $description }}
                                                    </small>
                                                @endif

                                                @if ($key === 'customer_email_verification')
                                                    <div id="smtp-mandatory-warning" class="alert alert-warning mt-2 mb-0 py-2 px-3 text-sm" style="display: none;">
                                                        <i class="fas fa-exclamation-triangle mr-1 text-warning"></i>
                                                        <strong>সতর্কতা:</strong> ইমেইল ভেরিফিকেশন বাধ্যতামূলক করতে হলে নিচে সঠিক SMTP Host, Port, Username, Password এবং Sender Email পূরণ করে সেভ করতে হবে। অন্যথায় এই অপশনটি সেভ হবে না।
                                                    </div>
                                                @endif

                                                <small class="form-text text-muted">
                                                    Key:
                                                    <code>{{ $key }}</code>
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach

                                    @if ($group === 'mail')
                                        <div class="card card-outline card-info mt-4 mb-0">
                                            <div class="card-header">
                                                <h4 class="card-title text-sm font-weight-bold">
                                                    <i class="fas fa-paper-plane mr-1 text-info"></i>
                                                    Test SMTP Email Delivery
                                                </h4>
                                            </div>
                                            <div class="card-body bg-light">
                                                <p class="text-muted text-sm mb-3">
                                                    Send a test email to verify that your configured SMTP credentials and host can successfully deliver messages to real inboxes.
                                                </p>
                                                <div class="form-group row mb-0">
                                                    <label for="test_email" class="col-md-4 col-form-label font-weight-normal">Recipient Email</label>
                                                    <div class="col-md-8">
                                                        <div class="input-group">
                                                            <input type="email" id="test_email" name="test_email" class="form-control" placeholder="your-email@gmail.com" value="{{ auth('admin')->user()?->email }}">
                                                            <div class="input-group-append">
                                                                <button type="button" id="btn-send-test-mail" class="btn btn-info" data-url="{{ route('admin.settings.test-mail') }}">
                                                                    <i class="fas fa-paper-plane mr-1"></i> Send Test Email
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div id="test-mail-result" class="mt-2" style="display: none;"></div>
                                                        <small class="form-text text-muted">You can test newly entered SMTP fields directly or save them first.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card">
                    <div class="card-body text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('css')
    <style>
        .setting-image-preview {
            max-width: 220px;
            max-height: 100px;
            object-fit: contain;
        }

        .sticky-top {
            top: 70px;
            z-index: 100;
        }

        .nav-pills .nav-link {
            border-bottom: 1px solid rgba(0, 0, 0, .05);
        }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.custom-file-input')
                .forEach(function(input) {
                    input.addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        const label = event.target.nextElementSibling;

                        if (file && label) {
                            label.textContent = file.name;
                        }
                    });
                });

            // Customer Email Verification & SMTP Guard
            const verificationSelect = document.getElementById('setting-customer_email_verification');
            const warningAlert = document.getElementById('smtp-mandatory-warning');

            function getSmtpMissingFields() {
                const host = (document.getElementById('setting-mail_host')?.value || '').trim();
                const port = (document.getElementById('setting-mail_port')?.value || '').trim();
                const user = (document.getElementById('setting-mail_username')?.value || '').trim();
                const pass = (document.getElementById('setting-mail_password')?.value || '').trim();
                const from = (document.getElementById('setting-mail_from_address')?.value || '').trim();

                const missing = [];
                if (!host) missing.push('SMTP Host');
                if (!port) missing.push('SMTP Port');
                if (!user) missing.push('SMTP Username');
                if (!pass) missing.push('SMTP Password');
                if (!from) missing.push('Sender Email');
                return missing;
            }

            function checkSmtpRequirements() {
                if (!verificationSelect || !warningAlert) return;
                const isMandatory = verificationSelect.value === 'mandatory';
                const missing = getSmtpMissingFields();

                if (isMandatory && missing.length > 0) {
                    warningAlert.style.display = 'block';
                } else {
                    warningAlert.style.display = 'none';
                }
            }

            if (verificationSelect) {
                verificationSelect.addEventListener('change', checkSmtpRequirements);
                ['setting-mail_host', 'setting-mail_port', 'setting-mail_username', 'setting-mail_password', 'setting-mail_from_address'].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (el) {
                        el.addEventListener('input', checkSmtpRequirements);
                    }
                });
                checkSmtpRequirements();
            }

            const settingsForm = verificationSelect ? verificationSelect.closest('form') : null;
            if (settingsForm) {
                settingsForm.addEventListener('submit', function(e) {
                    if (verificationSelect && verificationSelect.value === 'mandatory') {
                        const missing = getSmtpMissingFields();
                        if (missing.length > 0) {
                            e.preventDefault();
                            const mailTab = document.getElementById('mail-tab');
                            if (mailTab && window.jQuery) {
                                $(mailTab).tab('show');
                            }
                            if (warningAlert) {
                                warningAlert.style.display = 'block';
                                warningAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                            alert('ইমেইল ভেরিফিকেশন বাধ্যতামূলক করতে হলে অবশ্যই SMTP কনফিগারেশন সেটআপ করতে হবে।\n\nঅনুপস্থিত ফিল্ড: ' + missing.join(', '));
                        }
                    }
                });
            }

            // AJAX Test SMTP Email Delivery
            const btnSendTest = document.getElementById('btn-send-test-mail');
            const testResult = document.getElementById('test-mail-result');

            if (btnSendTest) {
                btnSendTest.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const testEmailInput = document.getElementById('test_email');
                    const testEmail = (testEmailInput?.value || '').trim();
                    const url = btnSendTest.getAttribute('data-url');
                    const csrfToken = document.querySelector('input[name="_token"]')?.value || '';

                    if (!testEmail) {
                        if (testResult) {
                            testResult.style.display = 'block';
                            testResult.innerHTML = '<div class="alert alert-warning py-2 px-3 mb-0 text-xs font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i> Please enter a recipient email address.</div>';
                        }
                        testEmailInput?.focus();
                        return;
                    }

                    const originalHtml = btnSendTest.innerHTML;
                    btnSendTest.disabled = true;
                    btnSendTest.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Sending...';

                    if (testResult) {
                        testResult.style.display = 'block';
                        testResult.innerHTML = '<div class="alert alert-info py-2 px-3 mb-0 text-xs"><i class="fas fa-clock mr-1"></i> Connecting to SMTP server and transmitting test email...</div>';
                    }

                    const payload = {
                        test_email: testEmail,
                        mail_host: document.getElementById('setting-mail_host')?.value || '',
                        mail_port: document.getElementById('setting-mail_port')?.value || '',
                        mail_username: document.getElementById('setting-mail_username')?.value || '',
                        mail_password: document.getElementById('setting-mail_password')?.value || '',
                        mail_encryption: document.getElementById('setting-mail_encryption')?.value || '',
                        mail_from_address: document.getElementById('setting-mail_from_address')?.value || '',
                        mail_from_name: document.getElementById('setting-mail_from_name')?.value || '',
                    };

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(async function(res) {
                        const data = await res.json().catch(() => ({}));
                        if (res.ok && data.success) {
                            if (testResult) {
                                testResult.innerHTML = '<div class="alert alert-success py-2 px-3 mb-0 text-xs font-weight-bold"><i class="fas fa-check-circle mr-1"></i> ' + (data.message || 'Test email sent successfully! Please check your inbox.') + '</div>';
                            }
                        } else {
                            const err = data.message || (data.errors ? Object.values(data.errors).flat().join('<br>') : 'SMTP connection failed. Please verify credentials.');
                            if (testResult) {
                                testResult.innerHTML = '<div class="alert alert-danger py-2 px-3 mb-0 text-xs font-weight-bold"><i class="fas fa-times-circle mr-1"></i> ' + err + '</div>';
                            }
                        }
                    })
                    .catch(function(err) {
                        if (testResult) {
                            testResult.innerHTML = '<div class="alert alert-danger py-2 px-3 mb-0 text-xs font-weight-bold"><i class="fas fa-times-circle mr-1"></i> Network error: ' + err.message + '</div>';
                        }
                    })
                    .finally(function() {
                        btnSendTest.disabled = false;
                        btnSendTest.innerHTML = originalHtml;
                    });
                });
            }
        });
    </script>
@stop
