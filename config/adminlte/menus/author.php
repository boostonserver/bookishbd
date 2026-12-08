<?php

return [
    // Navbar items:
    [
        // want to open in a new tab
        'text' => 'Live Storefront',
        'route' => 'index',
        'icon' => 'fas fa-external-link-alt mr-1',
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
        'route' => 'author.dashboard',
        'icon' => 'fas fa-fw fa-tachometer-alt',
        'active' => ['author/dashboard'],
    ],

    // My Books
    [
        'text' => 'My Books',
        'route' => 'author.books.index',
        'icon' => 'fas fa-fw fa-book-open',
        'active' => ['author/books*'],
    ],

    // Profile & Settings
    [
        'text' => 'Profile Settings',
        'route' => 'author.profile.edit',
        'icon' => 'fas fa-fw fa-user-edit',
        'active' => ['author/profile*'],
    ],
];
