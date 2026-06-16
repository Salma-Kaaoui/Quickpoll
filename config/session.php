<?php

return [
    'drivers' => [
        'session' => [
            'storage' => 'session',
            'serialize' => true,
        ],
        'cookie' => [
            'storage' => 'cookie',
            'serialize' => true,
            'expire' => 1440,
        ],
        'token' => [
            'storage' => 'token',
            'serialize' => true,
        ],
    ],
    'session' => [
        'lifetime' => '24 hours',
        'expire_on_close' => false,
        'encrypt' => true,
        'files' => storage_path('framework/sessions'),
    ],
];
