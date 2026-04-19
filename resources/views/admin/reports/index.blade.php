<x-layout>
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 print:hidden">
        <div>
            <h1 class="text-3xl font-serif font-bold text-gray-900 dark:text-white">Laporan Penjualan</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Ringkasan pendapatan dan riwayat seluruh transaksi.</p>
        </div>
        <button onclick="window.print()" class="bg-gray-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-pink-600 transition shadow-lg flex items-center justify-center">
            <i class="ph ph-printer text-xl mr-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="print:block">
        <div class="hidden print:block text-center mb-8 border-b pb-4">
            <h2 class="text-3xl font-serif font-bold text-gray-900">PerfumeLuxe</h2>
            <p class="text-gray-500">Laporan Penjualan Keseluruhan</p>
            <p class="text-sm text-gray-400 mt-1">Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-gradient-to-br from-pink-500 to-pink-700 p-6 rounded-3xl shadow-lg text-white relative overflow-hidden">
                <i class="ph ph-wallet text-9xl absolute -right-4 -bottom-4 opacity-20"></i>
                <div class="relative z-10">
                    <p class="text-pink-100 font-medium mb-1 tracking-wider uppercase text-sm">Total Pendapatan Kotor</p>
                    <h3 class="text-4xl font-bold font-serif">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-3xl shadow-lg text-white relative overflow-hidden">
                <i class="ph ph-shopping-bag-open text-9xl absolute -right-4 -bottom-4 opacity-10"></i>
                <div class="relative z-10">
                    <p class="text-gray-300 font-medium mb-1 tracking-wider uppercase text-sm">Total Transaksi Valid</p>
                    <h3 class="text-4xl font-bold font-serif">{{ $totalTransaksi }} <span class="text-xl font-normal text-gray-400">Pesanan</span></h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden print:shadow-none print:border-gray-300">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider border-b border-gray-100 dark:border-gray-700 print:bg-gray-100 print:text-black">
                            <th class="p-5 font-semibold">Tanggal</th>
                            <th class="p-5 font-semibold">Invoice & Pembeli</th>
                            <th class="p-5 font-semibold">Item</th>
                            <th class="p-5 font-semibold">Total Nilai</th>
                            <th class="p-5 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 print:divide-gray-300">
                        @forelse($transactions as $t)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20 transition duration-200">
                                <td class="p-5 text-gray-600 dark:text-gray-300 text-sm">
                                    {{ $t->created_at->format('d/m/Y') }}<br>
                                    <span class="text-xs text-gray-400">{{ $t->created_at->format('H:i') }} WIB</span>
                                </td>
                                <td class="p-5">
                                    <p class="font-bold text-gray-900 dark:text-white text-sm font-mono">{{ $t->invoice_number }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $t->name }}</p>
                                </td>
                                <td class="p-5 text-gray-600 dark:text-gray-300 text-sm">
                                    {{ $t->items->sum('qty') }} Produk
                                </td>
                                <td class="p-5 font-bold text-pink-600 dark:text-pink-400">
                                    Rp {{ number_format($t->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="p-5">
                                    @if($t->status == 'menunggu_bayar')
                                        <span class="text-orange-600 bg-orange-100 px-3 py-1 rounded-full text-xs font-bold print:border print:border-orange-500">Menunggu Bayar</span>
                                    @elseif($t->status == 'sedang_dikemas' || $t->status == 'dikirim')
                                        <span class="text-blue-600 bg-blue-100 px-3 py-1 rounded-full text-xs font-bold print:border print:border-blue-500">Diproses</span>
                                    @elseif($t->status == 'sampai')
                                        <span class="text-green-600 bg-green-100 px-3 py-1 rounded-full text-xs font-bold print:border print:border-green-500">Selesai</span>
                                    @else
                                        <span class="text-red-600 bg-red-100 px-3 py-1 rounded-full text-xs font-bold print:border print:border-red-500">Batal/Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-10 text-center text-gray-500">Belum ada data transaksi untuk dilaporkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .print\:block, .print\:block * {
                visibility: visible;
            }
            .print\:block {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .print\:hidden {
                display: none !important;
            }
        }
    </style>
</x-layout>