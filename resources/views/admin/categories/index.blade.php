<x-layout>
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-gray-900 dark:text-white">Kategori Produk</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola kelompok aroma parfum Anda.</p>
        </div>
        <button onclick="openCreateModal()" class="bg-pink-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg flex items-center justify-center">
            <i class="ph ph-plus-circle text-xl mr-2"></i> Tambah Kategori
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center">
            <i class="ph ph-check-circle text-2xl mr-3"></i> {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 text-red-700 px-6 py-4 rounded-2xl mb-6 flex items-center">
            <i class="ph ph-warning-circle text-2xl mr-3"></i> Gagal! Nama kategori mungkin sudah digunakan atau kosong.
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider border-b border-gray-100 dark:border-gray-700">
                        <th class="p-5 font-semibold">Nama Kategori</th>
                        <th class="p-5 font-semibold">Slug (URL)</th>
                        <th class="p-5 font-semibold">Jumlah Produk</th>
                        <th class="p-5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20 transition duration-200">
                            <td class="p-5 text-gray-900 dark:text-white font-bold">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-pink-50 dark:bg-pink-900/30 text-pink-500 flex items-center justify-center">
                                        <i class="ph ph-tag text-lg"></i>
                                    </div>
                                    {{ $category->name }}
                                </div>
                            </td>
                            <td class="p-5 text-gray-500 font-mono text-sm">{{ $category->slug }}</td>
                            <td class="p-5 text-gray-600 dark:text-gray-300 font-bold">
                                <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-xs">{{ $category->products_count }} Produk</span>
                            </td>
                            <td class="p-5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openEditModal('{{ $category->id }}', '{{ addslashes($category->name) }}')" class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition" title="Edit">
                                        <i class="ph ph-pencil-simple text-lg"></i>
                                    </button>
                                    
                                    <form id="delete-form-{{ $category->id }}" action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('{{ $category->id }}')" class="w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition" title="Hapus">
                                            <i class="ph ph-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-gray-500">Belum ada kategori yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="createModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeCreateModal()"></div>
        
        <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-2xl w-full max-w-lg p-8 relative z-10 transform scale-95 opacity-0 transition-all duration-300" id="createModalContent">
            <h2 class="text-2xl font-serif font-bold text-gray-900 dark:text-white mb-6">Tambah Kategori</h2>
            
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Woody Intense" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeCreateModal()" class="flex-1 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold hover:bg-gray-200 dark:hover:bg-gray-600 transition">Batal</button>
                    <button type="submit" class="flex-[2] py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-pink-600 transition shadow-lg">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
        
        <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-2xl w-full max-w-lg p-8 relative z-10 transform scale-95 opacity-0 transition-all duration-300" id="editModalContent">
            <h2 class="text-2xl font-serif font-bold text-gray-900 dark:text-white mb-6">Edit Kategori</h2>
            
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Kategori</label>
                    <input type="text" id="editName" name="name" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold hover:bg-gray-200 dark:hover:bg-gray-600 transition">Batal</button>
                    <button type="submit" class="flex-[2] py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-pink-600 transition shadow-lg">Update Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // --- LOGIKA MODAL CREATE ---
        const createModal = document.getElementById('createModal');
        const createModalContent = document.getElementById('createModalContent');

        function openCreateModal() {
            createModal.classList.remove('hidden');
            setTimeout(() => {
                createModalContent.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

        function closeCreateModal() {
            createModalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                createModal.classList.add('hidden');
            }, 300);
        }

        // --- LOGIKA MODAL EDIT ---
        const editModal = document.getElementById('editModal');
        const editModalContent = document.getElementById('editModalContent');
        const editForm = document.getElementById('editForm');
        const editName = document.getElementById('editName');

        function openEditModal(id, name) {
            // Isi form dengan data lama
            editName.value = name;
            // Set action URL form agar menunjuk ke kategori yang tepat
            editForm.action = `/admin/categories/${id}`;

            // Tampilkan Modal
            editModal.classList.remove('hidden');
            setTimeout(() => {
                editModalContent.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

        function closeEditModal() {
            editModalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                editModal.classList.add('hidden');
            }, 300);
        }

        // --- LOGIKA MODAL DELETE (SWEETALERT) ---
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Kategori?',
                text: "Kategori akan dihapus, namun produk yang terkait tidak akan terhapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#db2777',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</x-layout>