<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\Base64ImageHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class Base64ApiController extends Controller
{
    /**
     * POST /api/base64/encode
     * Mengubah file gambar yang di-upload menjadi string teks Base64.
     */
    public function encode(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
        ], [
            'image.required' => 'File gambar wajib diunggah.',
            'image.image'    => 'File harus berupa gambar yang valid.',
            'image.mimes'    => 'Format gambar harus JPG, PNG, WEBP, atau GIF.',
            'image.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi konversi gambar ke Base64 gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $file = $request->file('image');
            $dataUri = Base64ImageHelper::encodeUploadedFile($file);
            $meta = Base64ImageHelper::inspect($dataUri);
            $parts = explode(';base64,', $dataUri, 2);

            return response()->json([
                'success' => true,
                'message' => 'Gambar berhasil dikonversi menjadi teks Base64',
                'data'    => [
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type'     => $meta['mime_type'],
                    'text_length'   => $meta['text_length'],
                    'approx_kb'     => $meta['approx_kb'],
                    'image_base64'  => $dataUri,
                    'raw_base64'    => $parts[1] ?? '',
                ],
            ], 200);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * POST /api/base64/inspect
     * Memvalidasi teks Base64 dan mengembalikan Data URI + metadata gambar.
     */
    public function inspect(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image_base64' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Teks Base64 wajib diisi',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $normalized = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            $meta = Base64ImageHelper::inspect($normalized);

            return response()->json([
                'success' => true,
                'message' => 'Teks Base64 valid dan siap dirender sebagai gambar',
                'data'    => [
                    'mime_type'    => $meta['mime_type'],
                    'text_length'  => $meta['text_length'],
                    'approx_kb'    => $meta['approx_kb'],
                    'image_base64' => $normalized,
                ],
            ], 200);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors'  => ['image_base64' => [$e->getMessage()]],
            ], 422);
        }
    }
}
