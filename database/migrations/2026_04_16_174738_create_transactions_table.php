<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Rincian Harga
            $table->decimal('subtotal', 15, 2); // Total harga produk
            $table->decimal('shipping_cost', 15, 2)->default(0); // Ongkir dummy
            $table->decimal('grand_total', 15, 2); // Subtotal + Ongkir
            
            // Status Pesanan
            $table->enum('status', [
                'menunggu_bayar', 
                'sedang_dikemas', 
                'dikirim', 
                'sampai', 
                'batal', 
                'ditolak'
            ])->default('menunggu_bayar');
            
            // Midtrans Kebutuhan (Disiapkan untuk nanti)
            $table->string('snap_token')->nullable();
            
            // Batas waktu pembayaran (10 menit)
            $table->timestamp('expired_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};