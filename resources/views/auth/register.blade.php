<x-auth-layout>
    <div class="text-center mb-8">
        <h2 class="text-3xl font-serif font-bold text-gray-900 dark:text-white">Daftar Akun</h2>
        <p class="text-pink-600 text-sm font-medium mt-2 uppercase tracking-widest">Bergabung dengan PerfumeLuxe</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Nama Lengkap</label>
            <input id="name" name="name" type="text" required class="mt-1 block w-full px-4 py-3 border border-pink-100 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition shadow-sm bg-white/50">
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Email Address</label>
            <input id="email" name="email" type="email" required class="mt-1 block w-full px-4 py-3 border border-pink-100 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition shadow-sm bg-white/50">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Password</label>
                <input id="password" name="password" type="password" required class="mt-1 block w-full px-4 py-3 border border-pink-100 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition shadow-sm bg-white/50">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Konfirmasi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full px-4 py-3 border border-pink-100 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition shadow-sm bg-white/50">
            </div>
        </div>

        <button type="submit" class="w-full py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-pink-600 hover:bg-pink-700 focus:outline-none transition-all transform hover:-translate-y-1">
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-6 text-center text-sm">
        <span class="text-gray-500">Sudah punya akun?</span>
        <a href="{{ route('login') }}" class="font-bold text-pink-600 hover:text-pink-500 ml-1">Masuk di sini</a>
    </div>
</x-auth-layout>