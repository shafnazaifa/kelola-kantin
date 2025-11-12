@extends('layouts.app')
@section('title', 'Riwayat Penjualan - Fintech Market')
@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="text-center">
            <h1 class="display-5 mb-3">
                <i class="bi bi-graph-up text-warning"></i>
                Riwayat Penjualan
            </h1>
            <p class="lead">Lihat semua transaksi penjualan toko Anda</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-list-ul text-warning"></i>
                    Daftar Penjualan
                </h5>
            </div>
            <div class="card-body">
                @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Pembeli</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Total Harga</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $trx)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-circle me-2"></i>
                                            {{ $trx->buyer->name ?? $trx->buyer->username }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-box me-2"></i>
                                            {{ $trx->product->name }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $trx->quantity }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar3 me-2"></i>
                                            {{ $trx->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-4 text-secondary"></i>
                        <h4 class="mt-3">Belum ada penjualan</h4>
                        <p>Mulai dengan menambahkan produk untuk melihat penjualan</p>
                        <a href="{{ route('toko.products.index') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Tambah Produk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Sales Summary -->
@if($transactions->count() > 0)
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-cart-plus display-4 text-primary mb-3"></i>
                <h3 class="text-primary">{{ $transactions->count() }}</h3>
                <p class="mb-0">Total Penjualan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-currency-dollar display-4 text-success mb-3"></i>
                <h3 class="text-success">Rp {{ number_format($transactions->sum('total_price'), 0, ',', '.') }}</h3>
                <p class="mb-0">Total Pendapatan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-boxes display-4 text-warning mb-3"></i>
                <h3 class="text-warning">{{ $transactions->sum('quantity') }}</h3>
                <p class="mb-0">Total Item Terjual</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-graph-up display-4 text-info mb-3"></i>
                <h3 class="text-info">Rp {{ number_format($transactions->avg('total_price'), 0, ',', '.') }}</h3>
                <p class="mb-0">Rata-rata per Transaksi</p>
            </div>
        </div>
    </div>
</div>
@endif

@endsection 