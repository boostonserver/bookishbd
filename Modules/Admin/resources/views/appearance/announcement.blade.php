@extends('adminlte::page')

@section('title', 'Announcement Bar (টপ নোটিশ বার)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-bullhorn mr-2 text-warning"></i>Announcement Bar (টপ নোটিশ বার)
            </h1>
            <small class="text-muted">
                ওয়েবসাইটের শীর্ষে চলমান প্রমোশনাল অফার, ফ্রি ডেলিভারি নোটিশ ও হটলাইন বার্তা প্রদর্শন করুন।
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

    <form action="{{ route('admin.appearance.announcement.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border mb-4" style="border-radius: 8px;">
                    <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-toggle-on mr-2 text-success"></i>Announcement Status & Content
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $isEnabled = data_get($settings, 'announcement_bar_enabled.value') === '1' || data_get($settings, 'announcement_bar_enabled.value') === true || data_get($settings, 'announcement_bar_enabled.value') === 'true';
                        @endphp
                        <div class="custom-control custom-switch mb-4 p-2 bg-light rounded border">
                            <input type="checkbox" class="custom-control-input" id="announcement_bar_enabled"
                                   name="settings[announcement_bar_enabled]" value="1"
                                   {{ $isEnabled ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark ml-2" for="announcement_bar_enabled" style="font-size: 15px; cursor: pointer;">
                                Enable Announcement Bar (টপ নোটিশ বার সক্রিয় রাখুন)
                            </label>
                            <small class="d-block text-muted ml-4">অন থাকলে ওয়েবসাইটের একদম উপরে সরু নোটিশ বারটি দৃশ্যমান থাকবে।</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="announcement_left_text" class="font-weight-bold text-dark">
                                Left Text (বাম পাশের টেক্সট / স্লোগান)
                            </label>
                            <input type="text" name="settings[announcement_left_text]" id="announcement_left_text"
                                   class="form-control"
                                   value="{{ old('settings.announcement_left_text', data_get($settings, 'announcement_left_text.value', 'গ্রন্থবাজার প্রিমিয়াম শপ')) }}"
                                   placeholder="গ্রন্থবাজার প্রিমিয়াম শপ">
                        </div>

                        <div class="form-group mb-3">
                            <label for="announcement_center_text" class="font-weight-bold text-dark">
                                Center Text (মাঝের মূল প্রমোশনাল অফার বার্তা)
                            </label>
                            <input type="text" name="settings[announcement_center_text]" id="announcement_center_text"
                                   class="form-control"
                                   value="{{ old('settings.announcement_center_text', data_get($settings, 'announcement_center_text.value', '৫০০০ টাকার অর্ডারে ফ্রি হোম ডেলিভারি!')) }}"
                                   placeholder="৫০০০ টাকার অর্ডারে ফ্রি হোম ডেলিভারি!">
                        </div>

                        <div class="form-group mb-0">
                            <label for="announcement_right_text" class="font-weight-bold text-dark">
                                Right Text (ডান পাশের হটলাইন / হেল্পলাইন)
                            </label>
                            <input type="text" name="settings[announcement_right_text]" id="announcement_right_text"
                                   class="form-control"
                                   value="{{ old('settings.announcement_right_text', data_get($settings, 'announcement_right_text.value', 'হটলাইন: ০১৭১২-৩৪৫৬৭৮')) }}"
                                   placeholder="হটলাইন: ০১৭১২-৩৪৫৬৭৮">
                        </div>
                    </div>
                    <div class="card-footer bg-light text-right p-3">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Save Announcement Bar (সংরক্ষণ করুন)
                        </button>
                    </div>
                </div>
            </div>

            {{-- Preview Box --}}
            <div class="col-lg-4">
                <div class="card bg-light border shadow-sm" style="border-radius: 8px;">
                    <div class="card-header bg-white py-2 px-3">
                        <strong class="text-dark small font-weight-bold">
                            <i class="fas fa-eye text-primary mr-1"></i> Live Bar Mockup
                        </strong>
                    </div>
                    <div class="card-body p-3">
                        <div class="bg-dark text-white p-2 rounded small text-center d-flex justify-content-between align-items-center" style="font-size: 11px;">
                            <span id="prevLeft" class="text-truncate mr-1">{{ data_get($settings, 'announcement_left_text.value', 'গ্রন্থবাজার') }}</span>
                            <span id="prevCenter" class="badge badge-warning text-dark text-truncate mx-1">{{ data_get($settings, 'announcement_center_text.value', 'ফ্রি ডেলিভারি অফার') }}</span>
                            <span id="prevRight" class="text-truncate ml-1">{{ data_get($settings, 'announcement_right_text.value', 'হটলাইন') }}</span>
                        </div>
                        <small class="text-muted d-block text-center mt-2">ফ্রন্টএন্ড হেডারের শীর্ষে এটি প্রদর্শিত হবে।</small>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
    <script>
        $(function () {
            $('#announcement_left_text').on('input', function() { $('#prevLeft').text($(this).val() || 'গ্রন্থবাজার'); });
            $('#announcement_center_text').on('input', function() { $('#prevCenter').text($(this).val() || 'অফার বার্তা'); });
            $('#announcement_right_text').on('input', function() { $('#prevRight').text($(this).val() || 'হটলাইন'); });
        });
    </script>
@stop
