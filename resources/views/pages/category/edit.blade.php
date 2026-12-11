@extends('layouts.master')

@section('title', 'Edit Kategori — PMI Forensic Clock AR')

@section('content')
@php
    $categoryId = $category->id_category ?? $category->id;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Edit Kategori</h1>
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
        <form action="{{ url('/category/' . $categoryId) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="category_name" class="form-control" value="{{ old('category_name', $category->category_name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control" required>{{ old('description', $category->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary px-4">Update Kategori</button>
        </form>
    </div>
</div>
@endsection
