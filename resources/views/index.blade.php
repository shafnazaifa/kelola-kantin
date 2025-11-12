@extends('layouts.app')
@section('title', 'Fintech Market - Beranda')
@section('content')

@php
use Illuminate\Support\Facades\Storage;
@endphp

<div class="row mb-4">
    <div class="col-md-8 mx-auto">
        <div class="text-center mb-4">
            <h1 class="display-4 mb-3">
                <i class="bi bi-shop text-warning"></i>
                CANTEEN ONLINE
            </h1>
            <p class="lead">Temukan produk terbaik dari berbagai toko</p>
        </div>
        
        <!-- Search Bar -->
        <form method="GET" action="/" class="mb-4">
            <div class="input-group">
                <input type="text" class="form-control search-box" name="q" placeholder="Cari produk..." value="{{ request('q') }}">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="row g-4">
    @forelse($products as $product)
    <div class="col-md-4 col-lg-3">
        <div class="card product-card" onclick="showProductModal({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ $product->user->name ?? 'Toko' }}', '{{ $product->image }}')">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('notfound.png') }}" 
                 class="card-img-top product-image" 
                 alt="{{ $product->name }}"
                 onerror="this.src='{{ asset('notfound.png') }}'">
            <div class="product-info">
                <h6 class="product-name">{{ $product->name }}</h6>
                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="product-seller">
                    <i class="bi bi-shop"></i> {{ $product->user->name ?? 'Toko' }}
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="bi bi-box-seam display-1 text-secondary"></i>
            <h4 class="mt-3">Tidak ada produk tersedia</h4>
            <p>Coba ubah kata kunci pencarian Anda</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Product Detail Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Detail Produk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img id="modalProductImage" src="" class="img-fluid rounded" alt="Product Image">
                    </div>
                    <div class="col-md-6">
                        <h4 id="modalProductName" class="mb-3"></h4>
                        <div class="mb-3">
                            <span class="badge bg-warning text-dark me-2">Tersedia</span>
                            <span>Stok: <span id="modalProductStock">1</span></span>
                        </div>
                        <div class="mb-3">
                            <h3 id="modalProductPrice" class="text-warning mb-2"></h3>
                            <small>
                                <i class="bi bi-shop"></i> Dijual oleh: <span id="modalProductSeller"></span>
                            </small>
                        </div>
                        <div class="mb-3">
                            <p>Deskripsi produk akan ditampilkan di sini...</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                @auth
                    @if(auth()->user()->role === 'siswa')
                        <button type="button" class="btn btn-success" onclick="buyProduct()">
                            <i class="bi bi-cart-plus"></i> Beli Sekarang
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary" disabled>
                            Hanya siswa yang dapat membeli
                        </button>
                    @endif
                @else
                    <a href="/login" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk untuk Membeli
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Purchase Confirmation Modal -->
@auth
@if(auth()->user()->role === 'siswa')
<div class="modal fade" id="purchaseModal" tabindex="-1" aria-labelledby="purchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="purchaseForm" method="POST" action="{{ route('transactions.store') }}">
                @csrf
                <input type="hidden" name="product_id" id="purchaseProductId">
                <div class="modal-header">
                    <h5 class="modal-title" id="purchaseModalLabel">Konfirmasi Pembelian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <img id="purchaseProductImage" src="" class="img-fluid rounded mb-3" style="max-height: 200px;" alt="Product Image">
                        <h5 id="purchaseProductName"></h5>
                        <h4 id="purchaseProductPrice" class="text-warning"></h4>
                        <p>Dijual oleh: <span id="purchaseProductSeller"></span></p>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Saldo Anda: <strong>Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Konfirmasi Pembelian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endauth

<script>
let currentProductId = null;

function showProductModal(productId, productName, productPrice, productSeller, productImage) {
    currentProductId = productId;
    
    // Set modal content
    document.getElementById('modalProductName').textContent = productName;
    document.getElementById('modalProductPrice').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(productPrice);
    document.getElementById('modalProductSeller').textContent = productSeller;
    document.getElementById('modalProductImage').src = productImage ? '/storage/' + productImage : 'notfound.png';
    document.getElementById('modalProductImage').onerror = function() {
        this.src = 'notfound.png';
    };
    
    // Show modal
    new bootstrap.Modal(document.getElementById('productModal')).show();
}

function buyProduct() {
    if (!currentProductId) return;
    
    // Get product data from current modal
    const productName = document.getElementById('modalProductName').textContent;
    const productPrice = document.getElementById('modalProductPrice').textContent;
    const productSeller = document.getElementById('modalProductSeller').textContent;
    const productImage = document.getElementById('modalProductImage').src;
    
    // Set purchase modal content
    document.getElementById('purchaseProductId').value = currentProductId;
    document.getElementById('purchaseProductName').textContent = productName;
    document.getElementById('purchaseProductPrice').textContent = productPrice;
    document.getElementById('purchaseProductSeller').textContent = productSeller;
    document.getElementById('purchaseProductImage').src = productImage;
    document.getElementById('purchaseProductImage').onerror = function() {
        this.src = 'https://via.placeholder.com/200x200/2a2a2a/666?text=No+Image';
    };
    
    // Hide product modal and show purchase modal
    bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
    new bootstrap.Modal(document.getElementById('purchaseModal')).show();
}
</script>

@endsection
