<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // 1. Daftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'product_id',
        'jumlah',
    ];

    /**
     * 2. Relasi ke Product
     * Jadi kita bisa panggil $cart->product->nama
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * 3. Relasi ke User
     * Jadi kita tahu keranjang ini milik siapa
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}