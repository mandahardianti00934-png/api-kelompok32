@extends('layouts.master')

@section('title', 'Daftar Kategori — PMI Forensic Clock AR')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar Kategori &amp; Relasi Eloquent</h1>
        <p class="text-secondary small mb-0">Satu kategori terhubung (One-to-Many) ke <code>products</code> dan <code>forensic_cases</code>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/categories') }}" target="_blank" class="btn btn-outline-info btn-sm">JSON /api/categories</a>
        <a href="{{ url('/category/create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small text-secondary">
                        <th class="ps-3">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Relasi Kasus AR</th>
                        <th>Relasi Produk</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        @php
                            $categoryId = $category->id_category ?? $category->id;
                        @endphp
                        <tr>
                            <th class="ps-3">{{ ($categories->perPage() * ($categories->currentPage() - 1)) + $loop->iteration }}</th>
                            <td class="fw-semibold">{{ $category->category_name }}</td>
                            <td class="small text-secondary">{{ $category->description }}</td>
                            <td><span class="badge text-bg-info font-mono">{{ $category->forensic_cases_count ?? 0 }} kasus</span></td>
                            <td><span class="badge text-bg-primary font-mono">{{ $category->products_count ?? 0 }} produk</span></td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('/category/' . $categoryId) }}" class="btn btn-outline-info btn-sm">Detail</a>
                                    <a href="{{ url('/category/' . $categoryId . '/edit') }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                    <form action="{{ url('/category/' . $categoryId) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($categories->hasPages())
        <div class="card-footer">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
