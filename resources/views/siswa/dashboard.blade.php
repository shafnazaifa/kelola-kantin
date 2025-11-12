@extends('layouts.app')
@section('title', 'Dashboard Siswa - Fintech Market')
@section('content')

<style>
.siswa-dashboard {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.siswa-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.siswa-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.siswa-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.balance-card {
    background: linear-gradient(135deg, #c08552 0%, #895737 100%);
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
    background: linear-gradient(135deg, #c08552 0%, #895737 100%);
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

.btn-modern.btn-primary {
    background-color: #c08552;
    color: white;
}

.btn-modern.btn-primary:hover {
    background-color: #895737;
    color: white;
}

.btn-modern.btn-success {
    background-color: #895737;
    color: white;
}

.btn-modern.btn-success:hover {
    background-color: #c08552;
}

.btn-modern.btn-warning {
    background-color: #f3e9dc;
    color: #895737;
}

.btn-modern.btn-warning:hover {
    background-color: #c08552;
    color: white;
}

.btn-modern.btn-info {
    background-color: #c08552;
    color: white;
}

.btn-modern.btn-info:hover {
    background-color: #895737;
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
    background: linear-gradient(135deg, #c08552 0%, #895737 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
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


<div class="siswa-dashboard">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="container">
        <!-- Header Section -->
        <div class="siswa-header text-center">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 text-white mb-3">
                        <i class="bi bi-person-circle me-3"></i>
                        Dashboard Siswa
                    </h1>
                    <p class="lead text-white-50 mb-0">Selamat datang, {{ auth()->user()->name }}!</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="text-white me-3">
                            <small>Siswa</small><br>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <div class="bg-white rounded-circle p-3">
                            <i class="bi bi-person text-primary" style="font-size: 2rem;"></i>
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
                    <h5 class="mb-3">Saldo Anda</h5>
                    <div class="balance-amount">
                        Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-light-modern me-2" onclick="showTopupModal()">
                            <i class="bi bi-plus-circle me-1"></i> Topup
                        </button>
                        <button class="btn btn-light-modern" onclick="showWithdrawalModal()">
                            <i class="bi bi-dash-circle me-1"></i> Withdrawal
                        </button>
                    </div>
                </div>
            </div>

            <!-- Transaksi Card -->
            <div class="col-md-4">
                <div class="siswa-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-warning">
                            <i class="bi bi-cart-plus"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Lakukan Transaksi</h4>
                        <p class="text-muted mb-4">Beli produk dari berbagai toko dengan mudah</p>
                        <a href="/" class="btn btn-modern btn-primary">
                            <i class="bi bi-shop me-2"></i> Lihat Produk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Riwayat Card -->
            <div class="col-md-4">
                <div class="siswa-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-info">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Riwayat Transaksi</h4>
                        <p class="text-muted mb-4">Lihat semua transaksi dan aktivitas Anda</p>
                        <a href="/reports" class="btn btn-modern btn-primary">
                            <i class="bi bi-list-ul me-2"></i> Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">{{ auth()->user()->reports()->where('type', 'transaction')->count() }}</div>
                    <div class="stat-label">Total Transaksi</div>
                    <i class="bi bi-cart-plus mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">{{ auth()->user()->reports()->where('type', 'topup')->where('status', 'success')->count() }}</div>
                    <div class="stat-label">Topup Berhasil</div>
                    <i class="bi bi-plus-circle mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">{{ auth()->user()->reports()->where('type', 'withdrawal')->where('status', 'success')->count() }}</div>
                    <div class="stat-label">Withdrawal Berhasil</div>
                    <i class="bi bi-dash-circle mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="siswa-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-lightning me-2"></i>
                            Aksi Cepat
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="/" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-shop me-2"></i> Belanja
                                </a>
                            </div>
                            <div class="col-md-3">
                                <button onclick="showTopupModal()" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-plus-circle me-2"></i> Topup
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button onclick="showWithdrawalModal()" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-dash-circle me-2"></i> Withdrawal
                                </button>
                            </div>
                            <div class="col-md-3">
                                <a href="/reports" class="btn btn-modern btn-primary w-100">
                                    <i class="bi bi-clock-history me-2"></i> Riwayat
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
    const cards = document.querySelectorAll('.siswa-card, .balance-card, .stat-card');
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
