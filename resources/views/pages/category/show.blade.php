@extends('layouts.master')

@section('title', 'Detail Kategori — PMI Forensic Clock AR')

@section('content')
@php
    $categoryId = $category->id_category ?? $category->id;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge text-bg-secondary font-mono">ID #{{ $categoryId }}</span>
        <h1 class="h3 fw-bold mt-1 mb-0">{{ $category->category_name }}</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/category/' . $categoryId . '/edit') }}" class="btn btn-outline-warning btn-sm">Edit</a>
        <a href="{{ url('/category') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <p class="mb-0 text-secondary">{{ $category->description }}</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Kasus Forensik AR Terkait ({{ $category->forensicCases->count() }})</div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($category->forensicCases as $case)
                        <a href="{{ route('cases.show', $case->id) }}" class="list-group-item list-group-item-action bg-transparent text-light border-secondary-subtle">
                            <span class="badge text-bg-primary font-mono me-2">{{ $case->case_code }}</span>{{ $case->title }}
                        </a>
                    @empty
                        <div class="p-3 text-secondary small">Belum ada kasus forensik dalam kategori ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Produk Terkait ({{ $category->products->count() }})</div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($category->products as $prod)
                        <a href="{{ url('/product/' . $prod->id_product) }}" class="list-group-item list-group-item-action bg-transparent text-light border-secondary-subtle">
                            {{ $prod->name_product }} — <span class="text-info font-mono">Rp {{ number_format($prod->price_product, 0, ',', '.') }}</span>
                        </a>
                    @empty
                        <div class="p-3 text-secondary small">Belum ada produk dalam kategori ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
