<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;

// 1. Endpoint uji coba REST API
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// 2. Endpoint REST API Produk
Route::get('/products', [ProductApiController::class, 'index'])->name('api.products.index');
Route::get('/products/{id}', [ProductApiController::class, 'show'])->name('api.products.show');

// 3. Endpoint REST API Kategori Produk
Route::get('/categories', [CategoryApiController::class, 'index'])->name('api.categories.index');
Route::get('/categories/{id}', [CategoryApiController::class, 'show'])->name('api.categories.show');