<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Customer account features
    |--------------------------------------------------------------------------
    |
    | A menu item is rendered only when its feature is enabled and its route
    | exists. Keep unfinished domains disabled; this prevents dead links and
    | lets each domain be released independently.
    |
    */
    'features' => [
        'orders' => true,
        'addresses' => true,
        'wishlist' => true,
        'reviews' => true,

        // Enable after the corresponding domain modules/tables are implemented.
        'ebook_library' => false,
        'lists' => false,
        'bookshelf' => false,
        'interests' => false,
        'wallet' => true,
        'points' => true,
        'following_authors' => true,
        'courses' => false,
        'vouchers' => false,
        'saved_payment_methods' => false,
    ],

    // Small per-customer cache for sidebar counters.
    'menu_counter_ttl_seconds' => 30,
];
