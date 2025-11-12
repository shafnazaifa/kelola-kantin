<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Report;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function topup(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
        ]);

        // Check if this is a user-initiated request (pending) or admin confirmation
        if ($request->user_id == auth()->id()) {
            // User-initiated request - create pending report
            Report::create([
                'user_id' => $request->user_id,
                'type' => 'topup',
                'amount' => $request->amount,
                'status' => 'pending',
                'description' => 'Topup saldo - menunggu konfirmasi',
            ]);

            return back()->with('success', 'Permintaan topup telah dikirim dan menunggu konfirmasi!');
        } else {
            // Admin confirmation - process immediately
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $request->user_id],
                ['balance' => 0]
            );

            $wallet->balance += $request->amount;
            $wallet->save();

            Report::create([
                'user_id' => $request->user_id,
                'type' => 'topup',
                'amount' => $request->amount,
                'status' => 'success',
                'description' => 'Topup saldo',
            ]);

            return back()->with('success', 'Topup berhasil!');
        }
    }

    public function withdrawal(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
        ]);

        // Check if this is a user-initiated request (pending) or admin confirmation
        if ($request->user_id == auth()->id()) {
            // User-initiated request - create pending report
            Report::create([
                'user_id' => $request->user_id,
                'type' => 'withdrawal',
                'amount' => $request->amount,
                'status' => 'pending',
                'description' => 'Withdrawal saldo - menunggu konfirmasi',
            ]);

            return back()->with('success', 'Permintaan withdrawal telah dikirim dan menunggu konfirmasi!');
        } else {
            // Admin confirmation - process immediately
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $request->user_id],
                ['balance' => 0]
            );

            if ($wallet->balance < $request->amount) {
                return back()->with('error', 'Saldo tidak mencukupi!');
            }

            $wallet->balance -= $request->amount;
            $wallet->save();

            Report::create([
                'user_id' => $request->user_id,
                'type' => 'withdrawal',
                'amount' => $request->amount,
                'status' => 'success',
                'description' => 'Withdrawal saldo',
            ]);

            return back()->with('success', 'Withdrawal berhasil!');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::user();

        if ($user->role !== 'siswa') {
            return back()->with('error', 'Hanya siswa yang bisa membeli barang.');
        }

        $product = Product::findOrFail($request->product_id);
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );

        if ($product->stock <= 0) {
            return back()->with('error', 'Stok produk habis.');
        }

        if ($wallet->balance < $product->price) {
            return back()->with('error', 'Saldo tidak mencukupi.');
        }

        // Validasi bahwa produk memiliki penjual
        if (!$product->user_id) {
            return back()->with('error', 'Produk tidak memiliki penjual yang valid.');
        }

        // Validasi bahwa siswa tidak membeli produknya sendiri
        if ($user->id === $product->user_id) {
            return back()->with('error', 'Anda tidak dapat membeli produk Anda sendiri.');
        }

        // Gunakan database transaction untuk memastikan konsistensi data
        try {
            \DB::transaction(function () use ($user, $product, $wallet) {
                // Validasi ulang stok di dalam transaction untuk menghindari race condition
                $freshProduct = Product::find($product->id);
                if ($freshProduct->stock <= 0) {
                    throw new \Exception('Stok produk habis.');
                }

                // Kurangi saldo siswa
                $wallet->balance -= $product->price;
                $wallet->save();

                // Tambah saldo toko
                $sellerWallet = Wallet::firstOrCreate(
                    ['user_id' => $product->user_id],
                    ['balance' => 0]
                );
                $sellerWallet->balance += $product->price;
                $sellerWallet->save();

                // Kurangi stok produk
                $freshProduct->stock -= 1;
                $freshProduct->save();

                // Simpan transaksi sesuai struktur tabel
                $transaction = Transaction::create([
                    'product_id'  => $product->id,
                    'buyer_id'    => $user->id,
                    'seller_id'   => $product->user_id, // pastikan produk punya relasi ke penjual
                    'quantity'    => 1,
                    'total_price' => $product->price,
                ]);

                // Buat laporan untuk siswa (pembeli)
                Report::create([
                    'user_id' => $user->id,
                    'transaction_id' => $transaction->id,
                    'status' => 'success',
                    'type' => 'transaction',
                    'amount' => $product->price,
                    'description' => 'Pembelian produk ' . $product->name,
                ]);

                // Buat laporan untuk toko (penjual)
                Report::create([
                    'user_id' => $product->user_id,
                    'transaction_id' => $transaction->id,
                    'status' => 'success',
                    'type' => 'transaction',
                    'amount' => $product->price,
                    'description' => 'Penjualan produk ' . $product->name,
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }

        return back()->with('success', 'Pembelian berhasil!');
    }

    public function confirmReport(Request $request, $reportId)
    {
        $report = Report::findOrFail($reportId);
        
        if ($report->status !== 'pending') {
            return back()->with('error', 'Laporan ini tidak dapat dikonfirmasi!');
        }

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $report->user_id],
            ['balance' => 0]
        );

        if ($report->type === 'topup') {
            $wallet->balance += $report->amount;
            $report->status = 'success';
            $report->description = 'Topup saldo - telah dikonfirmasi';
        } elseif ($report->type === 'withdrawal') {
            if ($wallet->balance < $report->amount) {
                $report->status = 'failed';
                $report->description = 'Withdrawal saldo - saldo tidak mencukupi';
            } else {
                $wallet->balance -= $report->amount;
                $report->status = 'success';
                $report->description = 'Withdrawal saldo - telah dikonfirmasi';
            }
        }

        $wallet->save();
        $report->save();

        $statusMessage = $report->status === 'success' ? 'berhasil dikonfirmasi' : 'gagal - saldo tidak mencukupi';
        return back()->with('success', 'Transaksi ' . $statusMessage . '!');
    }

    public function rejectReport(Request $request, $reportId)
    {
        $report = Report::findOrFail($reportId);
        
        if ($report->status !== 'pending') {
            return back()->with('error', 'Laporan ini tidak dapat ditolak!');
        }

        $report->status = 'failed';
        $report->description = $report->type === 'topup' ? 'Topup saldo - ditolak' : 'Withdrawal saldo - ditolak';
        $report->save();

        return back()->with('success', 'Transaksi ditolak!');
    }

}
