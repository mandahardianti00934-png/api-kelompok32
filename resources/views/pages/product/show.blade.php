@extends('layouts.master')

@section('title', 'Detail Produk — PMI Forensic Clock AR')

@section('content')
@php
    $productId = $product->id_product ?? $product->id;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">{{ $product->name_product }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/products/' . $productId) }}" target="_blank" class="btn btn-outline-info btn-sm">JSON API</a>
        <a href="{{ url('/product/' . $productId . '/edit') }}" class="btn btn-outline-warning btn-sm">Edit</a>
        <a href="{{ url('/product') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Informasi Produk &amp; Relasi Kategori</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-4 text-secondary">ID Produk</dt>
                    <dd class="col-8 font-mono">{{ $productId }}</dd>
                    <dt class="col-4 text-secondary">Nama Produk</dt>
                    <dd class="col-8 fw-semibold">{{ $product->name_product }}</dd>
                    <dt class="col-4 text-secondary">Kategori</dt>
                    <dd class="col-8"><span class="badge text-bg-secondary">{{ $product->category?->category_name ?? '-' }}</span></dd>
                    <dt class="col-4 text-secondary">Stok</dt>
                    <dd class="col-8 font-mono">{{ $product->stock_product }}</dd>
                    <dt class="col-4 text-secondary">Harga</dt>
                    <dd class="col-8 font-mono text-info fw-bold">Rp {{ number_format($product->price_product, 0, ',', '.') }}</dd>
                    <dt class="col-4 text-secondary">Deskripsi</dt>
                    <dd class="col-8">{{ $product->desc_product }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Gambar Produk (Base64)</span>
                @if (!empty($imageMeta['has_image']))
                    <span class="badge text-bg-success font-mono">{{ $imageMeta['approx_kb'] }} KB</span>
                @endif
            </div>
            <div class="card-body">
                @if ($product->image_base64)
                    <div class="text-center mb-3">
                        <img src="{{ $product->image_base64 }}" alt="{{ $product->name_product }}" class="b64-preview-box">
                    </div>
                    <div class="d-flex justify-content-between align-items-center small text-secondary mb-1">
                        <span class="font-mono">{{ $imageMeta['mime_type'] }} • {{ number_format($imageMeta['text_length']) }} karakter</span>
                        <button type="button" class="btn btn-outline-info btn-sm py-0 px-2" onclick="copyTextFromElement('show-prod-b64', this)">Salin</button>
                    </div>
                    <textarea id="show-prod-b64" rows="4" class="form-control b64-code-area" readonly>{{ $product->image_base64 }}</textarea>
                @else
                    <div class="text-center text-secondary py-5">Belum ada gambar Base64. Klik Edit untuk menambahkan.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
