@extends('layouts.master')

@section('title', 'Tambah Produk — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Tambah Data Produk</h1>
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
    <div class="card-header">Form Tambah Produk + Gambar Base64</div>
    <div class="card-body">
        <form action="{{ url('/product') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name_product" class="form-control" value="{{ old('name_product') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori Produk (Relasi FK)</label>
                    <select name="id_category" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id_category }}" @selected((string) old('id_category') === (string) $cat->id_category)>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stok Produk</label>
                    <input type="number" name="stock_product" class="form-control font-mono" value="{{ old('stock_product') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga Produk (Rp)</label>
                    <input type="number" name="price_product" class="form-control font-mono" value="{{ old('price_product') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea class="form-control" name="desc_product" rows="3" required>{{ old('desc_product') }}</textarea>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:#0b1324;border:1px solid rgba(10,132,255,0.28);">
                        <div class="fw-semibold mb-1 text-info">Gambar Produk → Teks Base64</div>
                        <div class="row g-3 align-items-start mt-1">
                            <div class="col-md-5">
                                <input type="file" id="prod-image-file" name="image" accept="image/*" class="form-control form-control-sm mb-2">
                                <div id="prod-b64-meta" class="small text-info font-mono mb-2">Opsional: pilih gambar untuk dikonversi ke Base64.</div>
                                <img id="prod-b64-preview" src="" alt="Preview" class="b64-preview-box d-none">
                            </div>
                            <div class="col-md-7">
                                <textarea id="prod-b64-text" name="image_base64" rows="4" class="form-control b64-code-area" placeholder="data:image/png;base64,...">{{ old('image_base64') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">Tambah Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    bindBase64FilePreview('prod-image-file', 'prod-b64-preview', 'prod-b64-text', 'prod-b64-meta');
</script>
@endpush
