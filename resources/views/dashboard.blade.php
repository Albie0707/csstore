<x-app-layout>
    {{-- Ambil jumlah keranjang asli dari database --}}
    @php
        $realCartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('jumlah');
    @endphp

    <div x-data="{ sidebarOpen: false, cartCount: {{ $realCartCount }} }" class="min-h-screen bg-white flex flex-col md:flex-row relative">
        
        {{-- MOBILE HEADER --}}
        <div class="md:hidden bg-white border-b p-4 flex justify-between items-center sticky top-0 z-[60]">
            <h1 class="text-lg font-black italic">CS_STORE</h1>
            <button @click="sidebarOpen = !sidebarOpen" class="text-2xl p-2">☰</button>
        </div>

        {{-- SIDEBAR --}}
        <aside 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
            class="w-64 bg-white border-r border-gray-100 fixed md:sticky inset-y-0 left-0 z-50 transform transition-transform duration-300 ease-in-out h-screen flex flex-col">
            
            <div class="p-8 flex-1">
                <h2 class="hidden md:block text-xl font-black text-gray-800 tracking-tighter italic mb-10">
                    {{ auth()->user()->role === 'admin' ? 'CS_ADMIN' : 'CS_STORE' }}
                </h2>
                
                <nav class="space-y-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50' : 'text-gray-400' }} p-3 rounded-xl font-bold transition">
                        <span class="text-xl">📊</span> Produk
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('products.index') }}" class="flex items-center gap-4 {{ request()->routeIs('products.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-400' }} p-3 rounded-xl font-bold transition">
                            <span class="text-xl">🛍️</span> Produk
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-4 {{ request()->routeIs('admin.orders.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-400' }} p-3 rounded-xl font-bold transition">
                            <span class="text-xl">📋</span> Kelola Pesanan
                        </a>
                    @else
                        <a href="{{ route('cart.history') }}" class="flex items-center gap-4 {{ request()->routeIs('cart.history') ? 'text-blue-600 bg-blue-50' : 'text-gray-400' }} p-3 rounded-xl font-bold transition">
                             <span class="text-xl">📜</span> Riwayat Belanja
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-8 text-left border-t border-gray-50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 text-gray-400 font-bold hover:text-red-500 transition w-full">
                        <span>↪️</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 p-6 md:p-10 lg:p-12 min-w-0 bg-gray-50/30 overflow-y-auto">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" class="bg-green-500 text-white p-4 rounded-2xl mb-8 font-bold shadow-lg flex justify-between items-center transition-all duration-500">
                    <p>✨ {{ session('success') }}</p>
                    <button @click="show = false">✕</button>
                </div>
            @endif

            {{-- ADMIN STAT CARDS --}}
            @if(auth()->user()->role === 'admin')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-5 rounded-3xl shadow-xl shadow-green-100 text-white relative overflow-hidden group">
                        <p class="text-green-100 text-[9px] font-black uppercase tracking-widest mb-1">Total Omzet</p>
                        <h3 class="text-xl font-black italic tracking-tighter">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
                        <span class="absolute -right-2 -bottom-2 text-5xl opacity-20">💰</span>
                    </div>

                    <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                        <p class="text-yellow-600 text-[9px] font-black uppercase tracking-widest mb-1">Butuh Proses</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tighter">{{ $pesananPending }}</h3>
                    </div>

                    <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                        <p class="text-green-600 text-[9px] font-black uppercase tracking-widest mb-1">Selesai</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tighter">{{ $pesananSelesai }}</h3>
                    </div>

                    <div class="bg-white border border-gray-100 p-5 rounded-3xl shadow-sm">
                        <p class="text-blue-600 text-[9px] font-black uppercase tracking-widest mb-1">Total Produk</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tighter">{{ $totalProduk }}</h3>
                    </div>
                </div>
                
                <h2 class="text-lg font-black text-gray-800 tracking-tighter italic uppercase underline decoration-blue-500 decoration-2 mb-4">Monitoring Toko</h2>
                <p class="text-sm text-gray-500 mb-10">Halo, Admin <strong>{{ auth()->user()->name }}</strong>! </p>

            @else
                {{-- USER HEADER & SEARCH --}}
                <div class="mb-10">
                    <p class="text-sm text-gray-500 mb-2">Selamat datang kembali,</p>
                    <h2 class="text-2xl font-black text-gray-800 tracking-tighter italic mb-8">
                        {{ auth()->user()->name }}! 
                    </h2>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <form action="{{ route('dashboard') }}" method="GET" class="w-full sm:flex-1 flex flex-col sm:flex-row items-center gap-3">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu..." 
                                   class="flex-1 border-gray-200 rounded-2xl py-3 px-5 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                            
                            <select name="kategori" onchange="this.form.submit()" 
                                    class="w-full sm:w-48 border-gray-200 rounded-2xl py-3 px-5 shadow-sm focus:ring-blue-500 text-sm font-bold text-gray-600 bg-white cursor-pointer">
                                <option value="">Semua Menu</option>
                                <option value="Makanan" {{ request('kategori') == 'Makanan' ? 'selected' : '' }}>🍴 Makanan</option>
                                <option value="Minuman" {{ request('kategori') == 'Minuman' ? 'selected' : '' }}>🥤 Minuman</option>
                            </select>

                            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-8 py-3 rounded-2xl font-black shadow-md hover:bg-blue-700 transition active:scale-95 uppercase italic text-xs">CARI</button>
                            
                            {{-- TOMBOL RESET USER (BARU!) --}}
                            @if(request('kategori') || request('search'))
                                <a href="{{ route('dashboard') }}" 
                                   class="w-full sm:w-auto bg-red-50 text-red-500 px-6 py-3 rounded-2xl font-black shadow-sm hover:bg-red-500 hover:text-white transition text-center text-xs uppercase italic active:scale-95">
                                    ✕ RESET
                                </a>
                            @endif
                        </form>
                        
                        <a href="{{ route('cart.index') }}" class="relative cursor-pointer self-end sm:self-auto group shrink-0">
                            <div class="bg-white border-4 border-blue-600 p-3 rounded-2xl shadow-sm">
                                <span class="text-2xl">🛒</span>
                            </div>
                            <template x-if="cartCount > 0">
                                <span x-text="cartCount" class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-black w-6 h-6 flex items-center justify-center rounded-full border-2 border-white animate-bounce"></span>
                            </template>
                        </a>
                    </div>
                </div>
            @endif

            <h3 class="text-lg font-black text-gray-800 mb-8 tracking-tighter uppercase italic underline decoration-blue-500 decoration-2">
                {{ request('kategori') ? 'Menu ' . request('kategori') : 'Produk Populer' }}
            </h3>

            {{-- PRODUCT GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 md:gap-8">
                @forelse($products as $product)
                <div class="bg-white border border-gray-100 rounded-[2.5rem] overflow-hidden flex flex-col shadow-sm hover:shadow-xl transition-all duration-500 group">
                    <div class="p-4 h-48 md:h-52 overflow-hidden bg-gray-50 relative">
                        <img src="{{ asset('storage/' . $product->foto) }}" class="w-full h-full object-cover rounded-2xl group-hover:scale-110 transition duration-500">
                        <span class="absolute top-6 left-6 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[9px] font-black uppercase text-blue-600 border border-blue-50">
                            {{ $product->Kategori }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between text-left">
                        <div>
                            <h4 class="text-gray-800 text-sm font-bold mb-1 leading-tight">{{ $product->nama }}</h4>
                            <p class="text-blue-600 text-lg font-black italic tracking-tighter">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-50 flex justify-between items-center">
                            @if(auth()->user()->role !== 'admin')
                                <form action="{{ route('cart.add') }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="w-full bg-gray-900 hover:bg-blue-600 text-white py-2.5 rounded-2xl text-[11px] font-black transition-all active:scale-95 flex justify-center items-center gap-2">
                                        🛒 TAMBAH
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('products.edit', $product->id) }}" class="flex-1 text-center bg-blue-50 text-blue-600 py-2 rounded-2xl text-[10px] font-black border border-blue-100 uppercase tracking-widest">Edit Produk</a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-20 text-center bg-white rounded-3xl border border-dashed border-gray-200">
                    <p class="text-gray-400 font-bold italic text-sm">🏜️ Menu tidak ditemukan...</p>
                </div>
                @endforelse
            </div>
        </main>
    </div>
</x-app-layout>