<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => explode(',', env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,PATCH,DELETE,OPTIONS')),

    'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', '*')),

    'allowed_origins_patterns' => [],

    'allowed_headers' => explode(',', env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With')),

    'exposed_headers' => explode(',', env('CORS_EXPOSE_HEADERS', '')),

    'max_age' => env('CORS_MAX_AGE', 3600),

    'supports_credentials' => env('CORS_SUPPORTS_CREDENTIALS', false),

];
