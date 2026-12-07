<?php

return [
    'currency' => env('ORDER_CURRENCY', 'BDT'),

    'checkout' => [
        'max_distinct_items' => 50,
        'max_quantity_per_item' => 20,
        'max_combo_sets' => 10,
        'transaction_attempts' => 5,
    ],

    'payment_methods' => [
        'cod' => ['enabled' => env('PAYMENT_COD_ENABLED', true)],
        'bkash' => ['enabled' => env('PAYMENT_BKASH_ENABLED', true)],
        'nagad' => ['enabled' => env('PAYMENT_NAGAD_ENABLED', true)],
        'rocket' => ['enabled' => env('PAYMENT_ROCKET_ENABLED', true)],
    ],

    'shipping' => [
        'inside_dhaka' => '60.00',
        'outside_dhaka' => '120.00',
        'free_shipping_threshold' => null,
        'dhaka_names' => ['Dhaka', 'ঢাকা'],
    ],

    // Demo compatibility with the supplied checkout design.
    // Replace with a database-backed promotions service for production campaigns.
    'coupons' => [
        'FLASH15' => [
            'enabled' => true,
            'discount_basis_points' => 1500, // 15.00%
            'minimum_subtotal' => '0.00',
            'maximum_discount' => null,
        ],
    ],
];
