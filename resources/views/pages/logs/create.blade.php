@extends('layouts.master')

@section('title', 'Tambah Log Otopsi AR — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Catat Log Inspeksi / Otopsi AR</h1>
    <a href="{{ route('autopsy-logs.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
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
    <div class="card-header">Form Log Otopsi + Foto Bukti Base64</div>
    <div class="card-body">
        <form action="{{ route('autopsy-logs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Kasus Forensik (Relasi FK)</label>
                    <select name="forensic_case_id" class="form-select" required>
                        <option value="">-- Pilih Kasus --</option>
                        @foreach ($cases as $c)
                            <option value="{{ $c->id }}" @selected((string) old('forensic_case_id') === (string) $c->id)>
                                {{ $c->case_code }} — {{ $c->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Room Code</label>
                    <input type="text" name="room_code" class="form-control font-mono" value="{{ old('room_code', 'PMI-GLOBAL') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Slot Inspeksi</label>
                    <select name="slot" class="form-select" required>
                        @foreach (['KEPALA', 'DADA', 'ABDOMEN', 'PELVIS', 'VERIFIKASI'] as $slot)
                            <option value="{{ $slot }}" @selected(old('slot') === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sumber Perangkat</label>
                    <input type="text" name="source" class="form-control" value="{{ old('source', 'Web Portal') }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Ringkasan Temuan Otopsi</label>
                    <input type="text" name="finding_summary" class="form-control" value="{{ old('finding_summary') }}"
                           placeholder="Contoh: Suhu rektal terukur 31.5°C, lebam memudar saat ditekan" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Suhu Terukur (°C, Opsional)</label>
                    <input type="number" step="0.1" name="measured_temp" class="form-control font-mono" value="{{ old('measured_temp') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estimasi PMI (Jam, Opsional)</label>
                    <input type="number" step="0.1" name="estimated_pmi" class="form-control font-mono" value="{{ old('estimated_pmi') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Skor Akurasi (0-100, Opsional)</label>
                    <input type="number" min="0" max="100" name="accuracy_score" class="form-control font-mono" value="{{ old('accuracy_score') }}">
                </div>

                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#0b1324;border:1px solid rgba(10,132,255,0.28);">
                        <div class="fw-semibold mb-1 text-info">Foto Bukti Otopsi → Teks Base64</div>
                        <div class="row g-3 align-items-start mt-1">
                            <div class="col-md-5">
                                <input type="file" id="log-image-file" name="evidence_image" accept="image/*" class="form-control form-control-sm mb-2">
                                <div id="log-b64-meta" class="small text-info font-mono mb-2">Opsional: pilih foto bukti untuk dikonversi ke Base64.</div>
                                <img id="log-b64-preview" src="" alt="Preview" class="b64-preview-box d-none">
                            </div>
                            <div class="col-md-7">
                                <textarea id="log-b64-text" name="evidence_base64" rows="4" class="form-control b64-code-area" placeholder="data:image/png;base64,...">{{ old('evidence_base64') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Simpan Log</button>
                    <a href="{{ route('autopsy-logs.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    bindBase64FilePreview('log-image-file', 'log-b64-preview', 'log-b64-text', 'log-b64-meta');
</script>
@endpush
