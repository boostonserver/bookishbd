@if(auth()->guard('admin')->check())
    @php
        $adminUser = auth()->guard('admin')->user();
    @endphp
    <div id="storefront-admin-top-bar" style="background-color: #1a1b1e; color: #d1d5db; font-size: 11px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; border-bottom: 1px solid #2e3035; position: relative; z-index: 99999; width: 100%; user-select: none; line-height: 1;">
        <div style="max-width: 1440px; margin: 0 auto; padding: 6px 16px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            {{-- Left: Admin branding & quick action links --}}
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <a href="{{ route('admin.dashboard') }}" style="color: #ffffff; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" title="Go to Admin Dashboard">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    <span>Granthobazar Admin</span>
                </a>
                <span style="color: #4b5563;">|</span>
                <a href="{{ route('admin.products.create') }}" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>+ Add Book</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='#9ca3af'">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span>Manage Orders</span>
                </a>
            </div>

            {{-- Right: User status & shortcuts --}}
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <span style="color: #9ca3af;">
                    hello, <strong style="color: #e5e7eb;">{{ $adminUser?->name ?? 'admin' }}</strong>
                </span>
                <a href="{{ route('admin.profile.index') }}" style="color: #d1d5db; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#f59e0b'" onmouseout="this.style.color='#d1d5db'" title="My Profile">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>My Profile</span>
                </a>
                <a href="{{ route('admin.dashboard') }}" style="color: #d1d5db; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.color='#f59e0b'" onmouseout="this.style.color='#d1d5db'">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <span>Admin Panel</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline; margin: 0; padding: 0;">
                    @csrf
                    <button type="submit" style="background: none; border: none; padding: 0; margin: 0; color: #9ca3af; font-size: 11px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; font-family: inherit;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#9ca3af'">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif