<?php

use App\Http\Controllers\TPContronller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('tps', TPContronller::class);
// Route::get('/tps', [TPContronller::class, 'index']);
// Route::post('/tps', [TPContronller::class, 'store']);