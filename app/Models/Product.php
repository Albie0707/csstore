<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     * Sesuaikan dengan migration yang kita buat sebelumnya.
     */
    protected $fillable = [
        'foto',
        'nama',
        'Deskripsi',
        'Kategori',
        'harga',
        'aksi',
    ];
}