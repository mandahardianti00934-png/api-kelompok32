<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ForensicCaseResource;
use App\Models\ForensicCase;
use App\Support\Base64ImageHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class ForensicCaseApiController extends Controller
{
    /**
     * GET /api/cases
     */
    public function index(Request $request): JsonResponse
    {
        $query = ForensicCase::with('category')->withCount('autopsyLogs');

        if ($request->filled('category_id')) {
            $query->where('id_category', $request->input('category_id'));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('case_code', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('cause_of_death', 'like', "%{$q}%");
            });
        }

        $cases = $query->orderBy('case_code', 'asc')->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar kasus forensik PMI AR berhasil diambil',
            'total_data' => $cases->count(),
            'data'       => ForensicCaseResource::collection($cases),
        ], 200);
    }

    /**
     * POST /api/cases
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'case_code'         => 'required|string|min:3|max:20|unique:forensic_cases,case_code',
            'title'             => 'required|string|min:4|max:120',
            'id_category'       => 'required|exists:category_product,id_category',
            'ambient_temp'      => 'required|numeric|between:-10,60',
            'body_weight'       => 'required|numeric|between:10,250',
            'rectal_temp'       => 'required|numeric|between:0,45',
            'correction_factor' => 'required|numeric|between:0.2,3.0',
            'true_pmi_hours'    => 'required|numeric|between:0,120',
            'cause_of_death'    => 'required|string|min:3|max:150',
            'scenario_desc'     => 'required|string|min:10',
            'forensic_note'     => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'image_base64'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data kasus forensik gagal',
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

        $case = ForensicCase::create($data);
        $case->load(['category', 'autopsyLogs']);
        $case->loadCount('autopsyLogs');

        return response()->json([
            'success' => true,
            'message' => 'Kasus forensik berhasil ditambahkan',
            'data'    => new ForensicCaseResource($case),
        ], 201);
    }

    /**
     * GET /api/cases/{id}
     * Mendukung pencarian berdasarkan ID numerik atau case_code (misal CS-01).
     */
    public function show($id): JsonResponse
    {
        $case = is_numeric($id)
            ? ForensicCase::with(['category', 'autopsyLogs' => fn ($q) => $q->latest()])->withCount('autopsyLogs')->find($id)
            : ForensicCase::with(['category', 'autopsyLogs' => fn ($q) => $q->latest()])->withCount('autopsyLogs')->where('case_code', strtoupper((string) $id))->first();

        if (!$case) {
            return response()->json([
                'success' => false,
                'message' => 'Kasus forensik dengan identifier ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kasus forensik berhasil diambil',
            'data'    => new ForensicCaseResource($case),
        ], 200);
    }

    /**
     * PUT / PATCH /api/cases/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $case = ForensicCase::find($id);

        if (!$case) {
            return response()->json([
                'success' => false,
                'message' => 'Kasus forensik dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'case_code'         => 'sometimes|required|string|min:3|max:20|unique:forensic_cases,case_code,' . $case->id,
            'title'             => 'sometimes|required|string|min:4|max:120',
            'id_category'       => 'sometimes|required|exists:category_product,id_category',
            'ambient_temp'      => 'sometimes|required|numeric|between:-10,60',
            'body_weight'       => 'sometimes|required|numeric|between:10,250',
            'rectal_temp'       => 'sometimes|required|numeric|between:0,45',
            'correction_factor' => 'sometimes|required|numeric|between:0.2,3.0',
            'true_pmi_hours'    => 'sometimes|required|numeric|between:0,120',
            'cause_of_death'    => 'sometimes|required|string|min:3|max:150',
            'scenario_desc'     => 'sometimes|required|string|min:10',
            'forensic_note'     => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'image_base64'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan kasus forensik gagal',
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

        $case->update($data);
        $case->load(['category', 'autopsyLogs']);
        $case->loadCount('autopsyLogs');

        return response()->json([
            'success' => true,
            'message' => 'Kasus forensik berhasil diperbarui',
            'data'    => new ForensicCaseResource($case),
        ], 200);
    }

    /**
     * DELETE /api/cases/{id}
     */
    public function destroy($id): JsonResponse
    {
        $case = ForensicCase::find($id);

        if (!$case) {
            return response()->json([
                'success' => false,
                'message' => 'Kasus forensik dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $label = $case->case_code . ' - ' . $case->title;
        $case->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kasus forensik "' . $label . '" berhasil dihapus',
        ], 200);
    }
}
