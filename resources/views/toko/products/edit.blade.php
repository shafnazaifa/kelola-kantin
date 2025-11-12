@extends('layouts.app')
@section('title', 'Edit Produk - Fintech Market')
@section('content')

@php
use Illuminate\Support\Facades\Storage;
@endphp

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-5 mb-2">
                    <i class="bi bi-pencil-square text-warning"></i>
                    Edit Produk
                </h1>
                <p class="lead">Edit informasi produk Anda</p>
            </div>
            <a href="{{ route('toko.products.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-box-seam text-warning"></i>
                    Form Edit Produk
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('toko.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag"></i> Nama Produk
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="price" class="form-label">
                                    <i class="bi bi-currency-dollar"></i> Harga
                                </label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                       id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock" class="form-label">
                                    <i class="bi bi-boxes"></i> Stok
                                </label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">
                                    <i class="bi bi-image"></i> Gambar Produk
                                </label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small>Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($product->image)
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-image"></i> Gambar Saat Ini
                        </label>
                        <div class="d-flex align-items-center">
                            <img src="{{ Storage::url($product->image) }}" 
                                 alt="Current Product Image" 
                                 class="img-thumbnail me-3" 
                                 style="max-width: 100px; max-height: 100px;"
                                 onerror="this.src='notfound.png'">
                            <div>
                                <small>Gambar saat ini akan tetap digunakan jika tidak ada gambar baru yang diupload</small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('toko.products.index') }}" class="btn btn-secondary me-md-2">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection 