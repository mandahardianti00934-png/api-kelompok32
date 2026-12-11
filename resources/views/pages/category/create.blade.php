@extends('layouts.master')

@section('title', 'Tambah Kategori — PMI Forensic Clock AR')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Tambah Kategori Baru</h1>
    <a href="{{ url('/category') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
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
    <div class="card-body">
        <form action="{{ url('/category') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="category_name" class="form-control" value="{{ old('category_name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control" required>{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary px-4">Simpan Kategori</button>
        </form>
    </div>
</div>
@endsection
