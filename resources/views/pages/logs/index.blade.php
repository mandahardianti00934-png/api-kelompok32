@extends('layouts.master')

@section('title', 'Log Inspeksi & Otopsi AR — PMI Forensic Clock AR')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Log Inspeksi &amp; Otopsi AR</h1>
        <p class="text-secondary small mb-0">
            Data tersimpan otomatis dari <strong>Unity AR APK</strong>, <strong>Mobile Web Scanner</strong>, <strong>Workstation Dashboard</strong>, maupun REST API PWI 2.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/autopsy-logs') }}" target="_blank" class="btn btn-outline-info btn-sm">JSON /api/autopsy-logs</a>
        <a href="{{ route('autopsy-logs.create') }}" class="btn btn-primary btn-sm">+ Tambah Log Manual</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('autopsy-logs.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-secondary">Filter Kasus Forensik</label>
                <select name="forensic_case_id" class="form-select form-select-sm">
                    <option value="">Semua Kasus</option>
                    @foreach ($cases as $c)
                        <option value="{{ $c->id }}" @selected((string) request('forensic_case_id') === (string) $c->id)>
                            {{ $c->case_code }} — {{ $c->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-secondary">Filter Slot AR</label>
                <select name="slot" class="form-select form-select-sm">
                    <option value="">Semua Slot</option>
                    @foreach (['KEPALA', 'DADA', 'ABDOMEN', 'PELVIS', 'VERIFIKASI'] as $slot)
                        <option value="{{ $slot }}" @selected(request('slot') === $slot)>{{ $slot }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('autopsy-logs.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small text-secondary">
                        <th class="ps-3">Bukti (Base64)</th>
                        <th>Kasus (Relasi)</th>
                        <th>Slot &amp; Room</th>
                        <th>Sumber</th>
                        <th>Ringkasan Temuan</th>
                        <th>Suhu / PMI / Skor</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="ps-3">
                                @if ($log->evidence_base64)
                                    <img src="{{ $log->evidence_base64 }}" alt="Bukti" class="b64-thumb">
                                @else
                                    <div class="b64-thumb d-flex align-items-center justify-content-center small text-secondary font-mono">-</div>
                                @endif
                            </td>
                            <td>
                                @if ($log->forensicCase)
                                    <a href="{{ route('cases.show', $log->forensicCase->id) }}" class="text-decoration-none">
                                        <span class="badge text-bg-primary font-mono">{{ $log->forensicCase->case_code }}</span>
                                        <div class="small text-light mt-1">{{ $log->forensicCase->title }}</div>
                                    </a>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-info badge-slot">{{ $log->slot }}</span>
                                <div class="small font-mono text-secondary mt-1">{{ $log->room_code }}</div>
                            </td>
                            <td class="small">{{ $log->source }}</td>
                            <td class="small">{{ $log->finding_summary }}</td>
                            <td class="small font-mono">
                                {{ $log->measured_temp !== null ? $log->measured_temp . '°C' : '-' }} /
                                {{ $log->estimated_pmi !== null ? $log->estimated_pmi . 'j' : '-' }}
                                @if ($log->accuracy_score !== null)
                                    <div class="text-success fw-bold">Skor: {{ $log->accuracy_score }}</div>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('autopsy-logs.show', $log->id) }}" class="btn btn-outline-info btn-sm">Detail</a>
                                    <a href="{{ route('autopsy-logs.edit', $log->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                    <form action="{{ route('autopsy-logs.destroy', $log->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus log otopsi #{{ $log->id }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada log inspeksi AR.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($logs->hasPages())
        <div class="card-footer">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
