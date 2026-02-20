<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['message' => 'Shopify Sync API', 'graphql' => '/graphql'];
});
