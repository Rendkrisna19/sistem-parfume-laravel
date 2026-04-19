<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mengecek apakah email admin sudah ada agar tidak duplikat saat di-seed ulang
        if (!User::where('email', 'admin@perfumeluxe.com')->exists()) {
            User::create([
                'name' => 'Administrator PerfumeLuxe',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'), // Silakan ganti dengan password yang lebih kuat nanti
                'role' => 'admin',
                'email_verified_at' => now(), // Otomatis terverifikasi
            ]);
        }
    }
}