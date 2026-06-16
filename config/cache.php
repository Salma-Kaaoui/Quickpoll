<?php

return [
    'cache' => [
        'default' => 'database',
        'stores' => [
            'database' => [
                'driver' => 'database',
                'table' => 'cache',
                'connection' => null,
            ],
            'file' => [
                'driver' => 'file',
                'path' => storage_path('framework/cache/data'),
                'permission' => 0755,
                'serialize' => true,
            ],
        ],
        'prefix' => 'laravel_cache_',
    ],
];
