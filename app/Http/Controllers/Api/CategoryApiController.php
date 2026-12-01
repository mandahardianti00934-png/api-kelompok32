<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryApiController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::orderBy('id_category', 'asc')->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar kategori produk berhasil diambil',
            'total_data' => $categories->count(),
            'data'       => $categories,
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $category = Category::where('id_category', $id)->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori produk berhasil diambil',
            'data'    => $category,
        ], 200);
    }
}