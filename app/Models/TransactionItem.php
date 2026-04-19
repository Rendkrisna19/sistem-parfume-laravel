<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'product_name',
        'price',
        'qty'
    ];

    // Relasi balik ke Transaksi Induk
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    // Relasi ke data Produk asli (opsional, berguna jika nanti ingin menampilkan gambar produk di halaman struk)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}