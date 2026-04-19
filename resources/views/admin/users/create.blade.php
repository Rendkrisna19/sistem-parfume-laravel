<x-layout>
    <div class="mb-8">
        <a href="{{ route('users.index') }}" class="text-gray-500 hover:text-pink-600 mb-2 inline-block transition"><i class="ph ph-arrow-left"></i> Kembali</a>
        <h1 class="text-3xl font-serif font-bold text-gray-900 dark:text-white">Tambah User Baru</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 p-8 max-w-2xl">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Email</label>
                <input type="email" name="email" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role Akses</label>
                <select name="role" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                </div>
            </div>

            <button type="submit" class="bg-gray-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-xl w-full">
                Simpan Data User
            </button>
        </form>
    </div>
</x-layout>