<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
Route::put('/products/{id}', [ProductController::class, 'update'])
    ->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])
    ->name('products.destroy');

Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store')
    ->middleware('auth:sanctum');
