<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan input data ke kolom berikut:
    protected $fillable = [
        'user_id',
        'nomor_pesanan',
        'total_harga',
        'metode_pembayaran',
        'status',
    ];

    // Relasi ke User agar Admin tahu siapa yang pesan
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}