<?php

namespace App\Http\Controllers;

use App\Models\AutopsyLog;
use App\Models\ForensicCase;
use App\Support\Base64ImageHelper;
use Illuminate\Http\Request;
use InvalidArgumentException;

class AutopsyLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AutopsyLog::with('forensicCase')->latest();

        if ($request->filled('forensic_case_id')) {
            $query->where('forensic_case_id', $request->input('forensic_case_id'));
        }

        if ($request->filled('slot')) {
            $query->where('slot', strtoupper((string) $request->input('slot')));
        }

        $logs = $query->paginate(12)->withQueryString();
        $cases = ForensicCase::orderBy('case_code', 'asc')->get();

        return view('pages.logs.index', compact('logs', 'cases'));
    }

    public function create()
    {
        $cases = ForensicCase::orderBy('case_code', 'asc')->get();

        return view('pages.logs.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'forensic_case_id' => 'required|exists:forensic_cases,id',
            'room_code'        => 'required|string|max:40',
            'slot'             => 'required|in:KEPALA,DADA,ABDOMEN,PELVIS,VERIFIKASI',
            'source'           => 'required|string|max:40',
            'finding_summary'  => 'required|string|min:3|max:255',
            'measured_temp'    => 'nullable|numeric|between:0,45',
            'estimated_pmi'    => 'nullable|numeric|between:0,120',
            'accuracy_score'   => 'nullable|integer|between:0,100',
            'evidence_image'   => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'evidence_base64'  => 'nullable|string',
        ]);

        unset($validated['evidence_image']);
        $validated['room_code'] = strtoupper(trim($validated['room_code']));

        try {
            if ($request->hasFile('evidence_image')) {
                $validated['evidence_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('evidence_image'));
            } elseif ($request->filled('evidence_base64')) {
                $validated['evidence_base64'] = Base64ImageHelper::normalizeBase64String($request->input('evidence_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['evidence_image' => $e->getMessage()]);
        }

        AutopsyLog::create($validated);

        return redirect()->route('autopsy-logs.index')
            ->with('success', 'Log inspeksi otopsi AR berhasil ditambahkan ke MySQL.');
    }

    public function show($id)
    {
        $log = AutopsyLog::with('forensicCase.category')->findOrFail($id);
        $evidenceMeta = Base64ImageHelper::inspect($log->evidence_base64);

        return view('pages.logs.show', compact('log', 'evidenceMeta'));
    }

    public function edit($id)
    {
        $log = AutopsyLog::findOrFail($id);
        $cases = ForensicCase::orderBy('case_code', 'asc')->get();

        return view('pages.logs.edit', compact('log', 'cases'));
    }

    public function update(Request $request, $id)
    {
        $log = AutopsyLog::findOrFail($id);

        $validated = $request->validate([
            'forensic_case_id' => 'required|exists:forensic_cases,id',
            'room_code'        => 'required|string|max:40',
            'slot'             => 'required|in:KEPALA,DADA,ABDOMEN,PELVIS,VERIFIKASI',
            'source'           => 'required|string|max:40',
            'finding_summary'  => 'required|string|min:3|max:255',
            'measured_temp'    => 'nullable|numeric|between:0,45',
            'estimated_pmi'    => 'nullable|numeric|between:0,120',
            'accuracy_score'   => 'nullable|integer|between:0,100',
            'evidence_image'   => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
            'evidence_base64'  => 'nullable|string',
            'remove_image'     => 'nullable|boolean',
        ]);

        unset($validated['evidence_image'], $validated['remove_image']);
        $validated['room_code'] = strtoupper(trim($validated['room_code']));

        try {
            if ($request->boolean('remove_image')) {
                $validated['evidence_base64'] = null;
            } elseif ($request->hasFile('evidence_image')) {
                $validated['evidence_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('evidence_image'));
            } elseif ($request->filled('evidence_base64')) {
                $validated['evidence_base64'] = Base64ImageHelper::normalizeBase64String($request->input('evidence_base64'));
            } else {
                unset($validated['evidence_base64']);
            }
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['evidence_image' => $e->getMessage()]);
        }

        $log->update($validated);

        return redirect()->route('autopsy-logs.index')
            ->with('success', 'Log inspeksi AR #' . $log->id . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $log = AutopsyLog::findOrFail($id);
        $log->delete();

        return redirect()->route('autopsy-logs.index')
            ->with('success', 'Log inspeksi AR #' . $id . ' berhasil dihapus.');
    }
}
