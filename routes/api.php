<?php

use App\Http\Controllers\Api\AutopsyLogApiController;
use App\Http\Controllers\Api\Base64ApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ForensicCaseApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'success'   => true,
        'message'   => 'REST API Laravel 12 PWI2 — PMI Forensic Clock AR Kelompok 32 berhasil berjalan!',
        'endpoints' => [
            'cases'          => '/api/cases',
            'autopsy_logs'   => '/api/autopsy-logs',
            'products'       => '/api/products',
            'categories'     => '/api/categories',
            'base64_encode'  => '/api/base64/encode',
            'base64_inspect' => '/api/base64/inspect',
        ],
    ], 200);
});

Route::apiResource('cases', ForensicCaseApiController::class);
Route::apiResource('autopsy-logs', AutopsyLogApiController::class);
Route::apiResource('products', ProductApiController::class);
Route::apiResource('categories', CategoryApiController::class);

Route::post('/base64/encode', [Base64ApiController::class, 'encode']);
Route::post('/base64/inspect', [Base64ApiController::class, 'inspect']);
