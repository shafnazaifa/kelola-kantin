@extends('layouts.app')
@section('title', 'Dashboard Toko - Fintech Market')
@section('content')

<style>
.toko-dashboard {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.toko-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.toko-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.toko-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.balance-card {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    color: white;
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.balance-card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.balance-amount {
    font-size: 2.5rem;
    font-weight: bold;
    margin: 1rem 0;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.stat-card {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    color: white;
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: scale(1.05);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.btn-modern {
    border-radius: 25px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
}

.btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-light-modern {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 25px;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-light-modern:hover {
    background: rgba(255, 255, 255, 0.3);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.gradient-text {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.table-modern {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    overflow: hidden;
}

.table-modern thead th {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    color: white;
    border: none;
    padding: 1rem;
    font-weight: 600;
}

.table-modern tbody tr {
    transition: all 0.3s ease;
}

.table-modern tbody tr:hover {
    background: rgba(102, 126, 234, 0.1);
    transform: scale(1.01);
}

.table-modern tbody td {
    padding: 1rem;
    border: none;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    color: #333;
}

.icon-large {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.floating-shapes {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 0;
}

.shape {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

.shape:nth-child(1) {
    width: 60px;
    height: 60px;
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.shape:nth-child(2) {
    width: 100px;
    height: 100px;
    top: 50%;
    right: 5%;
    animation-delay: 2s;
}

.shape:nth-child(3) {
    width: 80px;
    height: 80px;
    bottom: 10%;
    left: 15%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-15px) rotate(180deg); }
}
</style>

<div class="toko-dashboard">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="container">
        <!-- Header Section -->
        <div class="toko-header text-center">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 text-white mb-3">
                        <i class="bi bi-shop me-3"></i>
                        Dashboard Toko
                    </h1>
                    <p class="lead text-white-50 mb-0">Selamat datang, {{ auth()->user()->name }}!</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="text-white me-3">
                            <small>Toko</small><br>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <div class="bg-white rounded-circle p-3">
                            <i class="bi bi-shop text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Cards -->
        <div class="row g-4 mb-5">
            <!-- Saldo Card -->
            <div class="col-md-4">
                <div class="balance-card">
                    <div class="icon-large">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h5 class="mb-3">Saldo Toko</h5>
                    <div class="balance-amount">
                        Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-light-modern" onclick="showWithdrawalModal()">
                            <i class="bi bi-dash-circle me-1"></i> Withdrawal
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kelola Produk Card -->
            <div class="col-md-4">
                <div class="toko-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-primary">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Kelola Produk</h4>
                        <p class="text-muted mb-4">Tambah, edit, dan kelola produk Anda dengan mudah</p>
                        <a href="{{ route('toko.products.index') }}" class="btn btn-modern btn-primary">
                            <i class="bi bi-gear me-2"></i> Kelola Produk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Riwayat Penjualan Card -->
            <div class="col-md-4">
                <div class="toko-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-success">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Riwayat Penjualan</h4>
                        <p class="text-muted mb-4">Lihat semua transaksi penjualan Anda</p>
                        <a href="{{ route('toko.sales_history') }}" class="btn btn-modern btn-primary">
                            <i class="bi bi-list-ul me-2"></i> Riwayat Penjualan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ auth()->user()->products()->count() }}</div>
                    <div class="stat-label">Total Produk</div>
                    <i class="bi bi-box-seam mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ auth()->user()->products()->where('stock', '>', 0)->count() }}</div>
                    <div class="stat-label">Produk Tersedia</div>
                    <i class="bi bi-check-circle mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ auth()->user()->products()->where('stock', 0)->count() }}</div>
                    <div class="stat-label">Produk Habis</div>
                    <i class="bi bi-x-circle mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ \App\Models\Transaction::where('seller_id', auth()->id())->count() }}</div>
                    <div class="stat-label">Total Penjualan</div>
                    <i class="bi bi-currency-exchange mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="row">
            <div class="col-12">
                <div class="toko-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Penjualan Terbaru
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $recentSales = \App\Models\Transaction::where('seller_id', auth()->id())
                                ->with(['buyer', 'product'])
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();
                        @endphp
                        
                        @if($recentSales->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th>Pembeli</th>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentSales as $sale)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person-circle me-2 text-primary"></i>
                                                    <strong>{{ $sale->buyer->name ?? 'Unknown' }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ $sale->product->name }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">
                                                    Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                                                    {{ $sale->created_at->format('d/m/Y H:i') }}
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-inbox text-secondary" style="font-size: 4rem;"></i>
                                <h4 class="mt-3 text-secondary">Belum ada penjualan</h4>
                                <p class="text-muted">Mulai jual produk untuk melihat riwayat penjualan</p>
                                <a href="{{ route('toko.products.index') }}" class="btn btn-modern btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i> Tambah Produk
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="toko-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-lightning me-2"></i>
                            Aksi Cepat
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('toko.products.create') }}" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-plus-circle me-2"></i> Tambah Produk
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('toko.products.index') }}" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-gear me-2"></i> Kelola Produk
                                </a>
                            </div>
                            <div class="col-md-3">
                                <button onclick="showWithdrawalModal()" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-dash-circle me-2"></i> Withdrawal
                                </button>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('toko.sales_history') }}" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-graph-up me-2"></i> Riwayat Penjualan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add animation to cards
    const cards = document.querySelectorAll('.toko-card, .balance-card, .stat-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.2}s`;
        card.style.animation = 'fadeInUp 0.6s ease forwards';
        card.style.opacity = '0';
    });
});

// Add CSS animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>

@endsection
