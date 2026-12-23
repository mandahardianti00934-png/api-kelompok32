@extends('layouts.master')

@section('title', 'PMI Forensic Clock AR — Portal Web Produk AR & REST API PWI 2')

@section('content')
<div class="card mb-4 overflow-hidden">
    <div class="card-body p-4 p-lg-5" style="background: linear-gradient(135deg, rgba(10,132,255,0.15) 0%, rgba(15,23,42,0.92) 55%, rgba(16,185,129,0.08) 100%);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3 small font-mono"
                     style="background:rgba(10,132,255,0.14);border:1px solid rgba(10,132,255,0.35);color:#93c5fd;">
                    <span>LIVE LARAVEL 12 + MYSQL + REST API + BASE64</span>
                </div>
                <h1 class="display-6 fw-bold mb-3">PMI Forensic Clock AR</h1>
                <p class="text-secondary mb-4" style="max-width: 640px;">
                    Platform edukasi forensik berbasis <strong>Boardgame × Mobile Augmented Reality × Web Laravel MVC &amp; REST API</strong>.
                    Kelola kasus otopsi, konversi bukti gambar ke <strong>teks Base64</strong> di MySQL, dan pantau telemetri inspeksi AR secara langsung.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/cases') }}" class="btn btn-primary px-4">Kelola Kasus Forensik</a>
                    <a href="{{ url('/pmi/box-3d.html') }}" class="btn btn-outline-info px-4">Lihat Box &amp; Papan 3D</a>
                    <a href="{{ url('/api-docs') }}" class="btn btn-outline-info px-3">Studio Base64 &amp; API</a>
                    <a href="{{ url('/pmi/dashboard.html') }}" class="btn btn-outline-light px-3">Workstation Dashboard</a>
                    <a href="{{ url('/pmi/mobile.html') }}" class="btn btn-outline-secondary px-3">Mobile AR Scanner</a>
                    <a href="{{ url('/pmi/') }}" class="btn btn-outline-secondary px-3">Landing AR</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-3 rounded-3" style="background:rgba(6,11,20,0.72);border:1px solid rgba(148,163,184,0.16);">
                    <div class="small text-secondary font-mono mb-2">STATUS SISTEM KELOMPOK 32</div>
                    <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom border-secondary-subtle small">
                        <span class="text-nowrap">Database MySQL</span>
                        <span class="badge text-bg-success text-nowrap">Terhubung</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom border-secondary-subtle small">
                        <span class="text-nowrap">REST API CRUD</span>
                        <span class="badge text-bg-primary font-mono text-nowrap">/api/cases</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom border-secondary-subtle small">
                        <span class="text-nowrap">Encoder Base64</span>
                        <span class="badge text-bg-primary font-mono text-nowrap">/api/base64/encode</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2 pt-2 small">
                        <span class="text-nowrap">Integrasi AR Log</span>
                        <span class="badge text-bg-success font-mono text-nowrap">/api/autopsy-logs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="small text-secondary">Kasus Forensik AR</div>
            <div class="stat-value text-info font-mono">{{ $stats['total_cases'] }}</div>
            <div class="small text-secondary">{{ $stats['cases_with_b64'] }} punya gambar Base64</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="small text-secondary">Log Inspeksi AR</div>
            <div class="stat-value text-success font-mono">{{ $stats['total_logs'] }}</div>
            <div class="small text-secondary">Tercatat via API &amp; Web</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="small text-secondary">Katalog Produk</div>
            <div class="stat-value text-primary font-mono">{{ $stats['total_products'] }}</div>
            <div class="small text-secondary">Modul CRUD + Base64</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="small text-secondary">Kategori Relasi</div>
            <div class="stat-value text-warning font-mono">{{ $stats['total_categories'] }}</div>
            <div class="small text-secondary">Eloquent HasMany / BelongsTo</div>
        </div>
    </div>
</div>

<!-- Visual Showcase: Box & Papan Board Game 3D -->
<div class="card mb-4 overflow-hidden">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <span class="fw-bold">Visual Produk: Box Kemasan &amp; Papan Board Game 3D</span>
            <span class="badge text-bg-primary font-mono ms-2">30 × 30 × 5 cm • Interactive 3D</span>
        </div>
        <a href="{{ url('/pmi/box-3d.html') }}" target="_blank" class="btn btn-sm btn-outline-info">
            Buka Layar Penuh 3D ↗
        </a>
    </div>
    <div class="card-body">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <div class="rounded-3 overflow-hidden position-relative h-100"
                     style="min-height: 440px; background: #070b13; border: 1px solid rgba(56,189,248,0.28);">
                    <iframe
                        src="{{ url('/pmi/box-3d.html?embed=1') }}"
                        title="Model 3D Interaktif Box dan Papan Board Game PMI Forensic Clock AR"
                        style="width: 100%; height: 100%; min-height: 440px; border: 0; display: block;"
                        loading="lazy">
                    </iframe>
                </div>
            </div>
            <div class="col-lg-5 d-flex flex-column gap-3">
                <div class="p-2 rounded-3" style="background:#0b1324;border:1px solid rgba(148,163,184,0.16);">
                    <div class="d-flex justify-content-between align-items-center px-1 mb-2">
                        <span class="small fw-semibold text-light">Papan Utama Anatomi (Lipat 2 + 4 Slot AR)</span>
                        <span class="badge text-bg-info font-mono" style="font-size:0.68rem;">40,6 × 27,9 cm</span>
                    </div>
                    <img src="{{ url('/pmi/assets/box3d/board-main.jpg') }}"
                         alt="Papan Utama Blueprint Anatomi PMI Forensic Clock AR"
                         class="w-100 rounded-2"
                         style="height: 190px; object-fit: cover; cursor: zoom-in; border: 1px solid rgba(56,189,248,0.2);"
                         onclick="openVisualLightbox(this.src, 'Papan Utama Anatomi (Lipat 2 — 40,6 × 27,9 cm)')">
                </div>

                <div class="row g-3 flex-grow-1">
                    <div class="col-6">
                        <div class="p-2 rounded-3 h-100 d-flex flex-column" style="background:#0b1324;border:1px solid rgba(148,163,184,0.16);">
                            <div class="small fw-semibold text-light px-1 mb-2">Tutup Depan Box</div>
                            <img src="{{ url('/pmi/assets/box3d/top.jpg') }}"
                                 alt="Desain Tutup Depan Box PMI Forensic Clock AR"
                                 class="w-100 rounded-2 flex-grow-1"
                                 style="height: 165px; object-fit: cover; cursor: zoom-in; border: 1px solid rgba(56,189,248,0.2);"
                                 onclick="openVisualLightbox(this.src, 'Tutup Depan Box Rigid (30 × 30 × 5 cm)')">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-3 h-100 d-flex flex-column" style="background:#0b1324;border:1px solid rgba(148,163,184,0.16);">
                            <div class="small fw-semibold text-light px-1 mb-2">Belakang Box</div>
                            <img src="{{ url('/pmi/assets/box3d/bottom.jpg') }}"
                                 alt="Desain Bagian Belakang Box PMI Forensic Clock AR"
                                 class="w-100 rounded-2 flex-grow-1"
                                 style="height: 165px; object-fit: cover; cursor: zoom-in; border: 1px solid rgba(56,189,248,0.2);"
                                 onclick="openVisualLightbox(this.src, 'Bagian Belakang Box — Briefing & Informasi Permainan')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Modal untuk Perbesar Gambar Box & Papan -->
<div class="modal fade" id="visualLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:#0b1324;border:1px solid rgba(56,189,248,0.35);">
            <div class="modal-header border-secondary-subtle py-2 px-3">
                <h6 class="modal-title fw-semibold text-light" id="visualLightboxTitle">Preview Visual</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-2 text-center">
                <img id="visualLightboxImg" src="" alt="Preview" class="img-fluid rounded-2" style="max-height:78vh;">
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span>Kasus Forensik AR (Database MySQL)</span>
                <a href="{{ url('/cases') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse ($recentCases as $case)
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-between"
                                 style="background:#0b1324;border:1px solid rgba(148,163,184,0.14);">
                                <div>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        @if ($case->image_base64)
                                            <img src="{{ $case->image_base64 }}" alt="{{ $case->title }}" class="b64-thumb">
                                        @else
                                            <div class="b64-thumb d-flex align-items-center justify-content-center small text-secondary font-mono">
                                                {{ $case->case_code }}
                                            </div>
                                        @endif
                                        <div>
                                            <span class="badge text-bg-primary font-mono">{{ $case->case_code }}</span>
                                            <div class="fw-semibold mt-1">{{ $case->title }}</div>
                                        </div>
                                    </div>
                                    <div class="small text-secondary mb-2">
                                        Kategori: <span class="text-light">{{ $case->category?->category_name ?? '-' }}</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 small font-mono text-secondary mb-3">
                                        <span>T: {{ $case->ambient_temp }}°C</span>
                                        <span>•</span>
                                        <span>PMI: {{ $case->true_pmi_hours }} jam</span>
                                        <span>•</span>
                                        <span>{{ $case->autopsy_logs_count }} log</span>
                                    </div>
                                </div>
                                <a href="{{ route('cases.show', $case->id) }}" class="btn btn-sm btn-outline-info w-100">
                                    Detail &amp; Base64
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-secondary py-4">
                            Belum ada data kasus forensik.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span>Log Inspeksi AR Terbaru</span>
                <a href="{{ url('/autopsy-logs') }}" class="btn btn-sm btn-outline-success">Semua Log</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($recentLogs as $log)
                        <a href="{{ route('autopsy-logs.show', $log->id) }}"
                           class="list-group-item list-group-item-action bg-transparent text-light border-secondary-subtle px-3 py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge text-bg-info badge-slot">{{ $log->slot }}</span>
                                    <strong class="font-mono small">{{ $log->forensicCase?->case_code ?? '-' }}</strong>
                                </div>
                                <span class="small text-secondary font-mono">{{ $log->source }}</span>
                            </div>
                            <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($log->finding_summary, 88) }}</div>
                            <div class="d-flex justify-content-between mt-1 small font-mono text-secondary">
                                <span>Room: {{ $log->room_code }}</span>
                                <span>{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-secondary">Belum ada log inspeksi AR.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openVisualLightbox(src, title) {
        document.getElementById('visualLightboxImg').src = src;
        document.getElementById('visualLightboxTitle').textContent = title;
        const modal = new bootstrap.Modal(document.getElementById('visualLightboxModal'));
        modal.show();
    }
</script>
@endpush
