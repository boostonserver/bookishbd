@extends('adminlte::page')

@section('title', 'Edit Hero Slider (স্লাইডার সম্পাদনা করুন)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-edit mr-2 text-primary"></i>Edit Hero Slider (স্লাইডার সম্পাদনা করুন)
            </h1>
            <small class="text-muted">
                বিদ্যমান স্লাইডার ব্যানার, টাইটেল, লিংক বা শিডিউল পরিবর্তন করুন।
            </small>
        </div>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-default font-weight-bold shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Sliders
        </a>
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

    <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin::sliders._form')
    </form>
@stop

@section('js')
    <script>
        function previewSliderDirectFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#sliderPlaceholder').addClass('d-none');
                    $('#sliderImagePreview').removeClass('d-none').attr('src', e.target.result);
                    $('#slider_image_path').val(''); // Reset media library path when direct file chosen
                };
                reader.readAsDataURL(input.files[0]);
                $(input).next('.custom-file-label').text(input.files[0].name);
            }
        }

        // Slider Media Library Picker
        document.getElementById('btn-open-slider-media-picker')?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'single',
                    title: 'Select Hero Slider Banner from Media Library',
                    buttonText: 'Use as Slider Banner',
                    onSelect: function (selectedItem) {
                        if (selectedItem) {
                            var path = selectedItem.path || selectedItem.relative_path || selectedItem.url;
                            $('#slider_image_path').val(path);
                            $('#sliderPlaceholder').addClass('d-none');
                            $('#sliderImagePreview').removeClass('d-none').attr('src', selectedItem.url);
                            $('#slider_image').val('');
                            $('#slider_image').next('.custom-file-label').text('Selected: ' + (selectedItem.file_name || 'Media Banner'));
                        }
                    }
                });
            }
        });
    </script>
@stop
