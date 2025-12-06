<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductsController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/products', [ProductsController::class, 'getAllProducts'])->name('products.home');
Route::get('/products/{id}', [ProductsController::class, 'getProduct'])->name('products.details');
Route::get('/create-product', [ProductsController::class, 'createProduct'])->name('products.create');
Route::post('/store-product', [ProductsController::class, 'storeProduct'])->name('products.store');
Route::get('/show-product/{id}', [ProductsController::class, 'showProduct'])->name('products.show');
Route::post('/edit-product/{id}', [ProductsController::class, 'editProduct'])->name('products.edit');
Route::delete('/product-delete/{id}', [ProductsController::class, 'deleteProduct'])->name('products.delete');