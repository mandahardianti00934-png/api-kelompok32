<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AutopsyLogResource;
use App\Models\AutopsyLog;
use App\Models\ForensicCase;
use App\Support\Base64ImageHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class AutopsyLogApiController extends Controller
{
    /**
     * GET /api/autopsy-logs
     */
    public function index(Request $request): JsonResponse
    {
        $query = AutopsyLog::with('forensicCase')->latest();

        if ($request->filled('forensic_case_id')) {
            $query->where('forensic_case_id', $request->input('forensic_case_id'));
        }

        if ($request->filled('room_code')) {
            $query->where('room_code', strtoupper((string) $request->input('room_code')));
        }

        if ($request->filled('slot')) {
            $query->where('slot', strtoupper((string) $request->input('slot')));
        }

        $logs = $query->limit(100)->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar log inspeksi & otopsi AR berhasil diambil',
            'total_data' => $logs->count(),
            'data'       => AutopsyLogResource::collection($logs),
        ], 200);
    }

    /**
     * POST /api/autopsy-logs
     * Mendukung pengiriman dari Unity AR APK, Mobile Web, Web Dashboard, maupun REST client.
     */
    public function store(Request $request): JsonResponse
    {
        $resolvedCaseId = $request->input('forensic_case_id');

        if (!$resolvedCaseId && $request->filled('case_code')) {
            $found = ForensicCase::where('case_code', strtoupper((string) $request->input('case_code')))->first();
            if ($found) {
                $resolvedCaseId = $found->id;
            }
        } elseif (!$resolvedCaseId && $request->filled('case_number')) {
            $code = 'CS-' . str_pad((string) intval($request->input('case_number')), 2, '0', STR_PAD_LEFT);
            $found = ForensicCase::where('case_code', $code)->first();
            if ($found) {
                $resolvedCaseId = $found->id;
            }
        }

        $input = $request->all();
        if ($resolvedCaseId) {
            $input['forensic_case_id'] = $resolvedCaseId;
        }
        if (isset($input['slot'])) {
            $input['slot'] = strtoupper(trim((string) $input['slot']));
        }
        if (isset($input['room_code'])) {
            $input['room_code'] = strtoupper(trim((string) $input['room_code']));
        }

        $validator = Validator::make($input, [
            'forensic_case_id' => 'required|exists:forensic_cases,id',
            'room_code'        => 'nullable|string|max:40',
            'slot'             => 'required|in:KEPALA,DADA,ABDOMEN,PELVIS,VERIFIKASI',
            'source'           => 'nullable|string|max:40',
            'finding_summary'  => 'required|string|min:3|max:255',
            'measured_temp'    => 'nullable|numeric|between:0,45',
            'estimated_pmi'    => 'nullable|numeric|between:0,120',
            'accuracy_score'   => 'nullable|integer|between:0,100',
            'evidence_image'   => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'evidence_base64'  => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi log otopsi AR gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        unset($data['evidence_image']);

        $data['room_code'] = $data['room_code'] ?? 'PMI-GLOBAL';
        $data['source'] = $data['source'] ?? 'Unity AR';

        try {
            if ($request->hasFile('evidence_image')) {
                $data['evidence_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('evidence_image'));
            } elseif ($request->filled('evidence_base64')) {
                $data['evidence_base64'] = Base64ImageHelper::normalizeBase64String($request->input('evidence_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi bukti gambar Base64 gagal',
                'errors'  => ['evidence_base64' => [$e->getMessage()]],
            ], 422);
        }

        $log = AutopsyLog::create($data);
        $log->load('forensicCase');

        return response()->json([
            'success' => true,
            'message' => 'Log inspeksi AR berhasil disimpan ke database',
            'data'    => new AutopsyLogResource($log),
        ], 201);
    }

    /**
     * GET /api/autopsy-logs/{id}
     */
    public function show($id): JsonResponse
    {
        $log = AutopsyLog::with('forensicCase')->find($id);

        if (!$log) {
            return response()->json([
                'success' => false,
                'message' => 'Log otopsi dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail log otopsi AR berhasil diambil',
            'data'    => new AutopsyLogResource($log),
        ], 200);
    }

    /**
     * PUT / PATCH /api/autopsy-logs/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $log = AutopsyLog::find($id);

        if (!$log) {
            return response()->json([
                'success' => false,
                'message' => 'Log otopsi dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $input = $request->all();
        if (isset($input['slot'])) {
            $input['slot'] = strtoupper(trim((string) $input['slot']));
        }
        if (isset($input['room_code'])) {
            $input['room_code'] = strtoupper(trim((string) $input['room_code']));
        }

        $validator = Validator::make($input, [
            'forensic_case_id' => 'sometimes|required|exists:forensic_cases,id',
            'room_code'        => 'sometimes|required|string|max:40',
            'slot'             => 'sometimes|required|in:KEPALA,DADA,ABDOMEN,PELVIS,VERIFIKASI',
            'source'           => 'sometimes|required|string|max:40',
            'finding_summary'  => 'sometimes|required|string|min:3|max:255',
            'measured_temp'    => 'nullable|numeric|between:0,45',
            'estimated_pmi'    => 'nullable|numeric|between:0,120',
            'accuracy_score'   => 'nullable|integer|between:0,100',
            'evidence_image'   => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'evidence_base64'  => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan log otopsi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        unset($data['evidence_image']);

        try {
            if ($request->hasFile('evidence_image')) {
                $data['evidence_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('evidence_image'));
            } elseif ($request->has('evidence_base64')) {
                $data['evidence_base64'] = Base64ImageHelper::normalizeBase64String($request->input('evidence_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi bukti gambar Base64 gagal',
                'errors'  => ['evidence_base64' => [$e->getMessage()]],
            ], 422);
        }

        $log->update($data);
        $log->load('forensicCase');

        return response()->json([
            'success' => true,
            'message' => 'Log otopsi AR berhasil diperbarui',
            'data'    => new AutopsyLogResource($log),
        ], 200);
    }

    /**
     * DELETE /api/autopsy-logs/{id}
     */
    public function destroy($id): JsonResponse
    {
        $log = AutopsyLog::find($id);

        if (!$log) {
            return response()->json([
                'success' => false,
                'message' => 'Log otopsi dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $log->delete();

        return response()->json([
            'success' => true,
            'message' => 'Log otopsi AR #' . $id . ' berhasil dihapus',
        ], 200);
    }
}
