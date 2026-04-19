<x-layout>
    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="bg-white rounded-[2.5rem] p-10 shadow-xl border border-pink-50">
            <div class="flex flex-col items-center">
                <div class="w-32 h-32 bg-pink-100 rounded-full flex items-center justify-center text-pink-600 border-4 border-white shadow-lg mb-6">
                    <i class="ph ph-user text-6xl"></i>
                </div>
                <h2 class="text-3xl font-serif font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-pink-600 font-medium italic">{{ $user->email }}</p>
                
                <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
                    <div class="p-6 bg-pink-50 rounded-3xl">
                        <p class="text-xs font-bold text-pink-400 uppercase tracking-widest mb-1">Status Member</p>
                        <p class="text-lg font-bold text-gray-800 uppercase">{{ $user->role }} Luxe</p>
                    </div>
                    <div class="p-6 bg-pink-50 rounded-3xl">
                        <p class="text-xs font-bold text-pink-400 uppercase tracking-widest mb-1">Bergabung Sejak</p>
                        <p class="text-lg font-bold text-gray-800">{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="mt-10 w-full space-y-4">
                    <a href="{{ route('orders.index') }}" class="block w-full text-center py-4 bg-gray-900 text-white rounded-2xl font-bold hover:bg-pink-600 transition">Riwayat Pesanan</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full py-4 text-red-500 font-bold hover:bg-red-50 rounded-2xl transition">Keluar dari Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>