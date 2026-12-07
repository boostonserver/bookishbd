<?php

return [
    // Navbar items:
    [
        'text' => 'Live Storefront',
        'url' => '/',
        'icon' => 'fas fa-external-link-alt mr-1',
        'topnav' => true,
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
        'route' => 'admin.dashboard',
        'icon' => 'fas fa-fw fa-tachometer-alt',
    ],


    // Order Management (Regular Orders)
    [
        'text' => 'Order Management',
        'icon' => 'fas fa-fw fa-shopping-cart',
        'active' => ['admin/orders*'],
        'can' => 'orders.view',

        'submenu' => [
            [
                'text' => 'All Orders',
                'route' => 'admin.orders.index',
                'icon' => 'fas fa-fw fa-list',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Pending Orders',
                'url' => 'admin/orders?status=pending',
                'icon' => 'fas fa-fw fa-clock text-warning',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Confirmed',
                'url' => 'admin/orders?status=confirmed',
                'icon' => 'fas fa-fw fa-check-circle text-info',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Processing & Packed',
                'url' => 'admin/orders?status=processing',
                'icon' => 'fas fa-fw fa-box-open text-primary',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Shipped',
                'url' => 'admin/orders?status=shipped',
                'icon' => 'fas fa-fw fa-shipping-fast text-purple',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Delivered',
                'url' => 'admin/orders?status=delivered',
                'icon' => 'fas fa-fw fa-check-double text-success',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Cancelled / Returned',
                'url' => 'admin/orders?status=cancelled',
                'icon' => 'fas fa-fw fa-times-circle text-danger',
                'can' => 'orders.view',
            ],
        ],
    ],

    // Pre-Order Management (Dedicated Menu)
    [
        'text' => 'Pre-Orders',
        'icon' => 'fas fa-fw fa-bolt text-warning',
        'can' => 'orders.view',
        'submenu' => [
            [
                'text' => 'All Pre-Orders',
                'url' => 'admin/orders?order_kind=preorder',
                'icon' => 'fas fa-fw fa-list-alt text-warning',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Pending Advance',
                'url' => 'admin/orders?order_kind=preorder&status=pending',
                'icon' => 'fas fa-fw fa-hourglass-half text-warning',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Confirmed & Reserved',
                'url' => 'admin/orders?order_kind=preorder&status=confirmed',
                'icon' => 'fas fa-fw fa-bookmark text-info',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Released / Processing',
                'url' => 'admin/orders?order_kind=preorder&status=processing',
                'icon' => 'fas fa-fw fa-box-open text-primary',
                'can' => 'orders.view',
            ],
            [
                'text' => 'Delivered Pre-Orders',
                'url' => 'admin/orders?order_kind=preorder&status=delivered',
                'icon' => 'fas fa-fw fa-check-circle text-success',
                'can' => 'orders.view',
            ],
        ],
    ],

    // Support Tickets
    [
        'text' => 'Support Tickets',
        'route' => 'admin.tickets.index',
        'icon' => 'fas fa-fw fa-headset',
        'active' => ['admin/tickets*'],
    ],


    // User Management
    [
        'text' => 'User Management',
        'icon' => 'fas fa-fw fa-users',
        'active' => [
            'admin/customers*',
            'admin/authors*',
            'admin/publishers*',
            'admin/translators*',
        ],
        'can' => [
            'customer.view',
            'author.view',
            'publisher.view',
            'translator.view',
        ],

        'submenu' => [
            [
                'text' => 'Customers',
                'route' => 'admin.customers.index',
                'icon' => 'fas fa-fw fa-user',
                'active' => ['admin/customers*'],
                'can' => 'customer.view',
            ],

            [
                'text' => 'Authors',
                'route' => 'admin.authors.index',
                'icon' => 'fas fa-fw fa-user-edit',
                'active' => ['admin/authors*'],
                'can' => 'author.view',
            ],

            [
                'text' => 'Publishers',
                'route' => 'admin.publishers.index',
                'icon' => 'fas fa-fw fa-building',
                'active' => ['admin/publishers*'],
                'can' => 'publisher.view',
            ],

            [
                'text' => 'Trash',
                'url' => 'admin/customers?status=trash',
                'icon' => 'fas fa-fw fa-trash-alt text-danger',
                'can' => 'customer.view',
            ],
        ],
    ],


    // Product Management
    [
        'text' => 'Product Management',
        'icon' => 'fas fa-fw fa-book',
        'active' => ['admin/products*'],
        'can' => ['product.view', 'product.create'],

        'submenu' => [
            [
                'text' => 'Add New Product',
                'route' => 'admin.products.create',
                'icon' => 'fas fa-fw fa-plus-circle text-success',
                'active' => ['admin/products/create'],
                'can' => 'product.create',
            ],
            [
                'text' => 'All Products',
                'route' => 'admin.products.index',
                'icon' => 'fas fa-fw fa-boxes',
                'can' => 'product.view',
            ],
            [
                'text' => 'Active',
                'url' => 'admin/products?status=active',
                'icon' => 'fas fa-fw fa-check-circle text-primary',
                'can' => 'product.view',
            ],
            [
                'text' => 'Drafts',
                'url' => 'admin/products?status=draft',
                'icon' => 'fas fa-fw fa-edit text-warning',
                'can' => 'product.view',
            ],
            [
                'text' => 'Inactive',
                'url' => 'admin/products?status=inactive',
                'icon' => 'fas fa-fw fa-pause-circle text-secondary',
                'can' => 'product.view',
            ],
            [
                'text' => 'Archived',
                'url' => 'admin/products?status=archived',
                'icon' => 'fas fa-fw fa-archive text-muted',
                'can' => 'product.view',
            ],
        ],
    ],

    // Category Management
    [
        'text' => 'Category Management',
        'icon' => 'fas fa-fw fa-sitemap',
        'active' => ['admin/categories*'],
        'can' => ['category.view', 'category.create'],

        'submenu' => [
            [
                'text' => 'Add New Category',
                'route' => 'admin.categories.create',
                'icon' => 'fas fa-fw fa-plus-circle text-success',
                'active' => ['admin/categories/create'],
                'can' => 'category.create',
            ],
            [
                'text' => 'All Categories',
                'route' => 'admin.categories.index',
                'icon' => 'fas fa-fw fa-folder-open',
                'can' => 'category.view',
            ],
        ],
    ],

    // Special Offers
    [
        'text' => 'Special Offers',
        'icon' => 'fas fa-fw fa-tags',
        'active' => ['admin/offers*'],
        'can' => ['offer.view', 'offer.create'],

        'submenu' => [
            [
                'text' => 'Add New Offer',
                'route' => 'admin.offers.create',
                'icon' => 'fas fa-fw fa-plus-circle text-success',
                'active' => ['admin/offers/create'],
                'can' => 'offer.create',
            ],
            [
                'text' => 'All Offers',
                'route' => 'admin.offers.index',
                'icon' => 'fas fa-fw fa-tag',
                'can' => 'offer.view',
            ],
            [
                'text' => 'Active',
                'url' => 'admin/offers?status=active',
                'icon' => 'fas fa-fw fa-check-circle text-primary',
                'can' => 'offer.view',
            ],
            [
                'text' => 'Drafts',
                'url' => 'admin/offers?status=draft',
                'icon' => 'fas fa-fw fa-edit text-warning',
                'can' => 'offer.view',
            ],
            [
                'text' => 'Inactive',
                'url' => 'admin/offers?status=inactive',
                'icon' => 'fas fa-fw fa-pause-circle text-secondary',
                'can' => 'offer.view',
            ],
            [
                'text' => 'Archived',
                'url' => 'admin/offers?status=archived',
                'icon' => 'fas fa-fw fa-archive text-muted',
                'can' => 'offer.view',
            ],
        ],
    ],

    // Coupons
    [
        'text' => 'Coupons',
        'icon' => 'fas fa-fw fa-ticket-alt text-teal',
        'active' => ['admin/coupons*'],
        'can' => ['coupon.view', 'coupon.create'],
        'submenu' => [
            [
                'text' => 'Add New Coupon',
                'route' => 'admin.coupons.create',
                'icon' => 'fas fa-fw fa-plus-circle text-success',
                'active' => ['admin/coupons/create'],
                'can' => 'coupon.create',
            ],
            [
                'text' => 'All Coupons',
                'route' => 'admin.coupons.index',
                'icon' => 'fas fa-fw fa-ticket-alt',
                'can' => 'coupon.view',
            ],
            [
                'text' => 'Active',
                'url' => 'admin/coupons?status=active',
                'icon' => 'fas fa-fw fa-check-circle text-primary',
                'can' => 'coupon.view',
            ],
            [
                'text' => 'Expired',
                'url' => 'admin/coupons?status=expired',
                'icon' => 'fas fa-fw fa-clock text-danger',
                'can' => 'coupon.view',
            ],
        ],
    ],

    // Customer Reviews
    [
        'text' => 'Reviews',
        'icon' => 'fas fa-fw fa-star text-warning',
        'active' => ['admin/reviews*'],
        'submenu' => [
            [
                'text' => 'All Reviews',
                'route' => 'admin.reviews.index',
                'icon' => 'fas fa-fw fa-comments',
            ],
            [
                'text' => 'Pending',
                'url' => 'admin/reviews?status=pending',
                'icon' => 'fas fa-fw fa-clock text-warning',
            ],
            [
                'text' => 'Approved',
                'url' => 'admin/reviews?status=approved',
                'icon' => 'fas fa-fw fa-check-circle text-success',
            ],
            [
                'text' => 'Rejected',
                'url' => 'admin/reviews?status=rejected',
                'icon' => 'fas fa-fw fa-times-circle text-danger',
            ],
        ],
    ],


    // Media Library
    [
        'text' => 'Media',
        'icon' => 'fas fa-fw fa-photo-video',
        'active' => ['admin/media*'],
        'submenu' => [
            [
                'text' => 'Library',
                'route' => 'admin.media.index',
                'icon' => 'fas fa-fw fa-images',
                'active' => ['admin/media*'],
            ],
        ],
    ],

    // Pages Management (WordPress Style)
    [
        'text' => 'Pages',
        'icon' => 'fas fa-fw fa-file-alt text-teal',
        'active' => ['admin/pages*'],
        'can' => 'setting.view',
        'submenu' => [
            [
                'text' => 'All Pages',
                'route' => 'admin.pages.index',
                'icon' => 'fas fa-fw fa-list',
                'can' => 'setting.view',
            ],
            [
                'text' => 'Add New Page',
                'route' => 'admin.pages.create',
                'icon' => 'fas fa-fw fa-plus-circle text-success',
                'active' => ['admin/pages/create'],
                'can' => 'setting.view',
            ],
        ],
    ],

    // Appearance Management (WordPress Style)
    [
        'text' => 'Appearance',
        'icon' => 'fas fa-fw fa-paint-brush',
        'active' => ['admin/appearance*', 'admin/sliders*'],
        'can' => 'setting.view',
        'submenu' => [
            [
                'text' => 'General',
                'route' => 'admin.appearance.general',
                'icon' => 'fas fa-fw fa-sliders-h',
                'active' => ['admin/appearance/general*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Contact Info',
                'route' => 'admin.appearance.contact',
                'icon' => 'fas fa-fw fa-address-book',
                'active' => ['admin/appearance/contact*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Announcement Bar',
                'route' => 'admin.appearance.announcement',
                'icon' => 'fas fa-fw fa-bullhorn',
                'active' => ['admin/appearance/announcement*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Hero Sliders',
                'route' => 'admin.sliders.index',
                'icon' => 'fas fa-fw fa-images',
                'can' => 'slider.view',
                'active' => ['admin/sliders*'],
            ],
            [
                'text' => 'Menus',
                'route' => 'admin.appearance.menus.index',
                'icon' => 'fas fa-fw fa-bars',
                'can' => 'setting.view',
                'active' => ['admin/appearance/menus*'],
            ],
            [
                'text' => 'Footer & Trust Bar',
                'route' => 'admin.appearance.footer',
                'icon' => 'fas fa-fw fa-columns',
                'can' => 'setting.view',
                'active' => ['admin/appearance/footer*'],
            ],
        ],
    ],

    // Wallet & Points System
    [
        'text' => 'Wallet & Points',
        'icon' => 'fas fa-fw fa-wallet text-warning',
        'active' => ['admin/points*', 'admin/wallet*'],
        'can' => 'setting.view',
        'submenu' => [
            [
                'text' => 'Wallet Withdrawals',
                'route' => 'admin.wallet.withdrawals.index',
                'icon' => 'fas fa-fw fa-money-check-alt text-success',
                'active' => ['admin/wallet/withdrawals*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Point Withdrawals',
                'route' => 'admin.points.withdrawals.index',
                'icon' => 'fas fa-fw fa-hand-holding-usd text-warning',
                'active' => ['admin/points/withdrawals*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Customer Points',
                'route' => 'admin.points.customers',
                'icon' => 'fas fa-fw fa-users text-info',
                'active' => ['admin/points/customers*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Point Settings',
                'route' => 'admin.points.settings',
                'icon' => 'fas fa-fw fa-sliders-h text-primary',
                'active' => ['admin/points/settings*'],
                'can' => 'setting.view',
            ],
        ],
    ],

    // ADS & Popup Management
    [
        'text' => 'ADS & Popup',
        'icon' => 'fas fa-fw fa-ad',
        'active' => ['admin/ads-popup*'],
        'can' => 'setting.view',
        'submenu' => [
            [
                'text' => 'Custom Scripts & Ads',
                'route' => 'admin.ads.scripts',
                'icon' => 'fas fa-fw fa-code',
                'active' => ['admin/ads-popup/scripts*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Promotional Popup',
                'route' => 'admin.ads.popup',
                'icon' => 'fas fa-fw fa-window-restore',
                'active' => ['admin/ads-popup/popup*'],
                'can' => 'setting.view',
            ],
        ],
    ],


    // Access Control & Settings
    [
        'text' => 'Settings & Control',
        'icon' => 'fas fa-fw fa-cogs',
        'submenu' => [
            [
                'text' => 'Settings',
                'route' => 'admin.settings.index',
                'icon' => 'fas fa-fw fa-sliders-h',
                'can' => 'setting.view',
            ],
            [
                'text' => 'Payment Gateways',
                'route' => 'admin.payment-gateways.index',
                'icon' => 'fas fa-fw fa-money-check-alt',
                'active' => ['admin/payment-gateways*'],
                'can' => 'setting.view',
            ],
            [
                'text' => 'Delivery Charges',
                'route' => 'admin.delivery-rates.index',
                'icon' => 'fas fa-fw fa-truck',
                'active' => ['admin/delivery-rates*'],
                'can' => 'delivery-charge.view',
            ],
            [
                'text' => 'System Maintenance',
                'route' => 'admin.maintenance.index',
                'icon' => 'fas fa-fw fa-tools',
                'active' => ['admin/maintenance*'],
                'can' => 'system.maintenance.view',
            ]
        ],
    ],

    // SEO & Webmaster Suite (Direct Menu)
    [
        'text' => 'SEO & Webmasters',
        'route' => 'admin.seo.index',
        'icon' => 'fas fa-fw fa-search-location',
        'can' => 'setting.view',
        'active' => ['admin/seo*'],
    ],

    // Admin Management (Direct Menu)
    [
        'text' => 'Admin Management',
        'route' => 'admin.admins.index',
        'icon' => 'fas fa-fw fa-users-cog',
        'can' => 'admin.view',
        'active' => ['admin/admins*'],
    ],

    // My Profile (Direct Menu)
    [
        'text' => 'My Profile',
        'route' => 'admin.profile.index',
        'icon' => 'fas fa-fw fa-user-shield',
        'active' => ['admin/profile*'],
    ],

    // Documentation
    [
        'text' => 'Documentation',
        'route' => 'admin.documentations.index',
        'icon' => 'fas fa-fw fa-file-alt',
        'can' => 'documentation.view',
    ],
];
