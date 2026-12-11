<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ForensicCase;
use App\Support\Base64ImageHelper;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ForensicCaseController extends Controller
{
    public function index(Request $request)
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

        $cases = $query->orderBy('case_code', 'asc')->paginate(10)->withQueryString();
        $categories = Category::orderBy('category_name', 'asc')->get();

        return view('pages.cases.index', compact('cases', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('category_name', 'asc')->get();

        return view('pages.cases.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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
        ], [
            'case_code.required' => 'Kode kasus wajib diisi (contoh: CS-08).',
            'case_code.unique'   => 'Kode kasus sudah terdaftar.',
            'title.required'     => 'Judul kasus wajib diisi.',
            'id_category.exists' => 'Kategori forensik tidak valid.',
            'image.image'        => 'File yang diunggah harus berupa gambar.',
            'image.max'          => 'Ukuran gambar maksimal 2 MB.',
        ]);

        unset($validated['image']);
        $validated['case_code'] = strtoupper(trim($validated['case_code']));

        try {
            if ($request->hasFile('image')) {
                $validated['image_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('image'));
            } elseif ($request->filled('image_base64')) {
                $validated['image_base64'] = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            }
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        ForensicCase::create($validated);

        return redirect()->route('cases.index')
            ->with('success', 'Kasus forensik "' . $validated['case_code'] . '" berhasil disimpan (termasuk teks Base64 gambar).');
    }

    public function show($id)
    {
        $case = ForensicCase::with(['category', 'autopsyLogs' => fn ($q) => $q->latest()])->findOrFail($id);
        $imageMeta = Base64ImageHelper::inspect($case->image_base64);

        return view('pages.cases.show', compact('case', 'imageMeta'));
    }

    public function edit($id)
    {
        $case = ForensicCase::findOrFail($id);
        $categories = Category::orderBy('category_name', 'asc')->get();

        return view('pages.cases.edit', compact('case', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $case = ForensicCase::findOrFail($id);

        $validated = $request->validate([
            'case_code'         => 'required|string|min:3|max:20|unique:forensic_cases,case_code,' . $case->id,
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
            'remove_image'      => 'nullable|boolean',
        ]);

        unset($validated['image'], $validated['remove_image']);
        $validated['case_code'] = strtoupper(trim($validated['case_code']));

        try {
            if ($request->boolean('remove_image')) {
                $validated['image_base64'] = null;
            } elseif ($request->hasFile('image')) {
                $validated['image_base64'] = Base64ImageHelper::encodeUploadedFile($request->file('image'));
            } elseif ($request->filled('image_base64')) {
                $validated['image_base64'] = Base64ImageHelper::normalizeBase64String($request->input('image_base64'));
            } else {
                unset($validated['image_base64']);
            }
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        $case->update($validated);

        return redirect()->route('cases.index')
            ->with('success', 'Kasus forensik "' . $case->case_code . '" berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $case = ForensicCase::findOrFail($id);
        $code = $case->case_code;
        $case->delete();

        return redirect()->route('cases.index')
            ->with('success', 'Kasus forensik "' . $code . '" berhasil dihapus.');
    }
}
