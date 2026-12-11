@extends('layouts.master')

@section('title', 'Tambah Kasus Forensik AR — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Tambah Kasus Forensik AR</h1>
    <a href="{{ route('cases.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header">Form Kasus Baru + Konversi Gambar ke Base64</div>
    <div class="card-body">
        <form action="{{ route('cases.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kode Kasus</label>
                    <input type="text" name="case_code" class="form-control font-mono" value="{{ old('case_code') }}" placeholder="CS-08" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Judul Kasus</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Kamar Hotel (AC 19°C)" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Forensik (Relasi)</label>
                    <select name="id_category" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id_category }}" @selected((string) old('id_category') === (string) $cat->id_category)>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Suhu Ruang (°C)</label>
                    <input type="number" step="0.1" name="ambient_temp" class="form-control font-mono" value="{{ old('ambient_temp', 22.0) }}" required>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Berat Badan (kg)</label>
                    <input type="number" step="0.1" name="body_weight" class="form-control font-mono" value="{{ old('body_weight', 65.0) }}" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Suhu Rektal (°C)</label>
                    <input type="number" step="0.1" name="rectal_temp" class="form-control font-mono" value="{{ old('rectal_temp', 30.5) }}" required>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Faktor Koreksi</label>
                    <input type="number" step="0.1" name="correction_factor" class="form-control font-mono" value="{{ old('correction_factor', 1.0) }}" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">PMI Kunci (Jam)</label>
                    <input type="number" step="0.1" name="true_pmi_hours" class="form-control font-mono" value="{{ old('true_pmi_hours', 6.0) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Sebab Kematian</label>
                    <input type="text" name="cause_of_death" class="form-control" value="{{ old('cause_of_death') }}" placeholder="Contoh: Hipotermia / Asfiksia Mekanik" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Narasi Skenario TKP</label>
                    <textarea name="scenario_desc" rows="3" class="form-control" required>{{ old('scenario_desc') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catatan Klinis Forensik (Opsional)</label>
                    <textarea name="forensic_note" rows="3" class="form-control">{{ old('forensic_note') }}</textarea>
                </div>

                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#0b1324;border:1px solid rgba(10,132,255,0.28);">
                        <div class="fw-semibold mb-1 text-info">Konversi Gambar Bukti ke Base64 (Gambar → Text)</div>
                        <p class="small text-secondary mb-3">
                            Unggah file gambar (JPG/PNG/WEBP, maks 2 MB). Sistem akan mengubah gambar menjadi teks Base64 di client &amp; server PHP lalu menyimpannya di kolom <code>image_base64</code> MySQL.
                        </p>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <label class="form-label small">Upload File Gambar</label>
                                <input type="file" id="case-image-file" name="image" accept="image/*" class="form-control form-control-sm mb-2">
                                <div id="case-b64-meta" class="small text-info font-mono mb-2">Belum ada gambar dipilih.</div>
                                <img id="case-b64-preview" src="" alt="Preview Base64" class="b64-preview-box d-none">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small">Hasil / Input Teks Base64 (Otomatis Terisi)</label>
                                <textarea id="case-b64-text" name="image_base64" rows="5" class="form-control b64-code-area" placeholder="data:image/png;base64,...">{{ old('image_base64') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Simpan Kasus ke MySQL</button>
                    <a href="{{ route('cases.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    bindBase64FilePreview('case-image-file', 'case-b64-preview', 'case-b64-text', 'case-b64-meta');
</script>
@endpush
