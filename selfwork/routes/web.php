<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Homepage');
});

Route::get('/chisiamo', function () {
    return view('chisiamo');
});
Route::get('/info', function () {
    return view('info');
});