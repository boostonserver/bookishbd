@php
    $user = null;
    $profile_url = '';
    $logout_url = '';
    $user_desc = '';

    if (request()->is('admin', 'admin/*')) {
        $user = auth('admin')->user();
        if ($user) {
            $profile_url = Route::has('admin.profile.index') ? route('admin.profile.index') : url('admin/profile');
            $logout_url = Route::has('admin.logout') ? route('admin.logout') : url('admin/logout');
            $user_desc = method_exists($user, 'adminlte_desc')
                ? $user->adminlte_desc()
                : ($user->getRoleNames()->implode(', ') ?: 'Administrator');
        }
    } elseif (request()->is('customer', 'customer/*')) {
        $user = auth('customer')->user() ?? auth('web')->user();
        if ($user) {
            $profile_url = Route::has('customer.account.profile.edit') ? route('customer.account.profile.edit') : url('customer/account/profile');
            $logout_url = Route::has('customer.logout') ? route('customer.logout') : url('customer/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : 'Customer (গ্রাহক)';
        }
    } elseif (request()->is('author', 'author/*')) {
        $user = auth('author')->user();
        if ($user) {
            $profile_url = Route::has('author.profile.edit') ? route('author.profile.edit') : url('author/profile');
            $logout_url = Route::has('author.logout') ? route('author.logout') : url('author/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : 'Author (লেখক)';
        }
    } elseif (request()->is('publisher', 'publisher/*')) {
        $user = auth('publisher')->user();
        if ($user) {
            $profile_url = Route::has('publisher.profile.edit') ? route('publisher.profile.edit') : url('publisher/profile');
            $logout_url = Route::has('publisher.logout') ? route('publisher.logout') : url('publisher/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : 'Publisher (প্রকাশক)';
        }
    } else {
        // Fallback for custom panels outside standard prefix routes
        if (auth('admin')->check()) {
            $user = auth('admin')->user();
            $profile_url = Route::has('admin.profile.index') ? route('admin.profile.index') : url('admin/profile');
            $logout_url = Route::has('admin.logout') ? route('admin.logout') : url('admin/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : ($user->getRoleNames()->implode(', ') ?: 'Administrator');
        } elseif (auth('author')->check()) {
            $user = auth('author')->user();
            $profile_url = Route::has('author.profile.edit') ? route('author.profile.edit') : url('author/profile');
            $logout_url = Route::has('author.logout') ? route('author.logout') : url('author/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : 'Author (লেখক)';
        } elseif (auth('publisher')->check()) {
            $user = auth('publisher')->user();
            $profile_url = Route::has('publisher.profile.edit') ? route('publisher.profile.edit') : url('publisher/profile');
            $logout_url = Route::has('publisher.logout') ? route('publisher.logout') : url('publisher/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : 'Publisher (প্রকাশক)';
        } elseif (auth('customer')->check() || auth('web')->check()) {
            $user = auth('customer')->user() ?? auth('web')->user();
            $profile_url = Route::has('customer.account.profile.edit') ? route('customer.account.profile.edit') : url('customer/account/profile');
            $logout_url = Route::has('customer.logout') ? route('customer.logout') : url('customer/logout');
            $user_desc = method_exists($user, 'adminlte_desc') ? $user->adminlte_desc() : 'Customer (গ্রাহক)';
        } else {
            $user = Auth::user();
        }
    }

    if (! $user) {
        $user = Auth::user();
    }

    // Resolve User Image
    $user_image = '';
    if ($user && method_exists($user, 'adminlte_image')) {
        $user_image = $user->adminlte_image();
    } elseif ($user && !empty($user->avatar_url)) {
        $user_image = $user->avatar_url;
    } elseif ($user && !empty($user->photo_url)) {
        $user_image = $user->photo_url;
    } elseif ($user) {
        $user_image = 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'User') . '&rounded=true&background=2271b1&color=ffffff&bold=true&size=128';
    }
@endphp

@if($user)
<li class="nav-item dropdown user-menu">

    {{-- User menu toggler --}}
    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        @if(config('adminlte.usermenu_image', true))
            <img src="{{ $user_image }}"
                 class="user-image img-circle elevation-2"
                 alt="{{ $user->name ?? 'User' }}">
        @endif
        <span @if(config('adminlte.usermenu_image', true)) class="d-none d-md-inline" @endif>
            {{ $user->name ?? 'User' }}
        </span>
    </a>

    {{-- User menu dropdown --}}
    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

        {{-- User menu header --}}
        @if(!View::hasSection('usermenu_header') && config('adminlte.usermenu_header', true))
            <li class="user-header bg-light">
                @if(config('adminlte.usermenu_image', true))
                    <img src="{{ $user_image }}"
                         class="img-circle elevation-2"
                         alt="{{ $user->name ?? 'User' }}">
                @endif
                <p>
                    {{ $user->name ?? 'User' }}
                    @if(config('adminlte.usermenu_desc', true) && $user_desc)
                        <small>{{ $user_desc }}</small>
                    @endif
                </p>
            </li>
        @else
            @yield('usermenu_header')
        @endif

        {{-- Configured user menu links --}}
        @if(isset($adminlte))
            @each('adminlte::partials.navbar.dropdown-item', $adminlte->menu("navbar-user"), 'item')
        @endif

        {{-- User menu body --}}
        @hasSection('usermenu_body')
            <li class="user-body">
                @yield('usermenu_body')
            </li>
        @endif

        {{-- User menu footer --}}
        <li class="user-footer">
            @if($profile_url)
                <a href="{{ $profile_url }}" class="nav-link btn btn-default btn-flat d-inline-block">
                    <i class="fa fa-fw fa-user text-lightblue"></i>
                    {{ __('adminlte::menu.profile') }}
                </a>
            @endif
            <a class="btn btn-default btn-flat float-right @if(!$profile_url) btn-block @endif"
               href="#" onclick="event.preventDefault(); document.getElementById('adminlte-user-logout-form').submit();">
                <i class="fa fa-fw fa-power-off text-red"></i>
                {{ __('adminlte::adminlte.log_out') }}
            </a>
            <form id="adminlte-user-logout-form" action="{{ $logout_url }}" method="POST" style="display: none;">
                @if(config('adminlte.logout_method'))
                    {{ method_field(config('adminlte.logout_method')) }}
                @endif
                {{ csrf_field() }}
            </form>
        </li>

    </ul>

</li>
@endif
