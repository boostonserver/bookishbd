@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('meta_tags')
    @php
        $adminFavicon = setting('favicon');
        $adminFaviconUrl = null;
        if ($adminFavicon) {
            if (\Illuminate\Support\Str::startsWith($adminFavicon, ['http://', 'https://'])) {
                $adminFaviconUrl = $adminFavicon;
            } elseif (\Illuminate\Support\Str::startsWith($adminFavicon, '/')) {
                $adminFaviconUrl = asset(ltrim($adminFavicon, '/'));
            } else {
                $adminFaviconClean = ltrim($adminFavicon, '/');
                $adminFaviconUrl = \Illuminate\Support\Str::startsWith($adminFaviconClean, 'storage/') 
                    ? url($adminFaviconClean) 
                    : url('storage/' . $adminFaviconClean);
            }
        }
        if (!$adminFaviconUrl && file_exists(public_path('favicon.ico'))) {
            $adminFaviconUrl = asset('favicon.ico');
        }
    @endphp
    @if($adminFaviconUrl)
        <link rel="icon" href="{{ $adminFaviconUrl }}">
        <link rel="shortcut icon" href="{{ $adminFaviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $adminFaviconUrl }}">
    @endif
    @yield('custom_meta_tags')
@stop

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">

        {{-- Preloader Animation (fullscreen mode) --}}
        @if ($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Top Navbar --}}
        @if ($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Left Main Sidebar --}}
        @if (!$layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endif

        {{-- Content Wrapper --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Footer --}}
        @hasSection('footer')
            @include('adminlte::partials.footer.footer')
        @endif

        {{-- Right Control Sidebar --}}
        @if ($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>
@stop

@section('adminlte_js')
    @include('sweetalert::alert', ['cdn' => 'https://cdn.jsdelivr.net/npm/sweetalert2@9'])

    <script>
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                var searchInput = document.querySelector('.modern-search-input, .form-control-sidebar');
                if (searchInput) {
                    if (document.body.classList.contains('sidebar-collapse')) {
                        var toggleBtn = document.querySelector('[data-widget="pushmenu"]');
                        if (toggleBtn) toggleBtn.click();
                    }
                    setTimeout(function() {
                        searchInput.focus();
                        searchInput.select();
                    }, 50);
                }
            }
        });
    </script>

    @stack('js')
    @yield('js')
@stop
