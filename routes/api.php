<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PurchaseController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 商品購入API
Route::post('/products/{id}/purchase', [PurchaseController::class, 'store'])
    ->middleware('auth:sanctum');