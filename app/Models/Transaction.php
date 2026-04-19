<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Menambahkan kolom alamat yang baru saja kita migrasikan
    protected $fillable = [
        'invoice_number', 
        'user_id', 
        'name', 
        'phone', 
        'province', 
        'city', 
        'address', 
        'postal_code',
        'subtotal', 
        'shipping_cost', 
        'grand_total', 
        'status', 
        'snap_token', 
        'expired_at'
    ];

    // Mengubah string tanggal menjadi instance Carbon otomatis
    protected $casts = [
        'expired_at' => 'datetime',
    ];

    // Relasi ke User pemesan
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Rincian Barang (Satu transaksi punya banyak barang pesanan)
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}