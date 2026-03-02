<x-app-layout>
    <div class="flex min-h-screen bg-white" x-data="{ showCheckout: false, metode: '' }">
        
        <aside class="w-64 bg-white border-r border-gray-100 fixed h-full z-50">
            <div class="p-8">
                <h2 class="text-2xl font-black text-gray-800 tracking-tighter italic mb-10 uppercase">CS_STORE</h2>
                <nav class="space-y-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 text-gray-400 font-bold hover:text-blue-600 transition">
                        <span class="text-xl">📊</span> Dashboard
                    </a>
                </nav>
            </div>
        </aside>

        <main class="flex-1 ml-64 bg-white">
            <div class="bg-blue-600 p-4 flex justify-between items-center text-white font-bold sticky top-0 z-40">
                <a href="{{ route('dashboard') }}" class="text-2xl hover:scale-110 transition">〈</a>
                <h2 class="text-xl tracking-tight">Keranjang Belanja</h2>
                <button class="text-sm font-medium hover:underline">Hapus Semua</button>
            </div>

            <div class="p-8 max-w-5xl mx-auto">
                @forelse($cartItems as $item)
                <div class="flex flex-col md:flex-row gap-6 border border-gray-100 p-6 rounded-2xl mb-6 shadow-sm">
                    <div class="w-full md:w-56 h-40 bg-pink-100 p-2 rounded-2xl">
                        <img src="{{ asset('storage/' . $item->product->foto) }}" class="w-full h-full object-cover rounded-xl shadow-sm">
                    </div>
                    
                    <div class="flex-1 flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">{{ $item->product->nama }}</h3>
                                <p class="text-blue-600 font-black text-xl mt-1">
                                    Rp {{ number_format($item->product->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-6">
                                <div class="flex items-center border-2 border-gray-100 rounded-xl overflow-hidden bg-gray-50">
                                    <form action="{{ route('cart.decrement', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 hover:bg-gray-200 font-bold">-</button>
                                    </form>
                                    <span class="px-6 py-2 bg-white font-bold border-x-2 border-gray-100">{{ $item->jumlah }}</span>
                                    <form action="{{ route('cart.increment', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 hover:bg-gray-200 font-bold">+</button>
                                    </form>
                                </div>

                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:scale-110 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-gray-50 flex justify-between items-end">
                            <span class="text-gray-400 font-bold uppercase text-sm tracking-widest">Subtotal:</span>
                            <span class="text-3xl font-black text-gray-900 italic">
                                Rp {{ number_format($item->product->harga * $item->jumlah, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-20 bg-gray-50 rounded-3xl">
                    <span class="text-6xl">🛒</span>
                    <p class="mt-4 text-gray-500 font-bold text-xl">Keranjang kosong!</p>
                </div>
                @endforelse

                @if($cartItems->count() > 0)
                <div class="mt-16 border-t-2 border-gray-100 pt-10">
                    <div class="flex justify-between items-center mb-12">
                        <span class="text-3xl font-black text-gray-900 tracking-tighter">TOTAL HARGA :</span>
                        <span class="text-4xl font-black text-blue-600 italic">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>

                    {{-- MODAL / PILIHAN PEMBAYARAN --}}
                    <div x-show="showCheckout" x-transition class="mb-10 p-8 bg-gray-50 rounded-3xl border-2 border-blue-100">
                        <h3 class="text-xl font-bold mb-6 text-center">Pilih Metode Pembayaran</h3>
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-2 gap-6 mb-8">
                                <label class="cursor-pointer group">
                                    <input type="radio" name="metode_pembayaran" value="QRIS" x-model="metode" class="hidden" required>
                                    <div :class="metode == 'QRIS' ? 'border-blue-600 bg-blue-50' : 'border-gray-200 bg-white'" class="border-2 p-6 rounded-2xl text-center transition group-hover:border-blue-300">
                                        <span class="text-4xl block mb-2">📸</span>
                                        <span class="font-bold">QRIS / E-Wallet</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="metode_pembayaran" value="TUNAI" x-model="metode" class="hidden">
                                    <div :class="metode == 'TUNAI' ? 'border-blue-600 bg-blue-50' : 'border-gray-200 bg-white'" class="border-2 p-6 rounded-2xl text-center transition group-hover:border-blue-300">
                                        <span class="text-4xl block mb-2">💵</span>
                                        <span class="font-bold">Tunai (Kasir)</span>
                                    </div>
                                </label>
                            </div>
                            <button type="submit" class="w-full py-4 bg-green-500 text-white rounded-xl font-black text-xl shadow-lg hover:bg-green-600 transition">
                                KONFIRMASI PEMBAYARAN
                            </button>
                        </form>
                    </div>

                    <div class="grid grid-cols-2 gap-6" x-show="!showCheckout">
                        <a href="{{ route('dashboard') }}" class="py-5 border-4 border-blue-500 text-blue-500 text-center rounded-2xl font-black text-xl hover:bg-blue-50 transition">
                            Lanjut Belanja
                        </a>
                        <button @click="showCheckout = true" class="py-5 bg-blue-600 text-white rounded-2xl font-black text-xl shadow-lg hover:bg-blue-700 transition">
                            Checkout Sekarang
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>
</x-app-layout>