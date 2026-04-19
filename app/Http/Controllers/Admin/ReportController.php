<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Hitung Total Pendapatan (Hanya dari pesanan yang sukses/sedang proses, BUKAN yang batal/menunggu bayar)
        $totalPendapatan = Transaction::whereNotIn('status', ['menunggu_bayar', 'batal', 'ditolak'])->sum('grand_total');
        
        // Hitung Total Transaksi Berhasil
        $totalTransaksi = Transaction::whereNotIn('status', ['menunggu_bayar', 'batal', 'ditolak'])->count();

        // Ambil semua data transaksi untuk tabel laporan (bisa difilter berdasarkan tanggal nanti jika mau)
        $transactions = Transaction::with(['user', 'items'])
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('admin.reports.index', compact('totalPendapatan', 'totalTransaksi', 'transactions'));
    }
}