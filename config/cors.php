<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Como o frontend (Vue/TS) fica em outro domínio/porta, habilitamos CORS
    | para rotas da API. Ajuste CORS_ALLOWED_ORIGINS no .env conforme necessário.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173')))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => ['X-Request-Id'],

    'max_age' => 0,

    // Para SPA com Bearer token, normalmente não precisa de cookies cross-site.
    'supports_credentials' => false,
];
