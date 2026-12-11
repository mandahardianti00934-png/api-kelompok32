@extends('layouts.master')

@section('title', 'Edit Log Otopsi #' . $log->id . ' — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Edit Log Otopsi #{{ $log->id }}</h1>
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
    <div class="card-header">Perbarui Log Inspeksi AR</div>
    <div class="card-body">
        <form action="{{ route('autopsy-logs.update', $log->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Kasus Forensik</label>
                    <select name="forensic_case_id" class="form-select" required>
                        @foreach ($cases as $c)
                            <option value="{{ $c->id }}" @selected((string) old('forensic_case_id', $log->forensic_case_id) === (string) $c->id)>
                                {{ $c->case_code }} — {{ $c->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Room Code</label>
                    <input type="text" name="room_code" class="form-control font-mono" value="{{ old('room_code', $log->room_code) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Slot</label>
                    <select name="slot" class="form-select" required>
                        @foreach (['KEPALA', 'DADA', 'ABDOMEN', 'PELVIS', 'VERIFIKASI'] as $slot)
                            <option value="{{ $slot }}" @selected(old('slot', $log->slot) === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sumber</label>
                    <input type="text" name="source" class="form-control" value="{{ old('source', $log->source) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Ringkasan Temuan</label>
                    <input type="text" name="finding_summary" class="form-control" value="{{ old('finding_summary', $log->finding_summary) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Suhu Terukur (°C)</label>
                    <input type="number" step="0.1" name="measured_temp" class="form-control font-mono" value="{{ old('measured_temp', $log->measured_temp) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estimasi PMI (Jam)</label>
                    <input type="number" step="0.1" name="estimated_pmi" class="form-control font-mono" value="{{ old('estimated_pmi', $log->estimated_pmi) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Skor Akurasi (0-100)</label>
                    <input type="number" min="0" max="100" name="accuracy_score" class="form-control font-mono" value="{{ old('accuracy_score', $log->accuracy_score) }}">
                </div>

                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#0b1324;border:1px solid rgba(10,132,255,0.28);">
                        <div class="fw-semibold mb-2 text-info">Foto Bukti Base64</div>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <input type="file" id="edit-log-image-file" name="evidence_image" accept="image/*" class="form-control form-control-sm mb-2">
                                <div id="edit-log-b64-meta" class="small text-info font-mono mb-2">
                                    {{ $log->evidence_base64 ? 'Bukti Base64 tersimpan (' . number_format(strlen($log->evidence_base64)) . ' karakter).' : 'Belum ada bukti gambar.' }}
                                </div>
                                <img id="edit-log-b64-preview" src="{{ $log->evidence_base64 ?? '' }}" alt="Preview"
                                     class="b64-preview-box {{ $log->evidence_base64 ? '' : 'd-none' }}">
                                @if ($log->evidence_base64)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_log_image">
                                        <label class="form-check-label small text-danger" for="remove_log_image">Hapus bukti gambar</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <textarea id="edit-log-b64-text" name="evidence_base64" rows="4" class="form-control b64-code-area" placeholder="Kosongkan jika tidak mengganti...">{{ old('evidence_base64') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Update Log</button>
                    <a href="{{ route('autopsy-logs.show', $log->id) }}" class="btn btn-outline-info">Detail</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    bindBase64FilePreview('edit-log-image-file', 'edit-log-b64-preview', 'edit-log-b64-text', 'edit-log-b64-meta');
</script>
@endpush
