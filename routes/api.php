<?php

use App\Http\Controllers\MpesaTestController;

Route::post('/mpesa/b2c', [MpesaTestController::class, 'b2c']);
