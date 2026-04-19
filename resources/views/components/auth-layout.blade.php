<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autentikasi - Perfume Luxe</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        pink: {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            500: '#ec4899',
                            600: '#db2777',
                            700: '#be185d',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-white to-pink-100 text-gray-800 antialiased min-h-screen">
    <div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative">
        
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
            <div class="absolute top-1/2 right-10 w-72 h-72 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md z-10">
            <h2 class="mt-6 text-center text-4xl font-serif font-extrabold text-gray-900 tracking-tight">
                Perfume<span class="text-pink-600 italic">Luxe</span>
            </h2>
            <p class="mt-2 text-center text-sm text-pink-700 font-medium tracking-wide uppercase mt-3">
                Sistem Penjualan & Pembayaran
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md z-10">
            <div class="bg-white/60 backdrop-blur-xl py-8 px-4 shadow-[0_8px_30px_rgb(219,39,119,0.1)] border border-white/50 sm:rounded-3xl sm:px-10">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>