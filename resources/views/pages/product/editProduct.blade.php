@extends('layouts.master')

@section('title', 'Edit Produk — PMI Forensic Clock AR')

@section('content')
@php
    $productId = $product->id_product ?? $product->id;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Edit Data Produk</h1>
    <a href="{{ url('/product') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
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
    <div class="card-header">Form Edit Produk &amp; Gambar Base64</div>
    <div class="card-body">
        <form action="{{ url('/product/' . $productId) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name_product" class="form-label">Nama Produk</label>
                    <input type="text" name="name_product" id="name_product" class="form-control"
                           value="{{ old('name_product', $product->name_product) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="id_category" class="form-label">Kategori Produk</label>
                    <select name="id_category" id="id_category" class="form-select" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id_category }}" @selected((string) old('id_category', $product->id_category) === (string) $cat->id_category)>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="stock_product" class="form-label">Stok Produk</label>
                    <input type="number" name="stock_product" id="stock_product" class="form-control font-mono"
                           value="{{ old('stock_product', $product->stock_product) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="price_product" class="form-label">Harga Produk</label>
                    <input type="number" name="price_product" id="price_product" class="form-control font-mono"
                           value="{{ old('price_product', $product->price_product) }}" required>
                </div>
                <div class="col-12">
                    <label for="desc_product" class="form-label">Deskripsi Produk</label>
                    <textarea name="desc_product" id="desc_product" rows="3" class="form-control" required>{{ old('desc_product', $product->desc_product) }}</textarea>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#0b1324;border:1px solid rgba(10,132,255,0.28);">
                        <div class="fw-semibold mb-2 text-info">Gambar Produk Base64</div>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <input type="file" id="edit-prod-image-file" name="image" accept="image/*" class="form-control form-control-sm mb-2">
                                <div id="edit-prod-b64-meta" class="small text-info font-mono mb-2">
                                    {{ $product->image_base64 ? 'Base64 tersimpan (' . number_format(strlen($product->image_base64)) . ' karakter).' : 'Belum ada gambar.' }}
                                </div>
                                <img id="edit-prod-b64-preview" src="{{ $product->image_base64 ?? '' }}" alt="Preview"
                                     class="b64-preview-box {{ $product->image_base64 ? '' : 'd-none' }}">
                                @if ($product->image_base64)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_prod_image">
                                        <label class="form-check-label small text-danger" for="remove_prod_image">Hapus gambar saat ini</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <textarea id="edit-prod-b64-text" name="image_base64" rows="4" class="form-control b64-code-area" placeholder="Kosongkan jika tidak mengubah...">{{ old('image_base64') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">Update Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    bindBase64FilePreview('edit-prod-image-file', 'edit-prod-b64-preview', 'edit-prod-b64-text', 'edit-prod-b64-meta');
</script>
@endpush
