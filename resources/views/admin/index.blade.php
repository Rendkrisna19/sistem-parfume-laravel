<x-layout>
    <div class="space-y-6 w-full">
        
        <div class="bg-gradient-to-r from-pink-600 to-pink-400 rounded-[2rem] p-8 sm:p-10 text-white shadow-lg shadow-pink-500/30 relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl font-serif font-bold mb-2 tracking-wide">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}! ✨</h2>
                <p class="text-pink-50 text-base sm:text-lg font-medium opacity-90">Berikut adalah rangkuman performa penjualan PerfumeLuxe hari ini.</p>
            </div>
            <i class="ph ph-sparkle text-9xl absolute -right-4 -bottom-8 opacity-20 transform -rotate-12"></i>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-widest">Total Pendapatan</h3>
                    <span class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 flex items-center justify-center text-2xl">💰</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-2 font-medium">Sepanjang waktu (Lunas)</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-widest">Pesanan Hari Ini</h3>
                    <span class="w-12 h-12 rounded-full bg-pink-100 dark:bg-pink-900/30 text-pink-600 flex items-center justify-center text-2xl">📦</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $pesananBaru }} <span class="text-lg font-normal text-gray-500">Trx</span></p>
                <p class="text-xs text-pink-500 mt-2 font-bold"><i class="ph ph-calendar-check"></i> Data per hari ini</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-widest">Pelanggan Aktif</h3>
                    <span class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center text-2xl">👥</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $pelangganAktif }} <span class="text-lg font-normal text-gray-500">User</span></p>
                <p class="text-xs text-gray-400 mt-2 font-medium">Total akun terdaftar</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-widest">Produk Terjual</h3>
                    <span class="w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center text-2xl">✨</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $produkTerjual }} <span class="text-lg font-normal text-gray-500">Pcs</span></p>
                <p class="text-xs text-gray-400 mt-2 font-medium">Dari transaksi sukses</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Statistik Penjualan {{ date('Y') }}</h3>
                    <span class="text-xs font-bold text-pink-600 bg-pink-100 px-3 py-1 rounded-full">Dalam Juta Rupiah</span>
                </div>
                <div class="relative h-80 w-full">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Pesanan Terbaru</h3>
                    <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-pink-600 hover:text-pink-700">Lihat Semua</a>
                </div>
                
                <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar space-y-4">
                    @forelse($pesananTerbaru as $trx)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl border border-gray-100 dark:border-gray-800 hover:bg-pink-50 transition-colors">
                            <div>
                                @php $firstItem = $trx->items->first(); @endphp
                                <p class="text-sm font-bold text-gray-900 dark:text-white line-clamp-1">
                                    {{ $firstItem ? $firstItem->product_name : 'Produk' }}
                                    @if($trx->items->count() > 1) <span class="text-xs text-pink-500">(+{{ $trx->items->count() - 1 }})</span> @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">{{ explode(' ', trim($trx->name))[0] }} • {{ $trx->created_at->diffForHumans() }}</p>
                            </div>
                            
                            @if($trx->status == 'menunggu_bayar')
                                <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-bold rounded-full">Pending</span>
                            @elseif($trx->status == 'sedang_dikemas' || $trx->status == 'dikirim')
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Proses</span>
                            @elseif($trx->status == 'sampai')
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Lunas</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Batal</span>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-10 opacity-50">
                            <i class="ph ph-receipt text-4xl mb-2 text-gray-400"></i>
                            <p class="text-sm text-gray-500">Belum ada pesanan masuk.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            // Konfigurasi gradien warna garis grafik
            let gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(219, 39, 119, 0.5)'); // Pink 50%
            gradient.addColorStop(1, 'rgba(219, 39, 119, 0)');   // Transparan
            
            // Inject variabel PHP ke Javascript
            const labelsData = {!! json_encode($chartLabels) !!};
            const salesData = {!! json_encode($chartData) !!};

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labelsData,
                    datasets: [{
                        label: 'Penjualan (Juta Rp)',
                        data: salesData,
                        borderColor: '#db2777', // text-pink-600
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#db2777',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4 // Membuat garis melengkung elegan
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y + ' Juta';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(156, 163, 175, 0.1)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
</x-layout>