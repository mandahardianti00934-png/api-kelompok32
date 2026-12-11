<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Support\Base64ImageHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class ProductApiController extends Controller
{
    /**
     * GET /api/products
     */
    public function index(): JsonResponse
    {
        $products = Product::with('category')->orderBy('id_product', 'desc')->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar data produk berhasil diambil',
            'total_data' => $products->count(),
            'data'       => ProductResource::collection($products),
        ], 200);
    }

    /**
     * POST /api/products
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name_product'  => 'required|min:4|max:50',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required|string',
            'id_category'   => 'required|exists:category_product,id_category',
            'image'         => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'image_base64'  => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data produk gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        unset($data['image']);

        try {
            if ($request->hasFile('image')) {
                $data['image_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('image'));
            } elseif ($request->filled('image_base64')) {
                $data['image_base64'] = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gambar Base64 gagal',
                'errors'  => ['image_base64' => [$e->getMessage()]],
            ], 422);
        }

        $product = Product::create($data);
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil ditambahkan',
            'data'    => new ProductResource($product),
        ], 201);
    }

    /**
     * GET /api/products/{id}
     */
    public function show($id): JsonResponse
    {
        $product = Product::with('category')->find($id);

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
            'data'    => new ProductResource($product),
        ], 200);
    }

    /**
     * PUT / PATCH /api/products/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name_product'  => 'sometimes|required|min:4|max:50',
            'stock_product' => 'sometimes|required|integer|min:0',
            'price_product' => 'sometimes|required|integer|min:0',
            'desc_product'  => 'sometimes|required|string',
            'id_category'   => 'sometimes|required|exists:category_product,id_category',
            'image'         => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'image_base64'  => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan data produk gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        unset($data['image']);

        try {
            if ($request->hasFile('image')) {
                $data['image_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('image'));
            } elseif ($request->has('image_base64')) {
                $data['image_base64'] = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gambar Base64 gagal',
                'errors'  => ['image_base64' => [$e->getMessage()]],
            ], 422);
        }

        $product->update($data);
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diperbarui',
            'data'    => new ProductResource($product),
        ], 200);
    }

    /**
     * DELETE /api/products/{id}
     */
    public function destroy($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $nama = $product->name_product;
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk "' . $nama . '" berhasil dihapus',
        ], 200);
    }
}
