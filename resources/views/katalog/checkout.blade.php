<x-layout>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-serif font-bold text-gray-900 mb-8 flex items-center">
            <i class="ph ph-map-pin-line mr-3 text-pink-600"></i> Pengiriman & Pembayaran
        </h2>

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" class="flex flex-col lg:flex-row gap-8">
            @csrf
            
            <input type="hidden" name="cart_data" id="cart_data_input">

            <div class="flex-1 bg-white p-8 rounded-[2rem] shadow-xl border border-pink-50">
                <h3 class="text-xl font-bold mb-6 text-gray-900 border-b pb-4">Detail Pengiriman</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" placeholder="08..." required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Provinsi</label>
                        <select name="province" id="province-select" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition">
                            <option value="">Pilih Provinsi...</option>
                            <option value="Sumatera Utara">Sumatera Utara</option>
                            <option value="DKI Jakarta">DKI Jakarta</option>
                            <option value="Jawa Barat">Jawa Barat</option>
                            <option value="Jawa Tengah">Jawa Tengah</option>
                            <option value="Jawa Timur">Jawa Timur</option>
                            <option value="Lainnya">Lainnya (Luar Wilayah)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kota / Kabupaten</label>
                        <input type="text" name="city" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition">
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3" required placeholder="Nama Jalan, RT/RW, Patokan..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition"></textarea>
                </div>

                <div class="mt-6 w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                    <input type="text" name="postal_code" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition">
                </div>
            </div>

            <div class="lg:w-1/3 bg-pink-50 p-8 rounded-[2rem] shadow-lg border border-pink-100 h-fit sticky top-28">
                <h3 class="text-xl font-bold mb-6 text-gray-900 border-b border-pink-200 pb-4">Ringkasan Pesanan</h3>
                
                <div id="checkout-items" class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2">
                    </div>

                <div class="space-y-3 border-t border-pink-200 pt-4 text-gray-600">
                    <div class="flex justify-between">
                        <span>Subtotal Produk</span>
                        <span id="summary-subtotal" class="font-semibold text-gray-900">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Ongkos Kirim <span id="ongkir-label" class="text-xs text-pink-600 bg-pink-100 px-2 py-0.5 rounded-full ml-1 hidden">Dummy</span></span>
                        <span id="summary-ongkir" class="font-semibold text-gray-900">Rp 0</span>
                    </div>
                </div>

                <div class="flex justify-between items-center border-t border-pink-200 mt-4 pt-4 mb-8">
                    <span class="text-lg font-bold text-gray-900">Total Tagihan</span>
                    <span id="summary-grandtotal" class="text-2xl font-bold text-pink-600 font-serif">Rp 0</span>
                </div>

                <button type="submit" id="btn-submit" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-xl text-lg flex justify-center items-center">
                    Bayar Sekarang <i class="ph ph-lock-key ml-2"></i>
                </button>
                <p class="text-center text-xs text-gray-500 mt-4 flex items-center justify-center">
                    <i class="ph ph-clock mr-1"></i> Waktu pembayaran 10 menit
                </p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cart = JSON.parse(localStorage.getItem('perfume_cart')) || [];
            
            // Redirect ke cart jika keranjang kosong
            if (cart.length === 0) {
                window.location.href = "{{ route('cart') }}";
                return;
            }

            // 1. Masukkan data cart ke input hidden agar bisa dikirim ke Laravel POST
            document.getElementById('cart_data_input').value = JSON.stringify(cart);

            // 2. Render item di Ringkasan Kanan
            const itemsContainer = document.getElementById('checkout-items');
            let subtotal = 0;
            let html = '';

            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                subtotal += itemTotal;
                html += `
                    <div class="flex justify-between text-sm">
                        <div class="flex-1 pr-4">
                            <p class="font-bold text-gray-900 line-clamp-1">${item.name}</p>
                            <p class="text-gray-500">${item.qty}x @ Rp ${item.price.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="font-semibold text-gray-900 text-right">
                            Rp ${itemTotal.toLocaleString('id-ID')}
                        </div>
                    </div>
                `;
            });

            itemsContainer.innerHTML = html;
            document.getElementById('summary-subtotal').innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;

            // 3. Logic Dummy Ongkir
            const ongkirRates = {
                'Sumatera Utara': 15000,
                'DKI Jakarta': 20000,
                'Jawa Barat': 25000,
                'Jawa Tengah': 30000,
                'Jawa Timur': 35000,
                'Lainnya': 50000
            };

            const provinceSelect = document.getElementById('province-select');
            
            function calculateTotal() {
                const selectedProv = provinceSelect.value;
                let ongkir = 0;

                if (selectedProv !== '') {
                    ongkir = ongkirRates[selectedProv] || 50000;
                    document.getElementById('ongkir-label').classList.remove('hidden');
                } else {
                    document.getElementById('ongkir-label').classList.add('hidden');
                }

                const grandTotal = subtotal + ongkir;

                document.getElementById('summary-ongkir').innerText = `Rp ${ongkir.toLocaleString('id-ID')}`;
                document.getElementById('summary-grandtotal').innerText = `Rp ${grandTotal.toLocaleString('id-ID')}`;
            }

            // Hitung awal
            calculateTotal();

            // Ubah total saat provinsi diganti
            provinceSelect.addEventListener('change', calculateTotal);

            // 4. Kosongkan localstorage SAAT form benar-benar disubmit
            document.getElementById('checkout-form').addEventListener('submit', function() {
                document.getElementById('btn-submit').innerHTML = '<i class="ph ph-spinner-gap animate-spin mr-2"></i> Memproses...';
                document.getElementById('btn-submit').classList.add('opacity-70', 'cursor-not-allowed');
                // Hapus cart (Opsional: bisa juga dihapus di halaman berikutnya jika sukses)
                localStorage.removeItem('perfume_cart'); 
            });
        });
    </script>
</x-layout>