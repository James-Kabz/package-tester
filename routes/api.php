<?php

use App\Http\Controllers\MpesaTestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/mpesa/b2c', [MpesaTestController::class, 'b2c']);
