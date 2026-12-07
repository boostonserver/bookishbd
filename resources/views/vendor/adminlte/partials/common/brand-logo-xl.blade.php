@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php
    $dashboard_url = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home');

    if (config('adminlte.use_route_url', false)) {
        $dashboard_url = $dashboard_url ? route($dashboard_url) : '';
    } else {
        $dashboard_url = $dashboard_url ? url($dashboard_url) : '';
    }

    $brandLogo = $logoUrl ?? null;
    $brandTitle = $siteName ?? config('app.name', 'Granthobazar');
@endphp

<div class="brand-link {{ config('adminlte.classes_brand') }} d-flex align-items-center"
    style="padding: 0.35rem 1rem; border-bottom: 1px solid #2c3338; background: #1d2327; text-decoration: none; min-height: 56px; height: 56px; max-height: 56px; position: relative;">

    <a href="{{ $dashboard_url }}" class="d-flex align-items-center text-decoration-none" style="gap: 10px; flex: 1; min-width: 0; color: inherit; height: 100%;">
        @if ($brandLogo)
            <img src="{{ $brandLogo }}" alt="{{ $brandTitle }}" class="brand-logo-img" style="height: 38px; max-height: 42px; width: auto; max-width: 185px; object-fit: contain; object-position: left center; image-rendering: -webkit-optimize-contrast; display: block;" />
        @else
            <div class="brand-logo-badge" style="width: 38px; height: 38px; border-radius: 8px; background: linear-gradient(135deg, #2271b1, #3858e9); display: flex; align-items: center; justify-content: center; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #ffffff; font-weight: 800; font-size: 18px; flex-shrink: 0; box-shadow: 0 2px 6px rgba(34, 113, 177, 0.35);">
                B
            </div>
            <span class="brand-text font-weight-bold" style="color: #f0f0f1; font-size: 1.15rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; letter-spacing: 0.2px;">
                {{ $brandTitle }}
            </span>
        @endif
    </a>

    <!-- Modern Floating Circular Toggle Button on the Sidebar Border Line -->
    <a href="#" class="sidebar-floating-toggle" data-widget="pushmenu" role="button" title="Toggle Sidebar (সাইডবার টগল)" aria-label="Toggle Sidebar">
        <i class="fas fa-chevron-left toggle-icon"></i>
    </a>
</div>
