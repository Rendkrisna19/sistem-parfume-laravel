<x-layout>
    <div class="mb-8">
        <a href="{{ route('users.index') }}" class="text-gray-500 hover:text-pink-600 mb-2 inline-block transition"><i class="ph ph-arrow-left"></i> Kembali</a>
        <h1 class="text-3xl font-serif font-bold text-gray-900 dark:text-white">Edit Data User</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 p-8 max-w-2xl">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role Akses</label>
                <select name="role" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white">
                    <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 my-8 pt-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Ganti Password</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">Biarkan kosong jika tidak ingin mengubah password saat ini.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password Baru</label>
                        <input type="password" name="password" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white" placeholder="Kosongkan jika tidak diganti">
                        @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-500 outline-none transition dark:text-white" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-gray-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-xl w-full">
                Perbarui Data User
            </button>
        </form>
    </div>
</x-layout>