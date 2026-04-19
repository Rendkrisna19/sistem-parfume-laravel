<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Mengecek transaksi yang 'menunggu_bayar' tapi sudah lewat 10 menit
        // Secara otomatis mengubahnya menjadi 'batal' saat admin membuka halaman ini
        Transaction::where('status', 'menunggu_bayar')
            ->where('expired_at', '<', now())
            ->update(['status' => 'batal']);

        // Mengambil data transaksi terbaru beserta nama pembelinya
        $transactions = Transaction::with('user')->latest()->get();
        
        return view('admin.transactions', compact('transactions'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:sedang_dikemas,dikirim,sampai,batal,ditolak'
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $request->status]);

        return back()->with('success', 'Status transaksi berhasil diperbarui!');
    }
}