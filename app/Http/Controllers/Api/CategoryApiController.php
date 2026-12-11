<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ForensicCase;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryApiController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::withCount(['products', 'forensicCases'])
            ->orderBy('id_category', 'asc')
            ->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar kategori berhasil diambil',
            'total_data' => $categories->count(),
            'data'       => $categories,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|min:3|max:50',
            'description'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi kategori gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $category = Category::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data'    => $category,
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $category = Category::with(['products', 'forensicCases'])
            ->withCount(['products', 'forensicCases'])
            ->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil diambil',
            'data'    => $category,
        ], 200);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'sometimes|required|min:3|max:50',
            'description'   => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan kategori gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $category->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui',
            'data'    => $category,
        ], 200);
    }

    public function destroy($id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        if (Product::where('id_category', $id)->exists() || ForensicCase::where('id_category', $id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori "' . $category->category_name . '" tidak dapat dihapus karena masih berelasi dengan produk atau kasus forensik',
            ], 422);
        }

        $namaKategori = $category->category_name;
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori "' . $namaKategori . '" berhasil dihapus',
        ], 200);
    }
}
