@extends('adminlte::page')

@section('title', 'Contact Info & Business Address (যোগাযোগ ও ঠিকানা)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-address-book mr-2 text-primary"></i>Contact Info & Address (যোগাযোগ ও ঠিকানা)
            </h1>
            <small class="text-muted">
                হেল্পলাইন ফোন নম্বর, সাপোর্ট ইমেইল ও শোরুম/অফিসের ঠিকানা পরিচালনা করুন।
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

    <form action="{{ route('admin.appearance.contact.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-headset mr-2 text-info"></i>Support & Contact Details (যোগাযোগের মাধ্যম)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label for="support_phone" class="font-weight-bold text-dark">
                                Support Phone / Helpline (হেল্পলাইন ফোন নম্বর) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-phone-alt text-success"></i></span>
                                </div>
                                <input type="text" name="settings[support_phone]" id="support_phone"
                                       class="form-control"
                                       value="{{ old('settings.support_phone', data_get($settings, 'support_phone.value', '+880 1700-000000')) }}"
                                       placeholder="+880 1700-000000" required>
                            </div>
                            <small class="form-text text-muted">হেডার হটলাইন ও ফুটার কন্টাক্টে প্রদর্শিত হবে।</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="support_email" class="font-weight-bold text-dark">
                                Support Email (সাপোর্ট ইমেইল ঠিকানা) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fas fa-envelope text-primary"></i></span>
                                </div>
                                <input type="email" name="settings[support_email]" id="support_email"
                                       class="form-control"
                                       value="{{ old('settings.support_email', data_get($settings, 'support_email.value', 'support@example.com')) }}"
                                       placeholder="support@granthobazar.com" required>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label for="business_address" class="font-weight-bold text-dark">
                                Business Address (অফিস / শপ ঠিকানা)
                            </label>
                            <textarea name="settings[business_address]" id="business_address"
                                      class="form-control" rows="3"
                                      placeholder="Dhaka, Bangladesh">{{ old('settings.business_address', data_get($settings, 'business_address.value', 'Dhaka, Bangladesh')) }}</textarea>
                            <small class="form-text text-muted">সাইটের ফুটারে এই ঠিকানাটি প্রদর্শিত হবে।</small>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-right p-3">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Save Contact Info (সংরক্ষণ করুন)
                        </button>
                    </div>
                </div>
            </div>

            {{-- Right Info Box --}}
            <div class="col-lg-4">
                <div class="card bg-light border shadow-sm" style="border-radius: 8px;">
                    <div class="card-header bg-white py-2 px-3">
                        <strong class="text-dark small font-weight-bold">
                            <i class="fas fa-info-circle text-primary mr-1"></i> Live Display Location
                        </strong>
                    </div>
                    <div class="card-body p-3 small text-muted">
                        <p class="mb-2">📞 <strong>টপ বার / হেডার</strong>: হেল্পলাইন ফোন নম্বর কাস্টমারদের দ্রুত অর্ডারের সহায়তায় সরাসরি দেখা যায়।</p>
                        <p class="mb-2">✉️ <strong>কাস্টমার ইনভয়েস</strong>: অর্ডারের ইনভয়েস ও মেমোতে আপনার সাপোর্ট ইমেইল ও ফোন প্রিন্ট হয়।</p>
                        <p class="mb-0">🏢 <strong>ফুটার</strong>: ফ্রন্টএন্ড ওয়েবসাইটের নিচের অংশে আপনার ঠিকানা ও যোগাযোগ তথ্য প্রদর্শিত হবে।</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop
