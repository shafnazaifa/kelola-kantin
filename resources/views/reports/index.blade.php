@extends('layouts.app')
@section('title', 'Riwayat Transaksi - Fintech Market')
@section('content')

<style>
.reports-dashboard {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.reports-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.reports-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.reports-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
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

.badge-modern {
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-weight: 600;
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
</style>

<div class="reports-dashboard">
    <div class="container">
        <!-- Header Section -->
        <div class="reports-header text-center">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 text-white mb-3">
                        <i class="bi bi-clock-history me-3"></i>
                        Riwayat Transaksi
                    </h1>
                    <p class="lead text-white-50 mb-0">Lihat semua aktivitas transaksi Anda</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="text-white me-3">
                            <small>{{ ucfirst(auth()->user()->role) }}</small><br>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <div class="bg-white rounded-circle p-3">
                            @if(auth()->user()->role === 'siswa')
                                <i class="bi bi-person text-primary" style="font-size: 2rem;"></i>
                            @elseif(auth()->user()->role === 'toko')
                                <i class="bi bi-shop text-warning" style="font-size: 2rem;"></i>
                            @elseif(auth()->user()->role === 'bankmini')
                                <i class="bi bi-bank text-info" style="font-size: 2rem;"></i>
                            @else
                                <i class="bi bi-gear text-secondary" style="font-size: 2rem;"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-list-ul text-warning"></i>
                    Daftar Transaksi
                </h5>
            </div>
            <div class="card-body">
                        @if($reports->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Jenis</th>
                                            <th>Nominal</th>
                                            <th>Status</th>
                                            <th>Deskripsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reports as $report)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-calendar3 me-2 text-primary"></i>
                                                    <strong>{{ $report->created_at->format('d/m/Y H:i') }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                @if($report->type === 'transaction')
                                                    <span class="badge badge-modern bg-primary">
                                                        <i class="bi bi-cart me-1"></i> Transaksi
                                                    </span>
                                                @elseif($report->type === 'topup')
                                                    <span class="badge badge-modern bg-success">
                                                        <i class="bi bi-plus-circle me-1"></i> Topup
                                                    </span>
                                                @elseif($report->type === 'withdrawal')
                                                    <span class="badge badge-modern bg-warning text-dark">
                                                        <i class="bi bi-dash-circle me-1"></i> Withdrawal
                                                    </span>
                                                @else
                                                    <span class="badge badge-modern bg-secondary">{{ ucfirst($report->type) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">
                                                    Rp {{ number_format($report->amount, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($report->status === 'success')
                                                    <span class="badge badge-modern bg-success">
                                                        <i class="bi bi-check-circle me-1"></i> Berhasil
                                                    </span>
                                                @elseif($report->status === 'pending')
                                                    <span class="badge badge-modern bg-warning text-dark">
                                                        <i class="bi bi-clock me-1"></i> Menunggu
                                                    </span>
                                                @elseif($report->status === 'failed')
                                                    <span class="badge badge-modern bg-danger">
                                                        <i class="bi bi-x-circle me-1"></i> Gagal
                                                    </span>
                                                @else
                                                    <span class="badge badge-modern bg-secondary">{{ ucfirst($report->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $report->description ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-inbox text-secondary" style="font-size: 4rem;"></i>
                                <h4 class="mt-3 text-secondary">Belum ada transaksi</h4>
                                <p class="text-muted">Mulai berbelanja untuk melihat riwayat transaksi</p>
                                <a href="/" class="btn btn-modern btn-primary">
                                    <i class="bi bi-shop me-2"></i> Lihat Produk
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Dashboard -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                @if(auth()->user()->role === 'siswa')
                    <a href="/siswa/dashboard" class="btn btn-modern btn-outline-light">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Dashboard
                    </a>
                @elseif(auth()->user()->role === 'toko')
                    <a href="/toko/dashboard" class="btn btn-modern btn-outline-light">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Dashboard
                    </a>
                @elseif(auth()->user()->role === 'bankmini')
                    <a href="/bankmini/dashboard" class="btn btn-modern btn-outline-light">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Dashboard
                    </a>
                @elseif(auth()->user()->role === 'administrator')
                    <a href="/admin/dashboard" class="btn btn-modern btn-outline-light">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Dashboard
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add animation to table rows
    const tableRows = document.querySelectorAll('.table-modern tbody tr');
    tableRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
        row.style.animation = 'fadeInUp 0.5s ease forwards';
    });
});

// Add CSS animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>
            </div>
        </div>
    </div>
</div>

        <!-- Transaction Summary -->
        @if($reports->count() > 0)
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">{{ $reports->where('type', 'transaction')->count() }}</div>
                    <div class="stat-label">Total Transaksi</div>
                    <i class="bi bi-cart-plus mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">{{ $reports->where('type', 'topup')->where('status', 'success')->count() }}</div>
                    <div class="stat-label">Topup Berhasil</div>
                    <i class="bi bi-plus-circle mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">{{ $reports->where('type', 'withdrawal')->where('status', 'success')->count() }}</div>
                    <div class="stat-label">Withdrawal Berhasil</div>
                    <i class="bi bi-dash-circle mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>
        @endif

        <!-- Transaction History -->
        <div class="row">
            <div class="col-12">
                <div class="reports-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-list-ul me-2"></i>
                            Daftar Transaksi
                        </h5>
                    </div>
                    <div class="card-body p-4">

@endsection
