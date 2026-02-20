<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mock gateway (development / testing)
    |--------------------------------------------------------------------------
    */
    'mock' => [
        'product_count' => (int) env('MOCK_SHOPIFY_PRODUCT_COUNT', 10),
        'seed' => env('MOCK_SHOPIFY_FAKER_SEED'), // set for deterministic data (e.g. in tests)
    ],
];
