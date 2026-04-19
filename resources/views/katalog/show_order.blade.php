<x-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-serif font-bold text-gray-900 flex items-center">
                    <i class="ph ph-receipt mr-3 text-pink-600"></i> Detail Pesanan
                </h2>
                <p class="text-gray-500 mt-1 font-mono">Invoice: {{ $transaction->invoice_number }}</p>
            </div>
            
            <div>
                @if($transaction->status == 'menunggu_bayar')
                    <span class="bg-orange-100 text-orange-600 border border-orange-200 px-4 py-2 rounded-full font-bold text-sm flex items-center">
                        <i class="ph ph-clock mr-2 text-lg"></i> Menunggu Pembayaran
                    </span>
                @elseif($transaction->status == 'sedang_dikemas')
                    <span class="bg-blue-100 text-blue-600 border border-blue-200 px-4 py-2 rounded-full font-bold text-sm flex items-center">
                        <i class="ph ph-package mr-2 text-lg"></i> Sedang Dikemas
                    </span>
                @elseif($transaction->status == 'dikirim')
                    <span class="bg-purple-100 text-purple-600 border border-purple-200 px-4 py-2 rounded-full font-bold text-sm flex items-center">
                        <i class="ph ph-truck mr-2 text-lg"></i> Sedang Dikirim
                    </span>
                @elseif($transaction->status == 'sampai')
                    <span class="bg-green-100 text-green-600 border border-green-200 px-4 py-2 rounded-full font-bold text-sm flex items-center">
                        <i class="ph ph-check-circle mr-2 text-lg"></i> Pesanan Sampai
                    </span>
                @else
                    <span class="bg-red-100 text-red-600 border border-red-200 px-4 py-2 rounded-full font-bold text-sm flex items-center">
                        <i class="ph ph-x-circle mr-2 text-lg"></i> Dibatalkan / Ditolak
                    </span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-xl border border-pink-50 overflow-hidden">
            
            @if($transaction->status == 'menunggu_bayar')
            <div class="bg-pink-50/50 border-b border-pink-100 p-8 text-center">
                <p class="text-gray-600 mb-2">Selesaikan pembayaran Anda dalam waktu:</p>
                <div id="countdown" class="text-4xl font-bold text-pink-600 font-mono tracking-wider mb-6">
                    Memuat waktu...
                </div>
                
                @if($transaction->snap_token)
                    <button id="pay-button" class="bg-gray-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-xl text-lg inline-flex items-center">
                        Bayar Sekarang <i class="ph ph-credit-card ml-2 text-xl"></i>
                    </button>
                @else
                    <p class="text-red-500 font-bold">Gagal memuat token pembayaran. Silakan hubungi admin.</p>
                @endif
            </div>
            @endif

            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Informasi Pengiriman</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p><span class="font-semibold text-gray-800">Penerima:</span> {{ $transaction->name }}</p>
                        <p><span class="font-semibold text-gray-800">No. HP:</span> {{ $transaction->phone }}</p>
                        <p><span class="font-semibold text-gray-800">Alamat:</span> <br>
                            {{ $transaction->address }}<br>
                            {{ $transaction->city }}, {{ $transaction->province }} - {{ $transaction->postal_code }}
                        </p>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Rincian Pembayaran</h3>
                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Ongkos Kirim</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($transaction->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-3 mt-2">
                            <span class="font-bold text-gray-900 text-base">Total Tagihan</span>
                            <span class="font-bold text-pink-600 text-lg">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-gray-50 p-8 border-t border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Daftar Barang</h3>
                <div class="space-y-4">
                    @foreach($transaction->items as $item)
                        <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center text-pink-500">
                                    <i class="ph ph-sparkle text-2xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $item->product_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="font-bold text-gray-900">
                                Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if($transaction->status == 'menunggu_bayar')
                // 1. LOGIKA COUNTDOWN TIMER (10 Menit)
                const expiredTime = {{ strtotime($transaction->expired_at) * 1000 }};
                const timerElement = document.getElementById('countdown');
                const payButton = document.getElementById('pay-button');

                function updateTimer() {
                    const now = new Date().getTime();
                    const distance = expiredTime - now;

                    if (distance < 0) {
                        clearInterval(countdownInterval);
                        timerElement.innerHTML = "WAKTU HABIS";
                        timerElement.classList.add('text-red-500');
                        timerElement.classList.remove('text-pink-600');
                        if(payButton) payButton.style.display = 'none'; 
                        
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                        return;
                    }

                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    timerElement.innerHTML = 
                        (minutes < 10 ? "0" + minutes : minutes) + ":" + 
                        (seconds < 10 ? "0" + seconds : seconds);
                }

                updateTimer();
                const countdownInterval = setInterval(updateTimer, 1000);

                // 2. LOGIKA TOMBOL MIDTRANS SNAP (MODIFIKASI LOKAL AJAX)
                if(payButton) {
                    payButton.addEventListener('click', function () {
                        payButton.innerHTML = '<i class="ph ph-spinner-gap animate-spin mr-2"></i> Memproses...';
                        
                        window.snap.pay('{{ $transaction->snap_token }}', {
                            onSuccess: function(result){
                                // Eksekusi Fetch (AJAX) ke Backend Lokal Laravel untuk ubah status
                                fetch("{{ route('orders.update_local', $transaction->id) }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    Swal.fire('Berhasil!', 'Pembayaran Anda telah diterima. Pesanan segera dikemas!', 'success').then(() => {
                                        window.location.reload();
                                    });
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    // Tetap reload walau error agar UI refresh
                                    window.location.reload();
                                });
                            },
                            onPending: function(result){
                                Swal.fire('Menunggu', 'Silakan selesaikan pembayaran Anda.', 'info').then(() => {
                                    window.location.reload();
                                });
                            },
                            onError: function(result){
                                Swal.fire('Gagal', 'Pembayaran gagal, silakan coba lagi.', 'error');
                                payButton.innerHTML = 'Bayar Sekarang <i class="ph ph-credit-card ml-2 text-xl"></i>';
                            },
                            onClose: function(){
                                payButton.innerHTML = 'Bayar Sekarang <i class="ph ph-credit-card ml-2 text-xl"></i>';
                            }
                        });
                    });
                }
            @endif
        });
    </script>
</x-layout>