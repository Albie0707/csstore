<x-app-layout>
    <div class="flex h-screen bg-white">
        {{-- SIDEBAR: Fixed di kiri agar navigasi tidak hilang saat scroll --}}
        <aside class="w-64 border-r border-gray-100 flex flex-col justify-between p-6 fixed h-full bg-white z-50">
            <div>
                <h2 class="text-2xl font-black text-gray-800 tracking-tighter italic mb-10 uppercase">CS_ADMIN</h2>
                <nav class="space-y-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center text-gray-400 hover:text-blue-600 font-bold group transition p-3 rounded-xl">
                        <span class="text-xl mr-3">📊</span> Dashboard
                    </a>

                    {{-- Menu Produk Sedang Aktif --}}
                    <a href="{{ route('products.index') }}" class="flex items-center text-blue-600 bg-blue-50 font-bold p-3 rounded-xl transition shadow-sm shadow-blue-100">
                        <span class="text-xl mr-3">🛍️</span> Produk 
                    </a>

                    <a href="{{ route('admin.orders.index') }}" class="flex items-center text-gray-400 hover:text-blue-600 font-bold group transition p-3 rounded-xl">
                        <span class="text-xl mr-3">📋</span> Kelola Pesanan
                    </a>
                </nav>
            </div>

            <div class="px-3 text-left">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 text-gray-400 font-bold hover:text-red-500 transition w-full p-3">
                        <span>↪️</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT: Diberi margin-left 64 agar sejajar dengan sidebar --}}
        <main class="flex-1 ml-64 p-10 overflow-y-auto bg-gray-50/30">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-10 gap-4">
                <h2 class="text-3xl font-black text-gray-800 tracking-tight uppercase italic underline decoration-blue-500 decoration-4">Daftar Produk</h2>
                
                <div class="flex flex-wrap items-center gap-3">
                    <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-2 bg-white p-2 rounded-2xl border border-gray-100 shadow-sm">
                        <select name="kategori" onchange="this.form.submit()" class="rounded-xl border-none bg-transparent text-sm font-bold focus:ring-0 text-gray-500 cursor-pointer">
                            <option value="">Semua Kategori</option>
                            <option value="Makanan" {{ request('kategori') == 'Makanan' ? 'selected' : '' }}>🍴 Makanan</option>
                            <option value="Minuman" {{ request('kategori') == 'Minuman' ? 'selected' : '' }}>🥤 Minuman</option>
                        </select>

                        <input type="text" name="search" placeholder="Cari nama produk..." value="{{ request('search') }}" 
                               class="rounded-xl border-none bg-transparent text-sm focus:ring-0 w-40 lg:w-48 font-medium">

                        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-black shadow-md hover:bg-blue-700 transition uppercase italic active:scale-95">
                            Cari
                        </button>
                    </form>

                    <a href="{{ route('products.create') }}" class="bg-gray-900 hover:bg-black text-white px-6 py-3 rounded-2xl font-black text-sm shadow-xl transition whitespace-nowrap flex items-center gap-2 active:scale-95">
                        <span>+</span> TAMBAH PRODUK
                    </a>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-[2.5rem] shadow-sm overflow-hidden mb-10">
                <table class="min-w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-8 py-5 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Foto</th>
                            <th class="px-8 py-5 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Nama Produk</th>
                            <th class="px-8 py-5 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Kategori</th>
                            <th class="px-8 py-5 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Harga</th>
                            <th class="px-8 py-5 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-left">
                        @forelse($products as $product)
                        <tr class="hover:bg-blue-50/30 transition-colors duration-300">
                            <td class="px-8 py-4">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-white shadow-sm ring-1 ring-gray-100">
                                    @if($product->foto)
                                        <img src="{{ asset('storage/' . $product->foto) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-100 flex items-center justify-center text-[8px] text-gray-400 font-black uppercase italic">No Photo</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-4 font-bold text-gray-800 tracking-tight">{{ $product->nama }}</td>
                            <td class="px-8 py-4">
                                {{-- Memanggil 'Kategori' dengan K besar sesuai database kamu --}}
                                <span class="px-4 py-1.5 bg-gray-100 text-gray-600 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">
                                    {{ $product->Kategori ?? 'UNSET' }}
                                </span>
                            </td>
                            <td class="px-8 py-4 font-black ytext-blue-600 text-xl italic tracking-tighter">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-8 py-4 text-center">
                                <div class="flex justify-center items-center gap-3">
                                    <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-5 py-2 rounded-xl text-[10px] font-black tracking-widest transition uppercase shadow-sm active:scale-95">
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white px-5 py-2 rounded-xl text-[10px] font-black tracking-widest transition uppercase shadow-sm active:scale-95">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center text-gray-400 font-bold italic text-lg bg-white">
                                <span class="text-5xl block mb-4">🏜️</span>
                                Belum ada produk nih...
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</x-app-layout>