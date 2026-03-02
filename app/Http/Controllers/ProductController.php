<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk dengan fitur Filter & Search
     */
    public function index(Request $request)
    {
        $query = Product::latest();

        // Fitur Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('Kategori', $request->kategori);
        }

        // Fitur Pencarian Nama
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();

        return view('Product.index', compact('products'));
    }

    public function create()
    {
        return view('Product.create');
    }

    /**
     * Menyimpan data produk ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'foto'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nama'      => 'required|string|max:255',
            'Kategori'  => 'required|in:Makanan,Minuman',
            'harga'     => 'required|numeric|min:0',
            'Deskripsi' => 'nullable|string',
        ]);

        // Proses Upload Foto
        $fotoPath = $request->file('foto')->store('products', 'public');

        Product::create([
            'foto'      => $fotoPath,
            'nama'      => $request->nama,
            'Deskripsi' => $request->Deskripsi,
            'Kategori'  => $request->Kategori,
            'harga'     => $request->harga,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('Product.edit', compact('product'));
    }

    /**
     * Memperbarui data produk
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|max:255',
            'Kategori'  => 'required|in:Makanan,Minuman',
            'harga'     => 'required|numeric|min:0',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'Deskripsi' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'Kategori', 'harga', 'Deskripsi']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
            }
            // Simpan foto baru
            $data['foto'] = $request->file('foto')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk beserta fotonya
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        // Hapus file fisik foto agar storage tidak penuh
        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }
        
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}