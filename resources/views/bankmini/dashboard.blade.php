@extends('layouts.app')
@section('title', 'Dashboard Bank Mini - Fintech Market')
@section('content')

<style>
.bankmini-dashboard {
    background: linear-gradient(135deg, #c08552 50%, #895737 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.bankmini-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.bankmini-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.bankmini-card:hover {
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

.btn-modern {
    border-radius: 25px;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
}

.btn-modern:hover {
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
}

.badge-modern {
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-weight: 600;
}

.modal-modern .modal-content {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.modal-modern .modal-header {
    background: linear-gradient(135deg, #f3e9dc 0%, #c08552 50%, #895737 100%);
    color: white;
    border-radius: 20px 20px 0 0;
    border: none;
}

.modal-modern .form-control {
    border-radius: 15px;
    border: 2px solid #e9ecef;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.modal-modern .form-control:focus {
    border-color:  #c08552;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.icon-large {
    font-size: 3rem;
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

<div class="bankmini-dashboard">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="container">
        <!-- Header Section -->
        <div class="bankmini-header text-center">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 text-white mb-3">
                        <i class="bi bi-bank me-3"></i>
                        Bank Mini Dashboard
                    </h1>
                    <p class="lead text-white-50 mb-0">Kelola transaksi topup dan withdrawal dengan mudah</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="text-white me-3">
                            <small>Bank Mini</small><br>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <div class="bg-white rounded-circle p-3">
                            <i class="bi bi-bank text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $pendingReports->count() }}</div>
                    <div class="stat-label">Transaksi Pending</div>
                    <i class="bi bi-clock mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $users->where('role', 'siswa')->count() }}</div>
                    <div class="stat-label">Total Siswa</div>
                    <i class="bi bi-person mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $users->where('role', 'toko')->count() }}</div>
                    <div class="stat-label">Total Toko</div>
                    <i class="bi bi-shop mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ number_format($users->sum('wallet.balance'), 0, ',', '.') }}</div>
                    <div class="stat-label">Total Saldo</div>
                    <i class="bi bi-currency-exchange mt-3" style="font-size: 2rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>

        <!-- Pending Transactions -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="bankmini-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-clock me-2"></i>
                            Transaksi Menunggu Konfirmasi
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @if($pendingReports->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Jenis</th>
                                            <th>Nominal</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingReports as $report)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person-circle me-2 text-primary"></i>
                                                    <strong>{{ $report->user->name }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                @if($report->type === 'topup')
                                                    <span class="badge badge-modern bg-success">
                                                        <i class="bi bi-plus-circle me-1"></i> Topup
                                                    </span>
                                                @else
                                                    <span class="badge badge-modern bg-warning text-dark">
                                                        <i class="bi bi-dash-circle me-1"></i> Withdrawal
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">
                                                    Rp {{ number_format($report->amount, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                                                    {{ $report->created_at->format('d/m/Y H:i') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <form action="{{ route('transactions.confirm', $report->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-modern btn-success">
                                                            <i class="bi bi-check-circle me-1"></i> Konfirmasi
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('transactions.reject', $report->id) }}" method="POST" class="d-inline ms-1">
                                                        @csrf
                                                        <button type="submit" class="btn btn-modern btn-danger">
                                                            <i class="bi bi-x-circle me-1"></i> Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                                <h4 class="mt-3 text-success">Tidak ada transaksi pending</h4>
                                <p class="text-muted">Semua transaksi telah diproses</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="bankmini-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="icon-large text-info">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4 class="gradient-text mb-3">Riwayat Transaksi</h4>
                        <p class="text-muted mb-4">Lihat semua riwayat topup dan withdrawal yang telah diproses</p>
                        <a href="{{ route('bankmini.transactions.history') }}" class="btn btn-modern btn-primary">
                            <i class="bi bi-list-ul me-2"></i> Lihat Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- User List -->
        <div class="row">
            <div class="col-12">
                <div class="bankmini-card">
                    <div class="card-header bg-transparent border-0 p-4">
                        <h5 class="gradient-text mb-0">
                            <i class="bi bi-people me-2"></i>
                            Daftar Siswa dan Toko
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Role</th>
                                        <th>Saldo</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($user->role === 'siswa')
                                                    <i class="bi bi-person text-primary me-2"></i>
                                                @elseif($user->role === 'toko')
                                                    <i class="bi bi-shop text-warning me-2"></i>
                                                @else
                                                    <i class="bi bi-person-badge text-secondary me-2"></i>
                                                @endif
                                                <strong>{{ $user->name }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-modern {{ $user->role === 'siswa' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">
                                                Rp {{ number_format($user->wallet->balance ?? 0, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($user->role === 'siswa')
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-modern btn-success" onclick="showTopupModal({{ $user->id }})">
                                                        <i class="bi bi-plus-circle me-1"></i> Topup
                                                    </button>
                                                    <button class="btn btn-modern btn-danger" onclick="showWithdrawalModal({{ $user->id }})">
                                                        <i class="bi bi-dash-circle me-1"></i> Withdrawal
                                                    </button>
                                                </div>
                                            @elseif($user->role === 'toko')
                                                <button class="btn btn-modern btn-danger" onclick="showWithdrawalModal({{ $user->id }})">
                                                    <i class="bi bi-dash-circle me-1"></i> Withdrawal
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Modal -->
<div class="modal fade modal-modern" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="transactionForm" method="POST" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionModalLabel">Transaksi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="user_id" id="modalUserId">
                    <input type="hidden" name="type" id="modalTransactionType">
                    <div class="mb-3">
                        <label for="amount" class="form-label fw-bold">Nominal (Rp)</label>
                        <input type="number" class="form-control" id="amount" name="amount" required min="1" placeholder="Masukkan nominal">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modern btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-modern btn-primary">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showTopupModal(userId) {
    document.getElementById('transactionForm').action = '/transactions/topup';
    document.getElementById('modalUserId').value = userId;
    document.getElementById('modalTransactionType').value = 'topup';
    document.getElementById('transactionModalLabel').innerText = 'Topup Saldo';
    new bootstrap.Modal(document.getElementById('transactionModal')).show();
}

function showWithdrawalModal(userId) {
    document.getElementById('transactionForm').action = '/transactions/withdrawal';
    document.getElementById('modalUserId').value = userId;
    document.getElementById('modalTransactionType').value = 'withdrawal';
    document.getElementById('transactionModalLabel').innerText = 'Withdrawal Saldo';
    new bootstrap.Modal(document.getElementById('transactionModal')).show();
}

// Add loading animation
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-2"></i>Memproses...';
                submitBtn.disabled = true;
            }
        });
    });
});
</script>

@endsection
