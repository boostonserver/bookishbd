<?php

return [
    'Datatables' => [
        'active' => false,
        'files' => [
            [
                'type' => 'js',
                'asset' => false,
                'location' => '/vendor/datatables/js/jquery.dataTables.js',
            ],
            [
                'type' => 'js',
                'asset' => false,
                'location' => '/vendor/datatables/js/dataTables.bootstrap4.min.js',
            ],
            [
                'type' => 'css',
                'asset' => false,
                'location' => '/vendor/datatables/css/dataTables.bootstrap4.min.css',
            ],
        ],
    ],
    'Chartjs' => [
        'active' => false,
        'files' => [
            [
                'type' => 'js',
                'asset' => false,
                'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
            ],
        ],
    ],
    'Sweetalert2' => [
        'active' => false,
        'files' => [
            [
                'type' => 'js',
                'asset' => false,
                'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
            ],
        ],
    ],

    'Select2' => [
        'active' => false,
        'files' => [
            [
                'type' => 'js',
                'asset' => false,
                'location' => '/vendor/select2/js/select2.min.js',
            ],
            [
                'type' => 'css',
                'asset' => false,
                'location' => '/vendor/select2/css/select2.css',
            ],
            [
                'type' => 'css',
                'asset' => false,
                'location' => '/vendor/select2-bootstrap4-theme/select2-bootstrap4.min.css',
            ],
        ],
    ],
    'Summernote' => [
        'active' => false,
        'files' => [
            [
                'type' => 'js',
                'asset' => false,
                'location' => '/vendor/summernote/summernote-bs4.min.js',
            ],
            [
                'type' => 'css',
                'asset' => false,
                'location' => '/vendor/summernote/summernote-bs4.min.css',
            ],
        ],
    ],
    'BsCustomFileInput' => [
        'active' => false,
        'files' => [
            [
                'type' => 'js',
                'asset' => true,
                'location' => '/vendor/bs-custom-file-input/bs-custom-file-input.min.js',
            ],
        ],
    ],
    'Pace' => [
        'active' => false,
        'files' => [
            [
                'type' => 'css',
                'asset' => false,
                'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
            ],
            [
                'type' => 'js',
                'asset' => false,
                'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
            ],
        ],
    ],
    'WordPressTheme' => [
        'active' => true,
        'files' => [
            [
                'type' => 'css',
                'asset' => false,
                'location' => '/css/admin-wordpress-theme.css',
            ],
        ],
    ],
];
