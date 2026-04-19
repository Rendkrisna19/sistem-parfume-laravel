<header class="h-20 bg-white/80 dark:bg-gray-950/80 backdrop-blur-md border-b border-pink-100 dark:border-gray-800 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-30 shadow-sm transition-colors duration-300">
    
    <div class="flex items-center">
        <button onclick="toggleSidebar()" class="md:hidden p-2 mr-3 text-gray-600 dark:text-gray-300 rounded-lg hover:bg-pink-50 dark:hover:bg-gray-800 focus:outline-none transition">
            <i class="ph ph-list text-2xl"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800 dark:text-white hidden sm:block">Panel Utama</h1>
    </div>
    
    <div class="flex items-center space-x-3 sm:space-x-5">
        <button onclick="toggleTheme()" class="p-2.5 bg-gray-100 dark:bg-gray-800 rounded-full text-gray-600 dark:text-gray-300 hover:text-pink-600 dark:hover:text-pink-400 transition shadow-inner flex items-center justify-center">
            <i id="theme-icon" class="ph ph-moon text-xl"></i>
        </button>

        <div class="h-8 w-px bg-gray-200 dark:bg-gray-700 mx-2"></div>

        <div class="flex items-center space-x-3">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold text-gray-800 dark:text-white">{{ Auth::user()->name ?? 'Administrator' }}</p>
                <p class="text-xs text-pink-600 font-semibold uppercase">{{ Auth::user()->role ?? 'Admin' }}</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-pink-100 dark:bg-pink-900/50 flex items-center justify-center text-pink-600 border border-pink-200 dark:border-pink-800">
                <i class="ph ph-user text-xl"></i>
            </div>
        </div>
        
        @auth
        <form method="POST" action="{{ route('logout') }}" class="ml-2">
            @csrf
            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition flex items-center justify-center" title="Keluar">
                <i class="ph ph-sign-out text-2xl"></i>
            </button>
        </form>
        @endauth
    </div>
</header>

<script>
    function updateThemeIcon() {
        const themeIcon = document.getElementById('theme-icon');
        if (document.documentElement.classList.contains('dark')) {
            themeIcon.classList.remove('ph-moon');
            themeIcon.classList.add('ph-sun');
        } else {
            themeIcon.classList.remove('ph-sun');
            themeIcon.classList.add('ph-moon');
        }
    }

    // Panggil sekali saat halaman dimuat untuk menyesuaikan icon dengan status auto-save
    document.addEventListener('DOMContentLoaded', updateThemeIcon);

    function toggleTheme() {
        const html = document.documentElement;
        if (html.classList.contains('dark')) {
            html.classList.remove('dark');
            // Menyimpan pilihan mode terang ke LocalStorage
            localStorage.setItem('theme', 'light');
        } else {
            html.classList.add('dark');
            // Menyimpan pilihan mode gelap ke LocalStorage
            localStorage.setItem('theme', 'dark');
        }
        updateThemeIcon();
    }
</script>