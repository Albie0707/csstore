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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Menghubungkan pesanan ke user yang membeli
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Nomor unik pesanan (misal: ORD-6587ABC)
            $table->string('nomor_pesanan')->unique();
            
            // Total yang harus dibayar
            $table->integer('total_harga');
            
            // Menyimpan metode (QRIS atau TUNAI)
            $table->string('metode_pembayaran');
            
            // Status pesanan untuk pantauan Admin
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};