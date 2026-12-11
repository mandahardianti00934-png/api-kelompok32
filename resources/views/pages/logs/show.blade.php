@extends('layouts.master')

@section('title', 'Detail Log Otopsi #' . $log->id . ' — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge text-bg-info badge-slot">{{ $log->slot }}</span>
        <h1 class="h3 fw-bold mt-1 mb-0">Log Inspeksi AR #{{ $log->id }}</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/autopsy-logs/' . $log->id) }}" target="_blank" class="btn btn-outline-info btn-sm">JSON API</a>
        <a href="{{ route('autopsy-logs.edit', $log->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
        <a href="{{ route('autopsy-logs.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Informasi Telemetri &amp; Relasi Kasus</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-secondary">Kasus Forensik</dt>
                    <dd class="col-7">
                        @if ($log->forensicCase)
                            <a href="{{ route('cases.show', $log->forensicCase->id) }}" class="text-info text-decoration-none fw-semibold">
                                {{ $log->forensicCase->case_code }} — {{ $log->forensicCase->title }}
                            </a>
                        @else
                            -
                        @endif
                    </dd>
                    <dt class="col-5 text-secondary">Kategori Kasus</dt>
                    <dd class="col-7">{{ $log->forensicCase?->category?->category_name ?? '-' }}</dd>
                    <dt class="col-5 text-secondary">Room Code</dt>
                    <dd class="col-7 font-mono">{{ $log->room_code }}</dd>
                    <dt class="col-5 text-secondary">Sumber Perangkat</dt>
                    <dd class="col-7">{{ $log->source }}</dd>
                    <dt class="col-5 text-secondary">Suhu Terukur</dt>
                    <dd class="col-7 font-mono">{{ $log->measured_temp !== null ? $log->measured_temp . ' °C' : '-' }}</dd>
                    <dt class="col-5 text-secondary">Estimasi PMI</dt>
                    <dd class="col-7 font-mono">{{ $log->estimated_pmi !== null ? $log->estimated_pmi . ' jam' : '-' }}</dd>
                    <dt class="col-5 text-secondary">Skor Akurasi</dt>
                    <dd class="col-7 font-mono fw-bold text-success">{{ $log->accuracy_score !== null ? $log->accuracy_score . ' / 100' : '-' }}</dd>
                    <dt class="col-5 text-secondary">Ringkasan Temuan</dt>
                    <dd class="col-7">{{ $log->finding_summary }}</dd>
                    <dt class="col-5 text-secondary">Dicatat Pada</dt>
                    <dd class="col-7 font-mono small">{{ $log->created_at?->format('d/m/Y H:i:s') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Bukti Foto Base64</span>
                @if ($evidenceMeta['has_image'])
                    <span class="badge text-bg-success font-mono">{{ $evidenceMeta['approx_kb'] }} KB</span>
                @endif
            </div>
            <div class="card-body">
                @if ($log->evidence_base64)
                    <div class="text-center mb-3">
                        <img src="{{ $log->evidence_base64 }}" alt="Bukti AR" class="b64-preview-box">
                    </div>
                    <div class="d-flex justify-content-between align-items-center small text-secondary mb-1">
                        <span class="font-mono">{{ $evidenceMeta['mime_type'] }} • {{ number_format($evidenceMeta['text_length']) }} karakter</span>
                        <button type="button" class="btn btn-outline-info btn-sm py-0 px-2" onclick="copyTextFromElement('show-log-b64', this)">
                            Salin Base64
                        </button>
                    </div>
                    <textarea id="show-log-b64" rows="5" class="form-control b64-code-area" readonly>{{ $log->evidence_base64 }}</textarea>
                @else
                    <div class="text-center text-secondary py-5">Tidak ada lampiran bukti gambar Base64 pada log ini.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
