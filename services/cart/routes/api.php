<?php

use App\Http\Controllers\CartItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('cart')->group(function () {
    Route::middleware('jwt.verify')->group(function () {
        Route::get('/products', [CartItemController::class, 'index']);
        Route::post('/products', [CartItemController::class, 'store']);
        Route::patch('/{cartItem}', [CartItemController::class, 'update']);
        Route::delete('/{cartItem}', [CartItemController::class, 'destroy']);
        Route::delete('/products', [CartItemController::class, 'clear']);
    });
});
