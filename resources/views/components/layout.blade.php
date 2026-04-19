<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Perfume Luxe') }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        pink: {
                            50: '#fdf2f8', 100: '#fce7f3', 500: '#ec4899', 600: '#db2777', 700: '#be185d', 900: '#831843', 950: '#500724',
                        }
                    }
                }
            }
        }

        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 antialiased font-sans transition-colors duration-300">

    <div class="flex h-screen w-full overflow-hidden">
        
        {{-- LOGIKA SIDEBAR: Hanya muncul jika User adalah Admin DAN rute bukan Katalog/Customer --}}
        @auth
            @if(Auth::user()->role === 'admin' && (request()->is('admin*') || request()->is('products*') || request()->is('transactions*')))
                @include('partials.sidebar')
            @endif
        @endauth

        <div class="relative flex flex-col flex-1 w-full min-w-0 overflow-hidden">
            
            {{-- LOGIKA HEADER: Jika Admin pakai Header Panel, Jika Customer pakai Nav-Customer --}}
            @auth
                @if(Auth::user()->role === 'admin' && (request()->is('admin*') || request()->is('products*') || request()->is('transactions*')))
                    @include('partials.header')
                @else
                    @include('partials.nav-customer')
                @endif
            @else
                {{-- Guest/Belum Login --}}
                @include('partials.nav-customer')
            @endauth

            <main class="flex-1 w-full overflow-y-auto overflow-x-hidden">
                {{-- Jika di halaman admin kasih padding, jika katalog biarkan full --}}
                <div class="{{ (request()->is('admin*') || request()->is('products*') || request()->is('transactions*')) ? 'p-4 md:p-6 lg:p-8' : '' }}">
                    {{ $slot }}
                </div>
            </main>

        </div>
    </div>

    {{-- Overlay hanya untuk Admin Sidebar --}}
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 md:hidden transition-opacity"></div>

    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script>
        // Script Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            if(sidebar) {
                sidebar.classList.toggle('-translate-x-full');
                sidebarOverlay.classList.toggle('hidden');
            }
        }

        // Script Theme (Dark/Light)
        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('theme-icon');
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.theme = 'light';
                if(icon) icon.className = "ph ph-moon text-xl";
            } else {
                html.classList.add('dark');
                localStorage.theme = 'dark';
                if(icon) icon.className = "ph ph-sun text-xl";
            }
        }

        // Script Cart Notification (Global Sinkronisasi)
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('perfume_cart')) || [];
            const countBadge = document.getElementById('cart-count');
            
            // Cek jika elemen cart-count ada di halaman (ada di dalam nav-customer)
            if (countBadge) {
                // Hitung total kuantitas barang
                const totalItems = cart.reduce((sum, item) => sum + parseInt(item.qty), 0);
                
                if (totalItems > 0) {
                    countBadge.innerText = totalItems;
                    countBadge.classList.remove('hidden');
                } else {
                    countBadge.classList.add('hidden');
                }
            }
        }

        // Selalu perbarui notifikasi keranjang setiap kali halaman atau layout dirender
        document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
</body>
</html>