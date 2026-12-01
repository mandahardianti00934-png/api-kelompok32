<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::orderBy('id_product', 'desc')->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar data produk berhasil diambil',
            'total_data' => $products->count(),
            'data'       => $products,
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data produk berhasil diambil',
            'data'    => $product,
        ], 200);
    }
}