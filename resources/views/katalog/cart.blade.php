<x-layout>
    <div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center sm:text-left">
            <h2 class="text-4xl font-serif font-bold text-gray-900 flex items-center justify-center sm:justify-start">
                <i class="ph ph-shopping-cart text-pink-600 mr-4 text-5xl"></i> 
                Keranjang Belanja
            </h2>
            <p class="text-gray-500 mt-2">Pastikan pesanan Anda sudah benar sebelum melanjutkan ke pembayaran.</p>
        </div>

        <div class="bg-white rounded-[2rem] shadow-xl border border-pink-50 overflow-hidden">
            <div id="cart-container" class="p-6 sm:p-10 min-h-[300px]">
                <div class="flex flex-col items-center justify-center h-full opacity-50 py-10">
                    <i class="ph ph-spinner-gap animate-spin text-5xl text-pink-600 mb-4"></i>
                    <p>Memuat keranjang...</p>
                </div>
            </div>
            
            <div id="cart-summary" class="hidden bg-gradient-to-r from-pink-50 to-white p-6 sm:p-10 border-t border-pink-100">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
                    <span class="text-gray-500 font-medium text-xl uppercase tracking-wider">Total Pembayaran</span>
                    <span id="grand-total" class="text-4xl font-bold text-pink-600 font-serif">Rp 0</span>
                </div>
                <div class="flex flex-col-reverse sm:flex-row gap-4">
                    <button onclick="clearCart()" class="w-full sm:w-1/3 py-4 text-red-500 font-bold bg-white border border-red-100 hover:bg-red-50 rounded-2xl transition shadow-sm">
                        <i class="ph ph-trash mr-1"></i> Kosongkan
                    </button>
                    <a href="{{ route('checkout') }}" class="w-full sm:w-2/3 py-4 bg-gray-900 text-white text-center text-lg rounded-2xl font-bold hover:bg-pink-600 shadow-xl hover:shadow-pink-500/30 transition duration-300">
                        Lanjut ke Checkout <i class="ph ph-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Fungsi utama untuk merender isi keranjang
        function renderCart() {
            const container = document.getElementById('cart-container');
            const summary = document.getElementById('cart-summary');
            let cart = JSON.parse(localStorage.getItem('perfume_cart')) || [];

            // Jika keranjang kosong
            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="flex flex-col items-center text-center py-16 opacity-70">
                        <div class="w-32 h-32 bg-pink-50 rounded-full flex items-center justify-center mb-6">
                            <i class="ph ph-shopping-bag-open text-6xl text-pink-500"></i>
                        </div>
                        <h3 class="text-2xl font-serif font-bold text-gray-900 mb-2">Keranjang masih kosong</h3>
                        <p class="text-gray-500 mb-8">Anda belum menambahkan parfum apapun ke keranjang.</p>
                        <a href="{{ route('katalog.index') }}" class="bg-pink-600 text-white px-8 py-3 rounded-full font-bold hover:bg-gray-900 transition shadow-lg">
                            Mulai Belanja
                        </a>
                    </div>
                `;
                summary.classList.add('hidden');
                return;
            }

            // Jika ada barang, tampilkan list-nya
            summary.classList.remove('hidden');
            let html = '<div class="space-y-6">';
            let total = 0;

            cart.forEach((item, index) => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                
                html += `
                    <div class="group flex flex-col sm:flex-row items-start sm:items-center justify-between p-5 rounded-2xl border border-transparent hover:border-pink-100 hover:bg-pink-50/30 transition-all">
                        
                        <div class="flex items-center gap-4 flex-1 mb-4 sm:mb-0">
                            <div class="w-16 h-16 bg-pink-100 rounded-xl flex items-center justify-center text-pink-400 shrink-0">
                                <i class="ph ph-sparkle text-3xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xl text-gray-900 line-clamp-1">${item.name}</h4>
                                <p class="text-pink-600 font-semibold text-sm">Rp ${item.price.toLocaleString('id-ID')}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-6 sm:gap-8 pl-20 sm:pl-0">
                            
                            <div class="flex items-center bg-gray-100 rounded-full border border-gray-200 p-1">
                                <button onclick="changeQty(${index}, -1)" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-600 hover:bg-white hover:text-pink-600 hover:shadow shadow-sm transition">
                                    <i class="ph ph-minus font-bold"></i>
                                </button>
                                <span class="w-10 text-center font-bold text-gray-900">${item.qty}</span>
                                <button onclick="changeQty(${index}, 1)" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-600 hover:bg-white hover:text-pink-600 hover:shadow shadow-sm transition">
                                    <i class="ph ph-plus font-bold"></i>
                                </button>
                            </div>

                            <div class="text-right min-w-[120px]">
                                <p class="text-xs text-gray-400 mb-1">Subtotal</p>
                                <p class="font-bold text-lg text-gray-900">Rp ${subtotal.toLocaleString('id-ID')}</p>
                            </div>

                            <button onclick="confirmRemove(${index})" class="text-gray-300 hover:text-red-500 hover:bg-red-50 p-3 rounded-full transition" title="Hapus Barang">
                                <i class="ph ph-trash text-2xl"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            html += '</div>';
            container.innerHTML = html;
            document.getElementById('grand-total').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        }

        // Fungsi Tambah / Kurang Qty
        function changeQty(index, amount) {
            let cart = JSON.parse(localStorage.getItem('perfume_cart')) || [];
            if (!cart[index]) return;

            // Update qty
            cart[index].qty += amount;

            // Jika qty di bawah 1, tahan di angka 1 (user harus pakai tombol hapus jika ingin membuang)
            if (cart[index].qty < 1) {
                cart[index].qty = 1;
                return; // Jangan render ulang jika tidak ada perubahan
            }

            // Simpan dan render ulang
            localStorage.setItem('perfume_cart', JSON.stringify(cart));
            renderCart();
            if (typeof updateCartCount === 'function') updateCartCount();
        }

        // Konfirmasi Hapus Satuan
        function confirmRemove(index) {
            Swal.fire({
                title: 'Hapus barang?',
                text: "Barang ini akan dihapus dari keranjang.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    let cart = JSON.parse(localStorage.getItem('perfume_cart')) || [];
                    cart.splice(index, 1);
                    localStorage.setItem('perfume_cart', JSON.stringify(cart));
                    
                    renderCart();
                    if (typeof updateCartCount === 'function') updateCartCount();
                    
                    Swal.fire({
                        title: 'Dihapus!',
                        text: 'Barang berhasil dihapus.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        }

        // Konfirmasi Kosongkan Semua
        function clearCart() {
            Swal.fire({
                title: 'Kosongkan keranjang?',
                text: "Semua barang belanjaan Anda akan dihapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, kosongkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.removeItem('perfume_cart');
                    renderCart();
                    if (typeof updateCartCount === 'function') updateCartCount();
                }
            });
        }

        // Jalankan render saat halaman pertama dimuat
        document.addEventListener('DOMContentLoaded', renderCart);
    </script>
</x-layout>