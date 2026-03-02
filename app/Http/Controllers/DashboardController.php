<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order; // Wajib ada agar tidak error saat hitung omzet

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Hitung Statistik Produk (Gunakan huruf kecil 'kategori' agar sinkron dengan DB)
        $totalProduk = Product::count();
        $jumlahMakanan = Product::where('kategori', 'Makanan')->count();
        $jumlahMinuman = Product::where('kategori', 'Minuman')->count();

        // 2. DATA STATISTIK UNTUK ADMIN
        // Menghitung total uang dari semua pesanan yang statusnya sudah 'selesai'
        $totalOmzet = Order::where('status', 'selesai')->sum('total_harga');
        
        // Menghitung jumlah pesanan yang masih menunggu (pending)
        $pesananPending = Order::where('status', 'pending')->count();
        
        // Menghitung jumlah pesanan yang sudah sukses diselesaikan
        $pesananSelesai = Order::where('status', 'selesai')->count();

        // 3. Bangun Query Produk
        $query = Product::query();

        // 4. Filter Kategori (Hanya jalan jika user bukan Admin/Request ada kategori)
        $query->when($request->filled('kategori'), function ($q) use ($request) {
            return $q->where('kategori', $request->kategori);
        });

        // 5. Pencarian Nama
        $query->when($request->filled('search'), function ($q) use ($request) {
            return $q->where('nama', 'like', '%' . $request->search . '%');
        });

        // 6. Urutkan berdasarkan terbaru
        // Limit 8 untuk tampilan dashboard awal, 20 jika sedang mencari sesuatu
        $limit = ($request->filled('kategori') || $request->filled('search')) ? 20 : 8;
        $products = $query->latest()->limit($limit)->get();

        // 7. Kirim data ke view dashboard
        return view('dashboard', compact(
            'totalProduk',
            'jumlahMakanan',
            'jumlahMinuman',
            'totalOmzet',
            'pesananPending',
            'pesananSelesai',
            'products'
        ));
    }
}