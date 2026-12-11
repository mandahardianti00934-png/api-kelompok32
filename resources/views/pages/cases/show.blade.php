@extends('layouts.master')

@section('title', 'Detail Kasus ' . $case->case_code . ' — PMI Forensic Clock AR')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge text-bg-primary font-mono">{{ $case->case_code }}</span>
        <h1 class="h3 fw-bold mt-1 mb-0">{{ $case->title }}</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/cases/' . $case->case_code) }}" target="_blank" class="btn btn-outline-info btn-sm">JSON API</a>
        <a href="{{ route('cases.edit', $case->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
        <a href="{{ route('cases.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Parameter Medis &amp; Relasi Kategori</div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-4">
                        <div class="small text-secondary">Kategori</div>
                        <div class="fw-semibold">{{ $case->category?->category_name ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="small text-secondary">PMI Sebenarnya</div>
                        <div class="fw-bold font-mono text-info">{{ $case->true_pmi_hours }} jam</div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="small text-secondary">Faktor Koreksi (CF)</div>
                        <div class="fw-bold font-mono">{{ $case->correction_factor }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-secondary">Suhu Ruang</div>
                        <div class="font-mono">{{ $case->ambient_temp }} °C</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-secondary">Suhu Rektal</div>
                        <div class="font-mono">{{ $case->rectal_temp }} °C</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-secondary">Berat Badan</div>
                        <div class="font-mono">{{ $case->body_weight }} kg</div>
                    </div>
                </div>
                <hr class="border-secondary-subtle">
                <div class="mb-3">
                    <div class="small text-secondary mb-1">Sebab Kematian</div>
                    <div class="fw-semibold">{{ $case->cause_of_death }}</div>
                </div>
                <div class="mb-3">
                    <div class="small text-secondary mb-1">Skenario TKP</div>
                    <p class="mb-0 text-light">{{ $case->scenario_desc }}</p>
                </div>
                @if ($case->forensic_note)
                    <div>
                        <div class="small text-secondary mb-1">Catatan Forensik</div>
                        <p class="mb-0 text-secondary">{{ $case->forensic_note }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Bukti Gambar Tersimpan sebagai Teks Base64</span>
                @if ($imageMeta['has_image'])
                    <span class="badge text-bg-success font-mono">{{ $imageMeta['approx_kb'] }} KB</span>
                @endif
            </div>
            <div class="card-body">
                @if ($case->image_base64)
                    <div class="text-center mb-3">
                        <img src="{{ $case->image_base64 }}" alt="{{ $case->title }}" class="b64-preview-box">
                    </div>
                    <div class="d-flex justify-content-between align-items-center small text-secondary mb-1">
                        <span class="font-mono">{{ $imageMeta['mime_type'] }} • {{ number_format($imageMeta['text_length']) }} karakter</span>
                        <button type="button" class="btn btn-outline-info btn-sm py-0 px-2" onclick="copyTextFromElement('show-case-b64', this)">
                            Salin Base64
                        </button>
                    </div>
                    <textarea id="show-case-b64" rows="5" class="form-control b64-code-area" readonly>{{ $case->image_base64 }}</textarea>
                @else
                    <div class="text-center text-secondary py-5">
                        Belum ada gambar Base64 pada kasus ini. Klik <strong>Edit</strong> untuk mengunggah gambar.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Relasi Eloquent: Log Inspeksi AR untuk {{ $case->case_code }} ({{ $case->autopsyLogs->count() }})</span>
        <a href="{{ route('autopsy-logs.create') }}" class="btn btn-primary btn-sm">+ Catat Log AR</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small text-secondary">
                        <th class="ps-3">Waktu</th>
                        <th>Room</th>
                        <th>Slot</th>
                        <th>Sumber</th>
                        <th>Ringkasan Temuan</th>
                        <th>PMI / Skor</th>
                        <th class="pe-3 text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($case->autopsyLogs as $log)
                        <tr>
                            <td class="ps-3 small font-mono text-secondary">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="font-mono small">{{ $log->room_code }}</td>
                            <td><span class="badge text-bg-info badge-slot">{{ $log->slot }}</span></td>
                            <td class="small">{{ $log->source }}</td>
                            <td class="small">{{ $log->finding_summary }}</td>
                            <td class="small font-mono">
                                {{ $log->estimated_pmi !== null ? $log->estimated_pmi . ' jam' : '-' }}
                                @if ($log->accuracy_score !== null)
                                    • <span class="text-success">{{ $log->accuracy_score }}/100</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <a href="{{ route('autopsy-logs.show', $log->id) }}" class="btn btn-outline-info btn-sm">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada log inspeksi AR untuk kasus ini. Coba scan dari Mobile AR / Unity APK!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
