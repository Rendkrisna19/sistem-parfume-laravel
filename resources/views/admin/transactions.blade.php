<x-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="max-w-7xl mx-auto space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-pink-100 dark:border-gray-800">
            <div>
                <h2 class="text-2xl font-serif font-bold text-gray-800 dark:text-white">Manajemen Transaksi</h2>
                <p class="text-sm text-gray-500">Pantau dan kelola pesanan pelanggan Anda di sini.</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-2">
                <span class="px-4 py-2 bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-400 rounded-xl font-bold text-sm border border-pink-200 dark:border-pink-800">
                    Total: {{ $transactions->count() }} Pesanan
                </span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-pink-100 dark:border-gray-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-50/50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-widest border-b border-pink-100 dark:border-gray-800">
                            <th class="p-4 font-semibold">Invoice & Tanggal</th>
                            <th class="p-4 font-semibold">Pelanggan</th>
                            <th class="p-4 font-semibold">Total Pembayaran</th>
                            <th class="p-4 font-semibold text-center">Status</th>
                            <th class="p-4 font-semibold text-center">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50 dark:divide-gray-800 text-sm">
                        @forelse($transactions as $trx)
                        <tr class="hover:bg-pink-50/20 dark:hover:bg-gray-800/20 transition">
                            <td class="p-4">
                                <p class="font-bold text-pink-600">#{{ $trx->invoice_number }}</p>
                                <p class="text-xs text-gray-500">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-gray-900 dark:text-white">{{ $trx->user->name }}</p>
                                <p class="text-xs text-gray-500">Ongkir: Rp {{ number_format($trx->shipping_cost, 0, ',', '.') }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-gray-900 dark:text-white text-base">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</p>
                            </td>
                            <td class="p-4 text-center">
                                @php
                                    $badgeClass = match($trx->status) {
                                        'menunggu_bayar' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-500 border border-yellow-200',
                                        'sedang_dikemas' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-500 border border-blue-200',
                                        'dikirim' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-500 border border-purple-200',
                                        'sampai' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-500 border border-green-200',
                                        'batal', 'ditolak' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-500 border border-red-200',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                    
                                    $statusText = ucwords(str_replace('_', ' ', $trx->status));
                                @endphp
                                <span class="px-3 py-1.5 rounded-lg text-xs font-bold inline-block {{ $badgeClass }}">
                                    {{ $statusText }}
                                </span>
                                
                                @if($trx->status == 'menunggu_bayar' && $trx->expired_at)
                                    <p class="text-[10px] mt-1 text-red-500 font-semibold flex items-center justify-center">
                                        <i class="ph ph-clock mr-1"></i> Sisa Waktu Bayar
                                    </p>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <form action="{{ route('transactions.update_status', $trx->id) }}" method="POST" id="status-form-{{ $trx->id }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="confirmStatusChange(this, {{ $trx->id }})" class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 text-xs rounded-lg focus:ring-pink-500 focus:border-pink-500 block w-full p-2 outline-none cursor-pointer">
                                        <option value="" disabled selected>Ubah Status...</option>
                                        @if($trx->status == 'sedang_dikemas')
                                            <option value="dikirim">Kirim Pesanan</option>
                                        @elseif($trx->status == 'dikirim')
                                            <option value="sampai">Tandai Sampai</option>
                                        @endif
                                        
                                        @if(!in_array($trx->status, ['batal', 'ditolak', 'sampai']))
                                            <option value="ditolak">Tolak Pesanan</option>
                                        @endif
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">Belum ada data transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function confirmStatusChange(selectElement, id) {
            const selectedText = selectElement.options[selectElement.selectedIndex].text;
            
            Swal.fire({
                title: 'Konfirmasi Perubahan',
                text: `Anda yakin ingin mengubah status menjadi "${selectedText}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#db2777',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Ubah!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('status-form-' + id).submit();
                } else {
                    selectElement.selectedIndex = 0; // Kembalikan ke pilihan default
                }
            })
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#db2777',
                timer: 3000
            });
        @endif
    </script>
</x-layout>