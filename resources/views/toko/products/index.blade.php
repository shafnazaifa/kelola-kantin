@extends('layouts.app')
@section('title', 'Kelola Produk - Fintech Market')
@section('content')

@php
use Illuminate\Support\Facades\Storage;
@endphp

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-5 mb-2">
                    <i class="bi bi-box-seam text-warning"></i>
                    Kelola Produk
                </h1>
                <p class="lead">Kelola produk toko Anda</p>
            </div>
            <a href="{{ route('toko.products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-list-ul text-warning"></i>
                    Daftar Produk
                </h5>
            </div>
            <div class="card-body">
                @if($products->count() > 0)
                    <div class="row g-4">
                        @foreach($products as $product)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100">
                                <img src="{{ $product->image ? Storage::url($product->image) : asset('notfound.png') }}" 
                                     class="card-img-top product-image" 
                                     alt="{{ $product->name }}"
                                     onerror="this.src='notfound.png'">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <div class="mb-3">
                                        <span class="badge bg-success me-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <span class="badge {{ $product->stock > 0 ? 'bg-primary' : 'bg-danger' }}">
                                            Stok: {{ $product->stock }}
                                        </span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('toko.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('toko.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam display-4 text-secondary"></i>
                        <h4 class="mt-3">Belum ada produk</h4>
                        <p>Mulai dengan menambahkan produk pertama Anda</p>
                        <a href="{{ route('toko.products.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Tambah Produk Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection 