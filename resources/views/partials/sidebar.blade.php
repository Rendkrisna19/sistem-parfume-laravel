<div id="sidebar-overlay" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-40 hidden md:hidden transition-opacity duration-300" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="fixed md:relative inset-y-0 left-0 z-50 w-72 h-screen flex flex-col shrink-0 bg-white/70 dark:bg-gray-900/70 backdrop-blur-xl border-r border-white/50 dark:border-gray-700/50 shadow-[4px_0_24px_rgba(0,0,0,0.02)] transition-transform duration-300 transform -translate-x-full md:translate-x-0">
    
    <div class="h-20 flex items-center justify-center border-b border-pink-100/50 dark:border-gray-700/50 shrink-0">
        <span class="text-3xl font-serif font-bold tracking-wide text-gray-800 dark:text-white drop-shadow-sm">
            Perfume<span class="text-pink-500 italic">Luxe</span>
        </span>
    </div>

    <nav class="flex-1 overflow-y-auto p-5 space-y-2 custom-scrollbar">
        <p class="px-3 text-[11px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3 mt-2">Utama</p>
        
        <a href="{{ url('admin') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->is('admin') ? 'bg-gradient-to-r from-pink-50 to-pink-100/50 dark:from-pink-900/40 dark:to-pink-900/10 text-pink-700 dark:text-pink-400 font-semibold shadow-sm border border-pink-200/50 dark:border-pink-800/30' : 'text-gray-600 dark:text-gray-400 hover:bg-white/60 dark:hover:bg-gray-800/50 hover:text-pink-600 dark:hover:text-pink-400 hover:shadow-sm font-medium' }}">
            <i class="ph ph-squares-four text-2xl mr-3 group-hover:scale-110 transition-transform duration-300"></i>
            Dashboard
        </a>

        <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('categories.*') ? 'bg-gradient-to-r from-pink-50 to-pink-100/50 text-pink-700 font-semibold shadow-sm border border-pink-200/50' : 'text-gray-600 hover:bg-white/60 hover:text-pink-600 hover:shadow-sm font-medium' }}">
    <i class="ph ph-tags text-2xl mr-3 group-hover:scale-110 transition-transform duration-300"></i>
    Kategori Produk
</a>
        
        <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-pink-50 to-pink-100/50 dark:from-pink-900/40 dark:to-pink-900/10 text-pink-700 dark:text-pink-400 font-semibold shadow-sm border border-pink-200/50 dark:border-pink-800/30' : 'text-gray-600 dark:text-gray-400 hover:bg-white/60 dark:hover:bg-gray-800/50 hover:text-pink-600 dark:hover:text-pink-400 hover:shadow-sm font-medium' }}">
            <i class="ph ph-package text-2xl mr-3 group-hover:scale-110 transition-transform duration-300"></i>
            Produk Parfum
        </a>
        
        <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('transactions.*') ? 'bg-gradient-to-r from-pink-50 to-pink-100/50 dark:from-pink-900/40 dark:to-pink-900/10 text-pink-700 dark:text-pink-400 font-semibold shadow-sm border border-pink-200/50 dark:border-pink-800/30' : 'text-gray-600 dark:text-gray-400 hover:bg-white/60 dark:hover:bg-gray-800/50 hover:text-pink-600 dark:hover:text-pink-400 hover:shadow-sm font-medium' }}">
            <i class="ph ph-credit-card text-2xl mr-3 group-hover:scale-110 transition-transform duration-300"></i>
            Transaksi
        </a>

        <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('reports.*') ? 'bg-gradient-to-r from-pink-50 to-pink-100/50 dark:from-pink-900/40 dark:to-pink-900/10 text-pink-700 dark:text-pink-400 font-semibold shadow-sm border border-pink-200/50 dark:border-pink-800/30' : 'text-gray-600 dark:text-gray-400 hover:bg-white/60 dark:hover:bg-gray-800/50 hover:text-pink-600 dark:hover:text-pink-400 hover:shadow-sm font-medium' }}">
            <i class="ph ph-chart-bar text-2xl mr-3 group-hover:scale-110 transition-transform duration-300"></i>
            Laporan
        </a>
        
        <p class="px-3 text-[11px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3 mt-8">Sistem</p>
        
        <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('users.*') ? 'bg-gradient-to-r from-pink-50 to-pink-100/50 dark:from-pink-900/40 dark:to-pink-900/10 text-pink-700 dark:text-pink-400 font-semibold shadow-sm border border-pink-200/50 dark:border-pink-800/30' : 'text-gray-600 dark:text-gray-400 hover:bg-white/60 dark:hover:bg-gray-800/50 hover:text-pink-600 dark:hover:text-pink-400 hover:shadow-sm font-medium' }}">
            <i class="ph ph-users text-2xl mr-3 group-hover:scale-110 transition-transform duration-500"></i>
            Manajemen User
        </a>
    </nav>

    <div class="shrink-0 p-5 mt-auto border-t border-white/50 dark:border-gray-700/50 bg-white/40 dark:bg-gray-900/40 backdrop-blur-md">
        <p class="text-[11px] text-center text-gray-500 dark:text-gray-400 font-medium leading-relaxed">
            &copy; {{ date('Y') }} Copyright Sistem<br>
            <span class="text-pink-600 dark:text-pink-500">PerfumeLuxe</span> - All rights reserved.
        </p>
    </div>
</aside>