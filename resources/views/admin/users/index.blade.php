<x-layout>
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-gray-900 dark:text-white">Manajemen User</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola data admin dan pelanggan sistem.</p>
        </div>
        <a href="{{ route('users.create') }}" class="bg-pink-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg flex items-center justify-center">
            <i class="ph ph-plus-circle text-xl mr-2"></i> Tambah User Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center">
            <i class="ph ph-check-circle text-2xl mr-3"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-6 flex items-center">
            <i class="ph ph-warning-circle text-2xl mr-3"></i> {{ session('error') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider border-b border-gray-100 dark:border-gray-700">
                        <th class="p-5 font-semibold">Nama Lengkap</th>
                        <th class="p-5 font-semibold">Email</th>
                        <th class="p-5 font-semibold">Role</th>
                        <th class="p-5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20 transition duration-200">
                            <td class="p-5 text-gray-900 dark:text-white font-medium flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                {{ $user->name }}
                            </td>
                            <td class="p-5 text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="p-5">
                                @if($user->role == 'admin')
                                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold">Admin</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">Customer</span>
                                @endif
                            </td>
                            <td class="p-5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition">
                                        <i class="ph ph-pencil-simple text-lg"></i>
                                    </a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition">
                                            <i class="ph ph-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout>