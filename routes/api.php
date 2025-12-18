<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\ProductsController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('orders', OrderController::class);
});

Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/products', [ProductsController::class, 'getAllProducts']);
Route::get('/products/search', [ProductsController::class, 'searchProducts']);
Route::get('/products/{id}', [ProductsController::class, 'getProduct']);
Route::post('/products', [ProductsController::class, 'createProduct'])->middleware('auth:sanctum');
Route::put('/products/{id}', [ProductsController::class, 'updateProduct'])->middleware('auth:sanctum');
Route::delete('/products/{id}', [ProductsController::class, 'deleteProduct'])->middleware('auth:sanctum');