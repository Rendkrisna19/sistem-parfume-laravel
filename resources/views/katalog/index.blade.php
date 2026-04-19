<x-layout>
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-pink-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-serif font-bold text-gray-900 flex items-center gap-2">
                        <i class="ph ph-drop text-pink-600 text-3xl"></i>
                        Perfume<span class="text-pink-600 italic">Luxe</span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('katalog.index') }}" class="text-pink-600 font-bold transition">Home</a>
                    <a href="#kategori" class="text-gray-600 hover:text-pink-600 font-semibold transition">Kategori</a>
                    <a href="#koleksi" class="text-gray-600 hover:text-pink-600 font-semibold transition">Koleksi</a>
                    
                    @auth
                        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-pink-600 font-semibold transition">Pesanan Saya</a>
                        <a href="{{ route('cart') }}" class="text-gray-600 hover:text-pink-600 font-semibold transition flex items-center relative">
                            <i class="ph ph-shopping-cart text-2xl mr-1"></i> Keranjang
                            <span id="cart-count" class="absolute -top-2 -right-2 bg-pink-600 text-white text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center hidden">0</span>
                        </a>
                        {{-- <a href="{{ route('profile') }}" class="text-gray-600 hover:text-pink-600 font-semibold transition flex items-center">
                            <i class="ph ph-user-circle text-2xl mr-1"></i> Profile
                        </a> --}}
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 font-bold hover:bg-red-50 px-3 py-2 rounded-xl transition">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-pink-600 text-white px-6 py-2 rounded-full font-bold shadow-lg hover:bg-pink-700 transition">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="relative bg-gradient-to-r from-pink-50 to-white overflow-hidden min-h-[500px] flex items-center border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-4 w-full relative z-10 py-12 lg:py-0">
            <div class="w-full lg:w-1/2">
                <span class="inline-block py-1 px-3 rounded-full bg-pink-100 text-pink-600 font-bold text-sm mb-4 border border-pink-200">✨ Koleksi Terbaru 2026</span>
                <h1 class="text-5xl md:text-7xl font-serif font-bold text-gray-900 leading-tight">
                    Temukan Aroma <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-purple-500">Jati Diri Anda</span>
                </h1>
                <p class="mt-6 text-gray-600 text-lg leading-relaxed max-w-lg">
                    Setiap tetes menceritakan kisah Anda. Koleksi parfum premium dengan kualitas ketahanan 24 jam. Mewah, Elegan, dan Memikat.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="#koleksi" class="bg-gray-900 text-white px-8 py-4 rounded-full font-bold hover:bg-pink-600 transition shadow-xl flex items-center gap-2">
                        Belanja Sekarang <i class="ph ph-arrow-right"></i>
                    </a>
                    <a href="#kategori" class="bg-white text-gray-900 border border-gray-200 px-8 py-4 rounded-full font-bold hover:bg-pink-50 transition flex items-center gap-2">
                        Eksplorasi Aroma
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute right-0 top-0 h-full w-1/2 hidden lg:block">
            <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?q=80&w=1000" class="h-full w-full object-cover object-center opacity-90" style="mask-image: linear-gradient(to left, rgba(0,0,0,1) 50%, transparent);">
        </div>
    </div>

    <section class="max-w-7xl mx-auto py-16 px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex flex-col items-center text-center p-6 rounded-3xl hover:bg-pink-50 transition duration-300">
                <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-2xl flex items-center justify-center text-3xl mb-4">
                    <i class="ph ph-clock-countdown"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">Tahan Lama 24 Jam</h3>
                <p class="text-gray-500">Diformulasikan dengan essential oil premium yang menempel seharian.</p>
            </div>
            <div class="flex flex-col items-center text-center p-6 rounded-3xl hover:bg-pink-50 transition duration-300">
                <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-2xl flex items-center justify-center text-3xl mb-4">
                    <i class="ph ph-shield-check"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">100% Original</h3>
                <p class="text-gray-500">Jaminan uang kembali jika produk yang kami kirimkan terbukti tidak asli.</p>
            </div>
            <div class="flex flex-col items-center text-center p-6 rounded-3xl hover:bg-pink-50 transition duration-300">
                <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-2xl flex items-center justify-center text-3xl mb-4">
                    <i class="ph ph-package"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-2">Pengiriman Aman</h3>
                <p class="text-gray-500">Dipacking menggunakan bubble wrap tebal dan box eksklusif PerfumeLuxe.</p>
            </div>
        </div>
    </section>

    <section id="kategori" class="bg-gray-900 py-20 mt-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-white">Pilih Karaktermu</h2>
                    <p class="text-gray-400 mt-2">Kategori aroma yang disesuaikan dengan kepribadian.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="relative h-80 rounded-3xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1590736969955-71cc94801759?q=80&w=800" class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <h3 class="text-2xl font-serif font-bold text-white mb-1">Elegance Floral</h3>
                        <p class="text-pink-200 text-sm">Lembut, Romantis, Menawan</p>
                    </div>
                </div>
                <div class="relative h-80 rounded-3xl overflow-hidden group cursor-pointer">
                    <img src="https://cdn.pixabay.com/photo/2023/06/01/06/21/perfume-8032808_1280.jpg" class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <h3 class="text-2xl font-serif font-bold text-white mb-1">Woody Intense</h3>
                        <p class="text-pink-200 text-sm">Maskulin, Hangat, Misterius</p>
                    </div>
                </div>
                <div class="relative h-80 rounded-3xl overflow-hidden group cursor-pointer">
                    <img src="https://armymarket.sg/wp-content/uploads/what-s-the-secret-behind-versace-perfume-xuz.jpg" class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <h3 class="text-2xl font-serif font-bold text-white mb-1">Fresh Citrus</h3>
                        <p class="text-pink-200 text-sm">Enerjik, Ceria, Menyegarkan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="koleksi" class="max-w-7xl mx-auto py-24 px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-serif font-bold text-gray-900 mb-4">Koleksi Signature Kami</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Dirancang oleh perfumer ahli untuk memberikan kesan tak terlupakan di setiap semprotannya.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $p)
                <div class="group bg-white rounded-[2rem] p-4 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-pink-100 transition-all duration-500 flex flex-col">
                    <div class="relative overflow-hidden rounded-[1.5rem] h-64 bg-pink-50/50 flex-shrink-0">
                        @if($p->image)
                            <img src="{{ asset('storage/' . $p->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        @else
                            <div class="flex flex-col items-center justify-center h-full text-pink-300">
                                <i class="ph ph-drop text-5xl mb-2"></i>
                                <span class="text-sm font-medium">No Image</span>
                            </div>
                        @endif
                        
                        @if($p->discount_price)
                            <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                SALE
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-6 px-2 flex flex-col flex-grow">
                        <h3 class="font-bold text-xl text-gray-900 line-clamp-1" title="{{ $p->name }}">{{ $p->name }}</h3>
                        <p class="text-gray-500 text-sm mt-2 line-clamp-2 flex-grow">{{ $p->description }}</p>
                        
                        <div class="mt-6 flex items-center justify-between border-t border-gray-50 pt-4">
                            <div>
                                @if($p->discount_price)
                                    <span class="text-gray-400 text-xs line-through block mb-0.5">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                                    <span class="text-pink-600 font-bold text-xl">Rp {{ number_format($p->discount_price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-gray-900 font-bold text-xl block mt-4">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <button onclick="addToCart({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->discount_price ?? $p->price }})" class="bg-gray-100 text-gray-900 p-3 rounded-2xl hover:bg-pink-600 hover:text-white transition-colors duration-300 shadow-sm hover:shadow-lg hover:-translate-y-1">
                                <i class="ph ph-shopping-cart-simple text-2xl"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-pink-50 py-20">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-serif font-bold text-center text-gray-900 mb-12">Apa Kata Mereka?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm relative">
                    <i class="ph-fill ph-quotes text-5xl text-pink-100 absolute top-6 right-6"></i>
                    <div class="flex text-yellow-400 text-xl mb-4">
                        <i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 relative z-10">"Sumpah wangi banget dan beneran awet seharian. Dipakai kerja dari pagi sampai sore wanginya masih nempel di baju. Recommended!"</p>
                    <div class="flex items-center gap-3 border-t border-gray-100 pt-4">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500">S</div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Sarah Amelia</p>
                            <p class="text-xs text-gray-500">Verified Buyer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-sm relative">
                    <i class="ph-fill ph-quotes text-5xl text-pink-100 absolute top-6 right-6"></i>
                    <div class="flex text-yellow-400 text-xl mb-4">
                        <i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 relative z-10">"Packagingnya mewah banget, cocok buat dijadiin kado. Aromanya elegan dan gak pasaran. Pengiriman juga super cepat."</p>
                    <div class="flex items-center gap-3 border-t border-gray-100 pt-4">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500">R</div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Reza Pratama</p>
                            <p class="text-xs text-gray-500">Verified Buyer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-[2rem] shadow-sm relative">
                    <i class="ph-fill ph-quotes text-5xl text-pink-100 absolute top-6 right-6"></i>
                    <div class="flex text-yellow-400 text-xl mb-4">
                        <i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star-half"></i>
                    </div>
                    <p class="text-gray-600 mb-6 relative z-10">"Awalnya ragu beli parfum online tanpa cium aromanya dulu. Tapi pas dateng, sesuai banget deskripsi. Mantap PerfumeLuxe!"</p>
                    <div class="flex items-center gap-3 border-t border-gray-100 pt-4">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500">D</div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Dina Mariana</p>
                            <p class="text-xs text-gray-500">Verified Buyer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto py-16 px-4">
        <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-[3rem] p-10 md:p-16 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden shadow-2xl">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
            
            <div class="relative z-10 text-center md:text-left">
                <h2 class="text-3xl md:text-5xl font-serif font-bold text-white mb-4">Diskon Khusus Member Baru!</h2>
                <p class="text-gray-300 text-lg mb-8 max-w-xl">Daftar sekarang dan dapatkan potongan harga khusus serta info rilis koleksi eksklusif kami lebih awal.</p>
                <a href="{{ route('register') }}" class="bg-pink-600 text-white px-10 py-4 rounded-full font-bold hover:bg-white hover:text-gray-900 transition duration-300 shadow-lg inline-block">
                    Daftar Sekarang
                </a>
            </div>
            
            <div class="relative z-10 hidden md:block">
                <i class="ph ph-gift text-9xl text-white/20"></i>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function addToCart(id, name, price) {
            Swal.fire({
                title: 'Berapa jumlahnya?',
                text: name,
                input: 'number',
                inputValue: 1,
                inputAttributes: {
                    min: 1,
                    step: 1
                },
                showCancelButton: true,
                confirmButtonText: 'Masukkan Keranjang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#db2777',
                cancelButtonColor: '#6b7280',
                inputValidator: (value) => {
                    if (!value || value < 1) {
                        return 'Jumlah minimal 1 barang!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const qty = parseInt(result.value);
                    let cart = JSON.parse(localStorage.getItem('perfume_cart')) || [];

                    const existingItemIndex = cart.findIndex(item => item.id === id);

                    if (existingItemIndex > -1) {
                        cart[existingItemIndex].qty += qty;
                    } else {
                        cart.push({ id: id, name: name, price: price, qty: qty });
                    }

                    localStorage.setItem('perfume_cart', JSON.stringify(cart));
                    
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }

                    Swal.fire({
                        title: 'Berhasil!',
                        text: `${qty} ${name} ditambahkan ke keranjang.`,
                        icon: 'success',
                        confirmButtonColor: '#db2777',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    </script>
</x-layout>