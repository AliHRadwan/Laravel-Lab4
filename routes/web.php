<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductsController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/products', [ProductsController::class, 'getAllProducts'])->name('products.home');
Route::get('/products/{id}', [ProductsController::class, 'getProduct'])->name('products.details');
Route::get('/create-product-form', [ProductsController::class, 'createProductForm'])->name('products.createForm');
Route::post('/create-product', [ProductsController::class, 'createProduct'])->name('products.create');
Route::get('/show-product/{id}', [ProductsController::class, 'showProduct'])->name('products.show');
Route::put('/update-product/{id}', [ProductsController::class, 'updateProduct'])->name('products.update');
Route::delete('/product-delete/{id}', [ProductsController::class, 'deleteProduct'])->name('products.delete');
Route::get('/search-products', [ProductsController::class, 'searchProducts'])->name('products.search');