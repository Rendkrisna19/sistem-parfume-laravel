<x-auth-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf
        
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-md">
                <p class="text-sm text-red-700 font-medium">{{ $errors->first() }}</p>
            </div>
        @endif

        <div>
            <label for="email" class="block text-sm font-bold text-gray-700">Email Address</label>
            <div class="mt-1">
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="appearance-none block w-full px-4 py-3 border border-pink-200 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500 sm:text-sm transition duration-200">
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
            <div class="mt-1">
                <input id="password" name="password" type="password" required class="appearance-none block w-full px-4 py-3 border border-pink-200 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500 sm:text-sm transition duration-200">
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-pink-600 focus:ring-pink-500 border-gray-300 rounded cursor-pointer">
                <label for="remember" class="ml-2 block text-sm text-gray-900 cursor-pointer">Ingat Saya</label>
            </div>
            
            <div class="text-sm">
                <a href="#" class="font-bold text-pink-600 hover:text-pink-500 transition">Lupa password?</a>
            </div>
        </div>

        <div>
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition duration-300 transform hover:-translate-y-0.5">
                Masuk Sekarang
            </button>
        </div>
    </form>
    
    <div class="mt-8 text-center text-sm">
        <span class="text-gray-600">Belum punya akun?</span>
        <a href="{{ route('register') }}" class="font-bold text-pink-600 hover:text-pink-700 transition ml-1">Daftar di sini</a>
    </div>
</x-auth-layout>