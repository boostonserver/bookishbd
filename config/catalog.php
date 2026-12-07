<?php

return [
    'default_currency' => env('CATALOG_DEFAULT_CURRENCY', 'BDT'),
    'media_disk' => env('CATALOG_MEDIA_DISK', 'public'),
    'media_directory' => env('CATALOG_MEDIA_DIRECTORY', 'catalog/products'),
    'cache_version_key' => env('CATALOG_CACHE_VERSION_KEY', 'catalog:products:version'),
    'max_gallery_images' => (int) env('CATALOG_MAX_GALLERY_IMAGES', 10),

    'storefront' => [

        'popular_authors' => [
            'cache_ttl_seconds' => (int) 300,
        ],

        'recently_viewed' => [
            'session_limit' => 12,
            'customer_history_limit' => 100
        ]
    ]
];
