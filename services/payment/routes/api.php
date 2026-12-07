<?php

use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::prefix('payment')->group(function () {
    Route::middleware('jwt.verify')->group(function () {
        Route::post('/checkout', [OrderController::class, 'checkout']);
        Route::get('/orders/{order}', [OrderController::class, 'getOrder']);
    });

    Route::post('/webhook', [OrderController::class, 'webhook']);
});
