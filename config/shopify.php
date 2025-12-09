<?php

return [
    'api_key'       => env('SHOPIFY_API_KEY'),
    'api_secret'    => env('SHOPIFY_API_SECRET'),
    'scopes'        => env('SHOPIFY_SCOPES'),
    'redirect'      => env('SHOPIFY_REDIRECT'),
    'app_url'       => env('SHOPIFY_APP_URL'),
    'api_version'   => env('SHOPIFY_API_VERSION', '2025-01'),
];
