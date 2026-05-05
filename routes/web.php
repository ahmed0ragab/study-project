<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ("okay");
});


Route::get('/test-deployment', function () {
    return "deployment test ";
});
