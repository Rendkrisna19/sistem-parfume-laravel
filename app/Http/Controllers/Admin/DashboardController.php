<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Pendapatan (Dari transaksi yang tidak batal/ditolak/menunggu bayar)
        $totalPendapatan = Transaction::whereNotIn('status', ['batal', 'ditolak', 'menunggu_bayar'])->sum('grand_total');

        // 2. Pesanan Baru (Hari Ini)
        $pesananBaru = Transaction::whereDate('created_at', Carbon::today())->count();

        // 3. Pelanggan Aktif (Total User dengan role customer)
        $pelangganAktif = User::where('role', 'customer')->count();

        // 4. Produk Terjual (Total qty dari transaksi yang sukses)
        $produkTerjual = TransactionItem::whereHas('transaction', function($q) {
            $q->whereNotIn('status', ['batal', 'ditolak', 'menunggu_bayar']);
        })->sum('qty');

        // 5. Pesanan Terbaru (Ambil 5 data terakhir)
        $pesananTerbaru = Transaction::with('items')->latest()->take(5)->get();

        // 6. Data Grafik Penjualan (Tahun Berjalan per Bulan)
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartData = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $sum = Transaction::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $i)
                ->whereNotIn('status', ['batal', 'ditolak', 'menunggu_bayar'])
                ->sum('grand_total');
                
            // Simpan dalam format Juta Rupiah agar grafik lebih rapi (dibagi 1.000.000)
            $chartData[] = $sum / 1000000; 
        }

        return view('admin.index', compact(
            'totalPendapatan', 
            'pesananBaru', 
            'pelangganAktif', 
            'produkTerjual', 
            'pesananTerbaru', 
            'chartLabels', 
            'chartData'
        ));
    }
}