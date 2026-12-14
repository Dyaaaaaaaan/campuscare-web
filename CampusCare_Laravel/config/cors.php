<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'storage/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:39',
        'http://localhost:0039',
        'http://127.0.0.1:39',
        'http://127.0.0.1:0039',
        'http://localhost:24',
        'http://localhost:0024',
        'http://127.0.0.1:24',
        'http://127.0.0.1:0024',
        'http://localhost:337',
        'http://localhost:0337',
        'http://127.0.0.1:337',
        'http://127.0.0.1:0337',
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost',
        'http://127.0.0.1',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost:8080',
        'http://127.0.0.1:8080',
    ],

    'allowed_origins_patterns' => [
        '#^http://(localhost|127\.0\.0\.1):(10039|10024|10337|8039|8024|8337|3039|3024|3337)$#',
        '#^http://[a-z0-9-]+\.test(:[0-9]+)?$#i',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
