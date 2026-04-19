<x-layout>
    <div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10 text-center sm:text-left">
            <h2 class="text-4xl font-serif font-bold text-gray-900 flex items-center justify-center sm:justify-start">
                <i class="ph ph-bag text-pink-600 mr-4 text-5xl"></i> 
                Pesanan Saya
            </h2>
            <p class="text-gray-500 mt-2">Pantau status dan riwayat transaksi belanja Anda di sini.</p>
        </div>

        @if($transactions->isEmpty())
            <div class="bg-white rounded-[2rem] shadow-xl border border-pink-50 p-12 text-center">
                <div class="w-32 h-32 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ph ph-receipt text-6xl text-pink-500"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-gray-900 mb-2">Belum ada pesanan</h3>
                <p class="text-gray-500 mb-8">Anda belum melakukan transaksi apapun. Yuk, lihat koleksi parfum kami!</p>
                <a href="{{ route('katalog.index') }}" class="bg-pink-600 text-white px-8 py-3 rounded-full font-bold hover:bg-gray-900 transition shadow-lg inline-block">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($transactions as $t)
                    <div class="bg-white rounded-[2rem] shadow-md hover:shadow-xl transition-shadow duration-300 border border-pink-50 overflow-hidden">
                        
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <span class="text-sm text-gray-500 block mb-1">
                                    <i class="ph ph-calendar-blank mr-1"></i> {{ $t->created_at->format('d M Y, H:i') }}
                                </span>
                                <span class="font-bold text-gray-900 font-mono text-sm tracking-wider">{{ $t->invoice_number }}</span>
                            </div>
                            
                            <div>
                                @if($t->status == 'menunggu_bayar')
                                    <span class="bg-orange-100 text-orange-600 border border-orange-200 px-3 py-1.5 rounded-full font-bold text-xs flex items-center">
                                        <i class="ph ph-clock mr-1.5"></i> Menunggu Pembayaran
                                    </span>
                                @elseif($t->status == 'sedang_dikemas')
                                    <span class="bg-blue-100 text-blue-600 border border-blue-200 px-3 py-1.5 rounded-full font-bold text-xs flex items-center">
                                        <i class="ph ph-package mr-1.5"></i> Sedang Dikemas
                                    </span>
                                @elseif($t->status == 'dikirim')
                                    <span class="bg-purple-100 text-purple-600 border border-purple-200 px-3 py-1.5 rounded-full font-bold text-xs flex items-center">
                                        <i class="ph ph-truck mr-1.5"></i> Sedang Dikirim
                                    </span>
                                @elseif($t->status == 'sampai')
                                    <span class="bg-green-100 text-green-600 border border-green-200 px-3 py-1.5 rounded-full font-bold text-xs flex items-center">
                                        <i class="ph ph-check-circle mr-1.5"></i> Selesai
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-600 border border-red-200 px-3 py-1.5 rounded-full font-bold text-xs flex items-center">
                                        <i class="ph ph-x-circle mr-1.5"></i> Dibatalkan / Ditolak
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                            
                            <div class="flex items-center gap-4 flex-1 w-full">
                                <div class="w-16 h-16 bg-pink-100 rounded-xl flex items-center justify-center text-pink-500 shrink-0">
                                    <i class="ph ph-sparkle text-3xl"></i>
                                </div>
                                <div>
                                    @php $firstItem = $t->items->first(); @endphp
                                    <h4 class="font-bold text-lg text-gray-900 line-clamp-1">
                                        {{ $firstItem ? $firstItem->product_name : 'Produk Tidak Diketahui' }}
                                    </h4>
                                    <p class="text-gray-500 text-sm">
                                        {{ $firstItem ? $firstItem->qty : 0 }} barang 
                                        @if($t->items->count() > 1)
                                            <span class="text-pink-600 font-semibold">+ {{ $t->items->count() - 1 }} produk lainnya</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center gap-6 w-full md:w-auto border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-6 text-center md:text-right">
                                <div>
                                    <p class="text-xs text-gray-400 mb-1">Total Belanja</p>
                                    <p class="font-bold text-xl text-gray-900">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</p>
                                </div>
                                
                                <a href="{{ route('orders.show', $t->id) }}" class="w-full sm:w-auto bg-gray-900 hover:bg-pink-600 text-white px-6 py-3 rounded-xl font-bold transition flex items-center justify-center whitespace-nowrap shadow-md">
                                    Lihat Detail <i class="ph ph-arrow-right ml-2 text-lg"></i>
                                </a>
                            </div>

                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>