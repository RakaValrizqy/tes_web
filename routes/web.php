<?php

use App\Http\Controllers\TPContronller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tps', TPContronller::class);