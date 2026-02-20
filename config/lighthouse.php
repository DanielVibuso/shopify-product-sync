<?php

return [
    'schema_path' => base_path('graphql/schema.graphql'),
    'controller_namespace' => 'App\\Http\\Controllers',
    'route' => [
        'uri' => '/graphql',
        'name' => 'graphql',
        'middleware' => ['api'],
    ],
    'schema_cache' => [
        'enable' => env('LIGHTHOUSE_SCHEMA_CACHE', false),
    ],
];
