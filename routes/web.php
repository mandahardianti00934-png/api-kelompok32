<?php

use App\Http\Controllers\AutopsyLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ForensicCaseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SapaController;
use App\Models\AutopsyLog;
use App\Models\Category;
use App\Models\ForensicCase;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Beranda Utama — Web Produk AR PMI Forensic Clock (Laravel Blade + Eloquent Live Stats)
Route::get('/', function () {
    $stats = [
        'total_cases'      => ForensicCase::count(),
        'total_logs'       => AutopsyLog::count(),
        'total_products'   => Product::count(),
        'total_categories' => Category::count(),
        'cases_with_b64'   => ForensicCase::whereNotNull('image_base64')->count(),
    ];

    $recentCases = ForensicCase::with('category')
        ->withCount('autopsyLogs')
        ->orderBy('case_code', 'asc')
        ->limit(6)
        ->get();

    $recentLogs = AutopsyLog::with('forensicCase')
        ->latest()
        ->limit(5)
        ->get();

    return view('pages.beranda', compact('stats', 'recentCases', 'recentLogs'));
});

// CRUD Kasus Forensik AR (Blade + MVC + Eloquent + Base64 Image)
Route::resource('/cases', ForensicCaseController::class);

// CRUD Log Otopsi & Inspeksi AR (Relasi ke Kasus Forensik + Bukti Foto Base64)
Route::resource('/autopsy-logs', AutopsyLogController::class);

// Studio Base64 & Dokumentasi REST API PWI 2
Route::get('/api-docs', function () {
    return view('pages.api-docs');
})->name('api-docs');

// Route Modul 13 (Tetap dijaga penuh + upgrade Base64 & relasi)
Route::get('/sapa', [SapaController::class, 'index']);

Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::resource('/category', CategoryController::class);

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Kelompok 32 (Manda Hardi Yanti & Tim PMI Forensic Clock AR)',
        'kelas' => 'D4SM-48-03 / 48-05',
        'nim'   => '707082400051',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX', 'Augmented Reality'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});
