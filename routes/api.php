<?php

use Illuminate\Support\Facades\Route;

Route::post('/graphql', \Nuwave\Lighthouse\Http\GraphQLController::class);
