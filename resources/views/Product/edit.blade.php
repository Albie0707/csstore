<x-app-layout>
    <div class="flex min-h-screen bg-white">
        
        <aside class="w-64 bg-white border-r border-gray-100 flex flex-col fixed h-full z-50">
            <div class="p-8">
                <h2 class="text-2xl font-bold tracking-tight mb-10 text-black uppercase">CS_STORE</h2>
                <nav class="space-y-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center text-gray-400 hover:text-gray-900 font-medium transition">
                        <span class="mr-3 text-xl">📊</span> Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="flex items-center text-blue-600 font-bold">
                        <span class="mr-3 text-xl">🛍️</span> Produk
                    </a>
                </nav>
            </div>
            
            <div class="mt-auto p-8 border-t border-gray-50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center text-gray-400 hover:text-red-500 font-bold transition w-full text-left">
                        <span class="mr-3 text-xl font-bold">↪️</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 ml-64 p-12 bg-white">
            <div class="max-w-3xl mx-auto">
                
                <div class="mb-10">
                    <h1 class="text-4xl font-bold text-gray-900">Edit Produk</h1>
                    <p class="text-gray-500 mt-2">Perbarui informasi produk: <span class="text-blue-600 font-bold">{{ $product->nama }}</span></p>
                </div>

                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" 
                      class="bg-white p-10 rounded-3xl border-2 border-gray-50 shadow-xl shadow-gray-100/50 space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-2">Nama Produk</label>
                                <input type="text" name="nama" value="{{ $product->nama }}" 
                                       class="w-full rounded-2xl border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all p-4 shadow-sm" required>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-2">Kategori</label>
                                    <select name="Kategori" class="w-full rounded-2xl border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 shadow-sm p-4">
                                        <option value="Makanan" {{ $product->Kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                        <option value="Minuman" {{ $product->Kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-2">Harga (Rp)</label>
                                    <input type="number" name="harga" value="{{ $product->harga }}" 
                                           class="w-full rounded-2xl border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 shadow-sm p-4 font-bold" required>
                                </div>
                            </div>

                            <div>
                                
                                
                            </div>
                        </div>

                        <div class="space-y-6">
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-2">Foto Produk</label>
                            
                            <div class="relative group">
                                <div class="w-full h-64 rounded-3xl overflow-hidden border-4 border-gray-50 shadow-inner bg-gray-50">
                                    @if($product->foto)
                                        <img src="{{ asset('storage/' . $product->foto) }}" class="w-full h-full object-cover shadow-sm">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 italic">No Image</div>
                                    @endif
                                </div>
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition rounded-3xl flex items-center justify-center">
                                    <p class="text-white font-bold text-xs uppercase">Foto Saat Ini</p>
                                </div>
                            </div>

                            <div>
                                <input type="file" name="foto" 
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                                <p class="mt-2 text-[10px] text-gray-400 italic font-bold">*Kosongkan jika tidak ingin mengganti gambar</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4 pt-8 border-t border-gray-100 mt-10">
                        <a href="{{ route('products.index') }}" 
                        class="px-8 py-4 bg-gray-50 text-gray-500 rounded-2xl font-black uppercase text-xs hover:bg-gray-100 transition tracking-widest">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-10 py-4 bg-blue-600 text-white rounded-2xl font-black uppercase text-xs hover:bg-blue-700 shadow-xl shadow-blue-200 transition tracking-widest">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>