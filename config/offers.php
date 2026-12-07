<?php

declare(strict_types=1);

return [
    'default_currency' => env('OFFERS_DEFAULT_CURRENCY', 'BDT'),

    'currency_decimals' => [
        'BDT' => 0,
        'USD' => 2,
        'EUR' => 2,
        'GBP' => 2,
        'JPY' => 0,
    ],

    'cache' => [
        'version_key' => 'catalog:offers:version',
        'ttl_seconds' => 15,
        'bucket_seconds' => 15,
    ],
];
