<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. Menampilkan Halaman Keranjang
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $totalHarga = $cartItems->sum(function($item) {
            return $item->product->harga * $item->jumlah;
        });

        return view('cart.index', compact('cartItems', 'totalHarga'));
    }

    // 2. Tambah ke Keranjang
    public function store(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $request->product_id)
                    ->first();

        if ($cart) {
            $cart->increment('jumlah');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'jumlah' => 1,
            ]);
        }

        return redirect()->back()->with('success', 'Produk masuk keranjang!');
    }

    // 3. Tambah Jumlah (+)
    public function increment($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->increment('jumlah');
        return redirect()->back();
    }

    // 4. Kurangi Jumlah (-)
    public function decrement($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($cart->jumlah > 1) {
            $cart->decrement('jumlah');
        } else {
            $cart->delete();
        }
        return redirect()->back();
    }

    // 5. Hapus Produk
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->delete();
        return redirect()->back()->with('success', 'Barang dihapus.');
    }

    // 6. Logika Checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:QRIS,TUNAI'
        ]);

        $userId = Auth::id();
        $cartItems = Cart::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Keranjang kosong!');
        }

        $total = $cartItems->sum(fn($item) => $item->product->harga * $item->jumlah);

        $order = Order::create([
            'user_id' => $userId,
            'nomor_pesanan' => 'ORD-' . strtoupper(uniqid()),
            'total_harga' => $total,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'pending',
        ]);

        Cart::where('user_id', $userId)->delete();

        if ($request->metode_pembayaran === 'QRIS') {
            return redirect()->route('cart.payment', $order->id);
        }

        return redirect()->route('cart.receipt', $order->id)->with('success', 'Pesanan Tunai Berhasil!');
    }

    // 7. Tampilan Barcode
    public function payment($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('cart.payment', compact('order'));
    }

    // 8. Tampilan Struk
    public function receipt($id)
    {
        $order = Order::with('user')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('cart.receipt', compact('order'));
    }

    // 9. RIWAYAT BELANJA (Baru!)
    public function history()
    {
        // Mengambil semua pesanan user ini, diurutkan dari yang paling baru
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        
        return view('cart.history', compact('orders'));
    }
}