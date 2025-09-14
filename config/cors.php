<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],
    'allowed_request_origins' => ['*'],
    'allowed_request_headers' => ['*'],
    'allowed_request_methods' => ['*'],

    'exposed_headers' => [
        'Authorization',
        'X-Requested-With',
        'Content-Type',
        'X-Token-Auth',
        'X-CSRF-TOKEN',
        'X-XSRF-TOKEN',
        'X-Socket-ID'
    ],

    'max_age' => 0,

    'supports_credentials' => true,
    
    'forbidden_response' => [
        'message' => 'Forbidden (cors).',
        'status' => 403,
    ],
];
