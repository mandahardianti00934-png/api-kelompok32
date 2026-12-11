@extends('layouts.master')

@section('title', 'Daftar Produk — PMI Forensic Clock AR')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar Produk &amp; Modul</h1>
        <p class="text-secondary small mb-0">CRUD Produk dengan relasi Kategori Eloquent dan penyimpanan gambar <strong>Base64</strong>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/products') }}" target="_blank" class="btn btn-outline-info btn-sm">JSON /api/products</a>
        <a href="{{ url('/product/addProduct') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
    </div>
</div>

@if (session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif

<div class="card mb-4">
    <div class="card-body py-3">
        <div class="row g-2 small">
            <div class="col-md-4"><span class="text-secondary">Unit:</span> <strong>{{ $data_toko['nama_toko'] }}</strong></div>
            <div class="col-md-4"><span class="text-secondary">Institusi:</span> <strong>{{ $data_toko['alamat_toko'] }}</strong></div>
            <div class="col-md-4"><span class="text-secondary">Status:</span> <span class="badge text-bg-success">{{ $data_toko['status_toko'] }}</span></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small text-secondary">
                        <th class="ps-3">No</th>
                        <th>Gambar (Base64)</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_produk as $product)
                        @php
                            $productId = $product->id_product ?? $product->id;
                        @endphp
                        <tr>
                            <th class="ps-3">{{ ($data_produk->perPage() * ($data_produk->currentPage() - 1)) + $loop->iteration }}</th>
                            <td>
                                @if ($product->image_base64)
                                    <img src="{{ $product->image_base64 }}" alt="{{ $product->name_product }}" class="b64-thumb">
                                @else
                                    <div class="b64-thumb d-flex align-items-center justify-content-center small text-secondary font-mono">-</div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $product->name_product }}</td>
                            <td><span class="badge text-bg-secondary">{{ $product->category?->category_name ?? '-' }}</span></td>
                            <td class="font-mono">{{ $product->stock_product }}</td>
                            <td class="font-mono">Rp {{ number_format($product->price_product, 0, ',', '.') }}</td>
                            <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($product->desc_product, 60) }}</td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('/product/' . $productId) }}" class="btn btn-outline-info btn-sm">Detail</a>
                                    <a href="{{ url('/product/' . $productId . '/edit') }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                    <form action="{{ url('/product/' . $productId) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($data_produk->hasPages())
        <div class="card-footer">
            {{ $data_produk->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
