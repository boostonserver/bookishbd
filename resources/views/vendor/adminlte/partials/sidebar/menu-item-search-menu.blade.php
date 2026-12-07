<li class="nav-item sidebar-search-wrapper my-2 px-2">
    <div class="modern-sidebar-search" data-widget="sidebar-search" data-arrow-sign="&raquo;">
        <div class="search-input-group">
            <i class="fas fa-search search-leading-icon"></i>
            <input class="form-control form-control-sidebar modern-search-input" 
                type="search"
                @isset($item['id']) id="{{ $item['id'] }}" @endisset
                placeholder="Search menus..."
                aria-label="Search menus"
                autocomplete="off">
            <div class="search-kbd-badge" title="Press Ctrl + K to search">
                <kbd>Ctrl K</kbd>
            </div>
            <div class="input-group-append d-none">
                <button class="btn btn-sidebar" type="button">
                    <i class="fas fa-fw fa-search"></i>
                </button>
            </div>
        </div>
    </div>
</li>
