@extends('layouts.master')

@section('title', 'Daftar Kasus Forensik AR — PMI Forensic Clock AR')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Kasus Forensik AR (Database MySQL)</h1>
        <p class="text-secondary small mb-0">
            Kelola kasus boardgame &amp; AR beserta gambar bukti yang dikonversi otomatis ke <strong>teks Base64</strong>.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/cases') }}" target="_blank" class="btn btn-outline-info btn-sm">JSON /api/cases</a>
        <a href="{{ route('cases.create') }}" class="btn btn-primary btn-sm">+ Tambah Kasus Baru</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('cases.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-secondary">Cari Kode / Judul / Sebab Kematian</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Contoh: CS-01 atau Tenggelam...">
            </div>
            <div class="col-md-4">
                <label class="form-label small text-secondary">Filter Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id_category }}" @selected((string) request('category_id') === (string) $cat->id_category)>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('cases.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                        <th class="ps-3">Gambar (Base64)</th>
                        <th>Kode &amp; Kasus</th>
                        <th>Kategori (Relasi)</th>
                        <th>Parameter TKP</th>
                        <th>PMI Kunci</th>
                        <th>Log AR</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cases as $case)
                        <tr>
                            <td class="ps-3">
                                @if ($case->image_base64)
                                    <img src="{{ $case->image_base64 }}" alt="{{ $case->title }}" class="b64-thumb">
                                @else
                                    <div class="b64-thumb d-flex align-items-center justify-content-center small text-secondary font-mono">
                                        N/A
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-primary font-mono">{{ $case->case_code }}</span>
                                <div class="fw-semibold mt-1">{{ $case->title }}</div>
                                <div class="small text-secondary">{{ $case->cause_of_death }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-secondary">{{ $case->category?->category_name ?? '-' }}</span>
                            </td>
                            <td class="small font-mono">
                                T<sub>amb</sub>: {{ $case->ambient_temp }}°C<br>
                                T<sub>rek</sub>: {{ $case->rectal_temp }}°C • BB: {{ $case->body_weight }}kg • CF: {{ $case->correction_factor }}
                            </td>
                            <td class="font-mono fw-bold text-info">
                                {{ $case->true_pmi_hours }} jam
                            </td>
                            <td>
                                <span class="badge text-bg-success font-mono">{{ $case->autopsy_logs_count }} log</span>
                            </td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('cases.show', $case->id) }}" class="btn btn-outline-info btn-sm">Detail</a>
                                    <a href="{{ route('cases.edit', $case->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                    <form action="{{ route('cases.destroy', $case->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus kasus {{ $case->case_code }} beserta seluruh log AR terkait?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada data kasus forensik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($cases->hasPages())
        <div class="card-footer">
            {{ $cases->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
