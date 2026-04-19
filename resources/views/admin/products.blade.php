<x-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="w-full space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl p-6 rounded-2xl shadow-sm border border-pink-100/50 dark:border-gray-800/50">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-pink-100 dark:bg-pink-900/30 rounded-xl flex items-center justify-center text-pink-600">
                    <i class="ph ph-package text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-serif font-bold text-gray-800 dark:text-white">Katalog Produk</h2>
                    <p class="text-sm text-gray-500">Kelola stok, kategori, harga, dan status parfum mewah Anda.</p>
                </div>
            </div>
            <button onclick="openAddModal()" class="mt-4 sm:mt-0 bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-pink-500/30 transition transform hover:-translate-y-0.5 flex items-center">
                <i class="ph ph-plus-circle text-xl mr-2"></i> Tambah Parfum
            </button>
        </div>

        <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-2xl shadow-sm border border-pink-100/50 dark:border-gray-800/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-50/50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-widest border-b border-pink-100/50 dark:border-gray-800/50">
                            <th class="p-5 font-bold text-center">Visual</th>
                            <th class="p-5 font-bold">Detail Produk</th>
                            <th class="p-5 font-bold">Kategori</th>
                            <th class="p-5 font-bold">Harga & Penawaran</th>
                            <th class="p-5 font-bold text-center">Stok</th>
                            <th class="p-5 font-bold text-center">Visibilitas</th>
                            <th class="p-5 font-bold text-center">Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50 dark:divide-gray-800/50 text-sm">
                        @forelse($products as $p)
                        <tr class="hover:bg-pink-50/30 dark:hover:bg-gray-800/30 transition-colors duration-200">
                            <td class="p-5 text-center">
                                @if($p->image)
                                    <img src="{{ asset('storage/' . $p->image) }}" class="w-14 h-14 rounded-2xl object-cover border border-pink-100/50 mx-auto shadow-sm transition transform hover:scale-110">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center mx-auto text-gray-400 border border-dashed border-gray-300 dark:border-gray-700">
                                        <i class="ph ph-image-square text-2xl"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="p-5">
                                <p class="font-bold text-gray-900 dark:text-white text-base">{{ $p->name }}</p>
                                <div class="flex items-center text-xs text-gray-500 mt-1">
                                    <i class="ph ph-info mr-1"></i>
                                    <span class="truncate w-48">{{ $p->description ?? 'Tanpa deskripsi aroma' }}</span>
                                </div>
                            </td>
                            <td class="p-5">
                                @if($p->category)
                                    <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-xs font-bold">{{ $p->category->name }}</span>
                                @else
                                    <span class="text-gray-400 italic text-xs">Tanpa Kategori</span>
                                @endif
                            </td>
                            <td class="p-5">
                                @if($p->discount_price)
                                    <p class="font-bold text-pink-600 text-base">Rp {{ number_format($p->discount_price, 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-400 line-through decoration-pink-300">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                                @else
                                    <p class="font-bold text-gray-800 dark:text-gray-200 text-base">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                                @endif
                            </td>
                            <td class="p-5 text-center">
                                <div class="inline-flex items-center space-x-1 font-bold {{ $p->stock <= 5 ? 'text-red-500 bg-red-50 dark:bg-red-900/20' : 'text-gray-700 dark:text-gray-300' }} px-3 py-1 rounded-lg">
                                    <i class="ph ph-stack"></i>
                                    <span>{{ $p->stock }}</span>
                                </div>
                            </td>
                            <td class="p-5 text-center">
                                @if($p->is_active)
                                    <span class="inline-flex items-center bg-green-100/80 text-green-700 px-3 py-1.5 rounded-xl text-xs font-bold border border-green-200/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse mr-2"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center bg-gray-100 text-gray-500 px-3 py-1.5 rounded-xl text-xs font-bold border border-gray-200/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-2"></span> Draft
                                    </span>
                                @endif
                            </td>
                            <td class="p-5 text-center">
                                <div class="flex justify-center items-center space-x-2">
                                    <button onclick="openEditModal({{ $p->id }}, '{{ addslashes($p->name) }}', '{{ addslashes($p->description) }}', {{ $p->price }}, {{ $p->discount_price ?? 'null' }}, {{ $p->stock }}, {{ $p->is_active }}, {{ $p->category_id ?? 'null' }})" 
                                            class="p-2.5 text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-all" title="Ubah Data">
                                        <i class="ph ph-pencil-simple-line text-xl"></i>
                                    </button>

                                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="inline-block" id="delete-form-{{ $p->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $p->id }})" class="p-2.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition-all" title="Hapus Produk">
                                            <i class="ph ph-trash text-xl"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="ph ph-folder-open text-6xl mb-4 opacity-20"></i>
                                    <p class="font-medium text-lg">Belum ada koleksi parfum.</p>
                                    <p class="text-sm">Klik "Tambah Parfum" untuk memulai stok Anda.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="productModal" class="fixed inset-0 z-[60] hidden bg-gray-900/60 backdrop-blur-md flex items-center justify-center overflow-y-auto px-4 py-8 transition-all duration-300">
        <div class="bg-white dark:bg-gray-900 border border-white/20 dark:border-gray-700/50 rounded-[2.5rem] shadow-2xl w-full max-w-2xl transform transition-all scale-95 opacity-0 duration-300" id="modalContent">
            
            <div class="p-8 sm:p-10">
                <div class="flex justify-between items-center mb-8 border-b border-gray-100 dark:border-gray-800 pb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-pink-600 text-white rounded-xl flex items-center justify-center shadow-md">
                            <i class="ph ph-sparkle text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-serif font-bold text-gray-900 dark:text-white" id="modalTitle">Tambah Parfum Baru</h3>
                    </div>
                    <button type="button" onclick="closeModal()" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-400 hover:text-red-500 transition-colors">
                        <i class="ph ph-x text-2xl"></i>
                    </button>
                </div>

                <form id="productForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="group">
                            <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="ph ph-tag mr-2 text-pink-500"></i> Nama Parfum
                            </label>
                            <input type="text" name="name" id="name" required class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all text-gray-900 dark:text-white" placeholder="Contoh: Baccarat Rouge">
                        </div>

                        <div>
                            <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="ph ph-squares-four mr-2 text-pink-500"></i> Kategori
                            </label>
                            <select name="category_id" id="category_id" required class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all text-gray-900 dark:text-white cursor-pointer">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="ph ph-text-align-left mr-2 text-pink-500"></i> Deskripsi Aroma
                        </label>
                        <textarea name="description" id="description" rows="3" class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all text-gray-900 dark:text-white" placeholder="Gambarkan nuansa aroma parfum ini..."></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="ph ph-money mr-2 text-pink-500"></i> Harga Asli (Rp)
                            </label>
                            <input type="number" name="price" id="price" required class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="ph ph-ticket mr-2 text-pink-500"></i> Harga Diskon
                            </label>
                            <input type="number" name="discount_price" id="discount_price" class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all text-gray-900 dark:text-white" placeholder="Opsional">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="ph ph-hand-coins mr-2 text-pink-500"></i> Stok
                            </label>
                            <input type="number" name="stock" id="stock" required class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 focus:ring-4 focus:ring-pink-500/10 focus:border-pink-500 outline-none transition-all text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="flex items-center text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                                <i class="ph ph-upload-simple mr-2 text-pink-500"></i> Visual Produk
                            </label>
                            <input type="file" name="image" id="image" accept="image/*" class="w-full px-2 text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:text-sm file:font-bold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100 cursor-pointer">
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-pink-50/50 dark:bg-gray-800/50 rounded-2xl border border-pink-100/50 dark:border-gray-700/50">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-6 h-6 text-pink-600 rounded-lg focus:ring-pink-500 border-gray-300 cursor-pointer transition-all">
                        <label for="is_active" class="ml-3 block text-sm font-bold text-gray-700 dark:text-gray-300 cursor-pointer italic">Publikasikan produk ke katalog utama sekarang</label>
                    </div>

                    <div class="pt-6 flex justify-end space-x-4 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" onclick="closeModal()" class="px-8 py-3.5 rounded-2xl font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 transition-all">Batal</button>
                        <button type="submit" class="px-10 py-3.5 rounded-2xl font-bold text-white bg-pink-600 hover:bg-pink-700 shadow-xl shadow-pink-500/20 transition-all transform active:scale-95 flex items-center">
                            <i class="ph ph-check-circle text-xl mr-2"></i> Simpan Koleksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal & Form Logic
        const modal = document.getElementById('productModal');
        const modalContent = document.getElementById('modalContent');
        const form = document.getElementById('productForm');
        const formMethod = document.getElementById('formMethod');
        const modalTitle = document.getElementById('modalTitle');

        function openAddModal() {
            form.reset();
            form.action = "{{ route('products.store') }}";
            formMethod.value = "POST";
            modalTitle.innerText = "Tambah Parfum Baru";
            document.getElementById('is_active').checked = true; // Default aktif saat tambah baru
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.replace('scale-95', 'scale-100');
                modalContent.classList.replace('opacity-0', 'opacity-100');
            }, 50);
        }

        // JS diperbarui untuk menerima categoryId
        function openEditModal(id, name, desc, price, disc, stock, isActive, categoryId) {
            form.action = `/admin/products/${id}`;
            formMethod.value = "PUT";
            modalTitle.innerText = "Ubah Detail Parfum";
            
            document.getElementById('name').value = name;
            document.getElementById('category_id').value = categoryId || '';
            document.getElementById('description').value = desc;
            document.getElementById('price').value = price;
            document.getElementById('discount_price').value = disc || '';
            document.getElementById('stock').value = stock;
            document.getElementById('is_active').checked = isActive === 1;
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.replace('scale-95', 'scale-100');
                modalContent.classList.replace('opacity-0', 'opacity-100');
            }, 50);
        }

        function closeModal() {
            modalContent.classList.replace('scale-100', 'scale-95');
            modalContent.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Koleksi?',
                text: "Item yang dihapus tidak dapat dipulihkan kembali dari katalog.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#db2777',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Hapus Permanen',
                cancelButtonText: 'Kembali',
                customClass: {
                    popup: 'rounded-[2rem] dark:bg-gray-900 dark:text-white',
                    title: 'font-serif font-bold text-2xl',
                }
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('delete-form-' + id).submit();
            });
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sempurna!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#db2777',
                timer: 2500,
                customClass: { popup: 'rounded-[2rem]' }
            });
        @endif
        
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                text: "Pastikan Anda sudah mengisi semua kolom wajib termasuk Kategori.",
                confirmButtonColor: '#db2777',
                customClass: { popup: 'rounded-[2rem]' }
            });
            // Buka kembali modal jika ada error validasi agar user tahu
            openAddModal();
        @endif
    </script>
</x-layout>