<x-app-layout>
    <div class="min-h-screen bg-gray-100 py-12 px-4">
        <div class="max-w-md mx-auto bg-white p-8 shadow-lg rounded-sm border-t-8 border-blue-600 relative overflow-hidden">
            
            {{-- Hiasan Lingkaran Struk di Bawah --}}
            <div class="absolute -bottom-2 left-0 right-0 flex justify-between px-1">
                @for($i=0; $i<20; $i++)
                    <div class="w-4 h-4 bg-gray-100 rounded-full"></div>
                @endfor
            </div>

            <div class="text-center mb-8">
                <h1 class="text-3xl font-black italic tracking-tighter text-gray-800">CS_STORE</h1>
                <p class="text-gray-400 text-xs uppercase tracking-widest mt-1 font-bold">Bukti Pembayaran Sah</p>
            </div>

            {{-- Detail Transaksi --}}
            <div class="space-y-3 text-sm border-b-2 border-dashed border-gray-100 pb-6 mb-6">
                <div class="flex justify-between text-gray-500">
                    <span>No. Pesanan:</span>
                    <span class="font-bold text-gray-800">{{ $order->nomor_pesanan }}</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Tanggal:</span>
                    <span class="font-bold text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Nama Pelanggan:</span>
                    <span class="font-bold text-gray-800 uppercase">{{ $order->user->name }}</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Metode Bayar:</span>
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded font-black text-[10px]">{{ $order->metode_pembayaran }}</span>
                </div>
            </div>

            {{-- Harga --}}
            <div class="text-center py-6">
                <p class="text-gray-400 text-xs font-bold uppercase mb-2">Total Bayar</p>
                <h2 class="text-5xl font-black text-gray-900 tracking-tighter">
                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                </h2>
                <div class="mt-4 inline-block px-4 py-1 bg-green-100 text-green-700 rounded-full font-bold text-xs">
                    ✓ PEMBAYARAN BERHASIL
                </div>
            </div>

            <div class="mt-10 space-y-3">
                <button onclick="window.print()" class="w-full py-4 bg-gray-800 text-white rounded-xl font-bold hover:bg-black transition shadow-lg">
                    🖨️ Cetak Struk
                </button>
                <a href="{{ route('dashboard') }}" class="block text-center w-full py-4 border-2 border-gray-100 text-gray-400 rounded-xl font-bold hover:bg-gray-50 transition">
                    Kembali ke Dashboard
                </a>
            </div>

            <p class="text-center text-[10px] text-gray-300 mt-12 italic">
                Terima kasih sudah jajan di CS_STORE!<br>Simpan struk ini sebagai bukti pengambilan barang.
            </p>
        </div>
    </div>
</x-app-layout>