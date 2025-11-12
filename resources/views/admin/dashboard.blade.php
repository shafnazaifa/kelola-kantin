@extends('layouts.app')
@section('title', 'Dashboard Admin - Fintech Market')
@section('content')

<style>
.admin-dashboard {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.admin-header {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.admin-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.admin-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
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
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.activity-item {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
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
}

.btn-modern.btn-info {
    background-color: #895737;
    color: white;
}

.btn-modern.btn-info:hover {
    background-color: #c08552;
}

.icon-large {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.gradient-text {
    background: linear-gradient(135deg, #c08552 0%, #895737 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
</style>


<div class="admin-dashboard">
    <!-- Header Section -->
    <div class="container">
        <div class="admin-header text-center">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 text-white mb-3">
                        <i class="bi bi-shield-check me-3"></i>
                        Admin Dashboard
                    </h1>
                    <p class="lead text-white-50 mb-0">Selamat datang di panel administrasi Fintech Market</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="text-white me-3">
                            <small>Admin</small><br>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <div class="bg-white rounded-circle p-3">
                            <i class="bi bi-person-circle text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="admin-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Kelola Pengguna</h4>
                        <p class="text-muted mb-4">Kelola semua pengguna sistem termasuk admin, toko, siswa, dan bank mini</p>
                        <a href="{{ route('users.index') }}" class="btn btn-modern btn-primary">
                            <i class="bi bi-person-gear me-2"></i>
                            Kelola Pengguna
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-info">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Laporan Transaksi</h4>
                        <p class="text-muted mb-4">Monitor dan kelola semua laporan transaksi dalam sistem</p>
                        <a href="{{ route('reports.index') }}" class="btn btn-modern btn-primary">
                            <i class="bi bi-list-ul me-2"></i>
                            Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ \App\Models\User::count() }}</div>
                    <div class="stat-label">Total Pengguna</div>
                    <i class="bi bi-people mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ \App\Models\Product::count() }}</div>
                    <div class="stat-label">Total Produk</div>
                    <i class="bi bi-box-seam mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ \App\Models\Transaction::count() }}</div>
                    <div class="stat-label">Total Transaksi</div>
                    <i class="bi bi-currency-exchange mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ \App\Models\Report::count() }}</div>
                    <div class="stat-label">Total Laporan</div>
                    <i class="bi bi-file-earmark-text mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="admin-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Transaksi Terbaru
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $recentTransactions = \App\Models\Transaction::with(['buyer', 'seller', 'product'])
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();
                        @endphp
                        
                        @if($recentTransactions->count() > 0)
                            @foreach($recentTransactions as $transaction)
                            <div class="activity-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 text-dark">{{ $transaction->product->name }}</h6>
                                        <small class="text-muted">
                                            <i class="bi bi-arrow-right me-1"></i>
                                            {{ $transaction->buyer->name }} → {{ $transaction->seller->name }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success rounded-pill">
                                            Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $transaction->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="mt-3 text-muted">Belum ada transaksi</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Laporan Pending
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $pendingReports = \App\Models\Report::where('status', 'pending')
                                ->with('user')
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();
                        @endphp
                        
                        @if($pendingReports->count() > 0)
                            @foreach($pendingReports as $report)
                            <div class="activity-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 text-dark">{{ $report->user->name }}</h6>
                                        <small class="text-muted">
                                            <i class="bi bi-tag me-1"></i>
                                            {{ ucfirst($report->type) }} - {{ $report->description }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-warning text-dark rounded-pill">
                                            Rp {{ number_format($report->amount, 0, ',', '.') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $report->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                <p class="mt-3 text-success">Tidak ada laporan pending</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Add some interactive effects
document.addEventListener('DOMContentLoaded', function() {
    // Animate statistics on load
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(number => {
        const finalValue = parseInt(number.textContent);
        let currentValue = 0;
        const increment = finalValue / 50;
        
        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= finalValue) {
                currentValue = finalValue;
                clearInterval(timer);
            }
            number.textContent = Math.floor(currentValue);
        }, 50);
    });
});
</script>

@endsection           
