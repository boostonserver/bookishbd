<?php

return [
    // Navbar items:
    [
        // want to open in a new tab
        'text' => 'Website',
        'route' => 'index',
        'icon' => 'fas fa-globe',
        'topnav' => true,    // top left
        'target' => '_blank',
    ],
    [
        'type' => 'navbar-search',
        'text' => 'search',
        'topnav_right' => true,
    ],
    [
        'type' => 'fullscreen-widget',
        'topnav_right' => true,
    ],

    // Sidebar items:
    [
        'type' => 'sidebar-menu-search',
        'text' => 'search',
    ],

    // Dashboard
    [
        'text' => 'Dashboard',
        'route' => 'publisher.dashboard',
        'icon' => 'fas fa-fw fa-tachometer-alt',
        'active' => ['publisher/dashboard'],
    ],

    // My Books
    [
        'text' => 'আমার বইসমূহ (My Books)',
        'route' => 'publisher.books.index',
        'icon' => 'fas fa-fw fa-book-open',
        'active' => ['publisher/books*'],
    ],

    // Support Tickets
    [
        'text' => 'সাপোর্ট টিকেট (Tickets)',
        'route' => 'publisher.tickets.index',
        'icon' => 'fas fa-fw fa-headset',
        'active' => ['publisher/tickets*'],
    ],

    // Profile & Settings
    [
        'text' => 'প্রোফাইল সেটিংস (Profile)',
        'route' => 'publisher.profile.edit',
        'icon' => 'fas fa-fw fa-user-cog',
        'active' => ['publisher/profile*'],
    ],
];
