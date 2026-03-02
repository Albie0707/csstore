<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('foto')->nullable();      // Untuk menyimpan nama file gambar
            $table->string('nama');                 // Nama produk
            $table->text('Deskripsi')->nullable();  // Keterangan produk
            $table->string('Kategori');            // Makanan atau Minuman
            $table->integer('harga');               // Harga produk
            $table->string('aksi')->nullable();     // Status atau aksi tambahan sesuai Figma
            $table->timestamps();                   // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};