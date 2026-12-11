@extends('layouts.master')

@section('title', 'Edit Kasus ' . $case->case_code . ' — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Edit Kasus {{ $case->case_code }}</h1>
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
    <div class="card-header">Perbarui Data Kasus &amp; Gambar Base64</div>
    <div class="card-body">
        <form action="{{ route('cases.update', $case->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kode Kasus</label>
                    <input type="text" name="case_code" class="form-control font-mono" value="{{ old('case_code', $case->case_code) }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Judul Kasus</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $case->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Forensik</label>
                    <select name="id_category" class="form-select" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id_category }}" @selected((string) old('id_category', $case->id_category) === (string) $cat->id_category)>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Suhu Ruang (°C)</label>
                    <input type="number" step="0.1" name="ambient_temp" class="form-control font-mono" value="{{ old('ambient_temp', $case->ambient_temp) }}" required>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Berat Badan (kg)</label>
                    <input type="number" step="0.1" name="body_weight" class="form-control font-mono" value="{{ old('body_weight', $case->body_weight) }}" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label">Suhu Rektal (°C)</label>
                    <input type="number" step="0.1" name="rectal_temp" class="form-control font-mono" value="{{ old('rectal_temp', $case->rectal_temp) }}" required>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Faktor Koreksi</label>
                    <input type="number" step="0.1" name="correction_factor" class="form-control font-mono" value="{{ old('correction_factor', $case->correction_factor) }}" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">PMI Kunci (Jam)</label>
                    <input type="number" step="0.1" name="true_pmi_hours" class="form-control font-mono" value="{{ old('true_pmi_hours', $case->true_pmi_hours) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Sebab Kematian</label>
                    <input type="text" name="cause_of_death" class="form-control" value="{{ old('cause_of_death', $case->cause_of_death) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Narasi Skenario TKP</label>
                    <textarea name="scenario_desc" rows="3" class="form-control" required>{{ old('scenario_desc', $case->scenario_desc) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catatan Klinis Forensik</label>
                    <textarea name="forensic_note" rows="3" class="form-control">{{ old('forensic_note', $case->forensic_note) }}</textarea>
                </div>

                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#0b1324;border:1px solid rgba(10,132,255,0.28);">
                        <div class="fw-semibold mb-2 text-info">Gambar Bukti Base64</div>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <label class="form-label small">Ganti File Gambar (Opsional)</label>
                                <input type="file" id="edit-case-image-file" name="image" accept="image/*" class="form-control form-control-sm mb-2">
                                <div id="edit-case-b64-meta" class="small text-info font-mono mb-2">
                                    {{ $case->image_base64 ? 'Gambar Base64 saat ini tersimpan (' . number_format(strlen($case->image_base64)) . ' karakter).' : 'Belum ada gambar.' }}
                                </div>
                                <img id="edit-case-b64-preview"
                                     src="{{ $case->image_base64 ?? '' }}"
                                     alt="Preview"
                                     class="b64-preview-box {{ $case->image_base64 ? '' : 'd-none' }}">
                                @if ($case->image_base64)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                        <label class="form-check-label small text-danger" for="remove_image">Hapus gambar Base64 saat ini</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small">Teks Base64 Baru (Kosongkan jika tidak mengubah)</label>
                                <textarea id="edit-case-b64-text" name="image_base64" rows="5" class="form-control b64-code-area" placeholder="Otomatis terisi saat memilih file baru...">{{ old('image_base64') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Update Kasus</button>
                    <a href="{{ route('cases.show', $case->id) }}" class="btn btn-outline-info">Lihat Detail</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    bindBase64FilePreview('edit-case-image-file', 'edit-case-b64-preview', 'edit-case-b64-text', 'edit-case-b64-meta');
</script>
@endpush
