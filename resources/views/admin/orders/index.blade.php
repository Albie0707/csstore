<x-app-layout>
    <div class="flex min-h-screen bg-gray-50">
        {{-- SIDEBAR ADMIN --}}
        <aside class="w-64 bg-white border-r border-gray-100 fixed h-full z-50">
            <div class="p-8">
                <h2 class="text-2xl font-black text-gray-800 tracking-tighter italic mb-10 uppercase">CS_ADMIN</h2>
                <nav class="space-y-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 text-gray-400 font-bold hover:text-blue-600 transition">
                        <span class="text-xl">📊</span> Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="flex items-center gap-4 text-gray-400 font-bold hover:text-blue-600 transition">
                        <span class="text-xl">🛍️</span> Produk
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-4 text-blue-600 bg-blue-50 p-3 rounded-xl font-bold transition">
                        <span class="text-xl">📋</span> Kelola Pesanan
                    </a>
                </nav>
            </div>
            
            <div class="absolute bottom-10 left-0 w-full px-8">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 text-gray-400 font-bold hover:text-red-500 transition w-full text-left">
                        <span>↪️</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 ml-64 p-12">
            <h2 class="text-4xl font-black text-gray-800 mb-12 uppercase tracking-tighter italic">Kelola Pesanan Masuk</h2>

            <div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="p-8 text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Pelanggan</th>
                            <th class="p-8 text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Total</th>
                            <th class="p-8 text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Metode</th>
                            <th class="p-8 text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Status</th>
                            <th class="p-8 text-xs font-black text-gray-400 uppercase tracking-[0.2em] text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($orders as $order)
                        <tr class="hover:bg-blue-50/30 transition-colors duration-300">
                            <td class="p-8">
                                <p class="font-black text-gray-800 uppercase tracking-tight">{{ $order->user->name }}</p>
                                <p class="text-[10px] text-blue-500 font-bold mt-1 tracking-widest">{{ $order->nomor_pesanan }}</p>
                            </td>
                            <td class="p-8 font-black text-gray-700 italic">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="p-8">
                                <span class="px-3 py-1 bg-gray-100 rounded-lg text-[10px] font-black uppercase tracking-tighter text-gray-500">
                                    {{ $order->metode_pembayaran }}
                                </span>
                            </td>
                            <td class="p-8">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-600',
                                        'diproses' => 'bg-blue-100 text-blue-600',
                                        'selesai' => 'bg-green-100 text-green-600'
                                    ];
                                    $class = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-600';
                                @endphp
                                <span class="px-4 py-1.5 {{ $class }} rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-8">
                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex justify-center">
                                    @csrf @method('PATCH')
                                    @if($order->status == 'pending')
                                        <button name="status" value="diproses" class="bg-blue-600 text-white px-6 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all active:scale-95">Proses</button>
                                    @elseif($order->status == 'diproses')
                                        <button name="status" value="selesai" class="bg-green-500 text-white px-6 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-green-600 shadow-lg shadow-green-200 transition-all active:scale-95">Selesai</button>
                                    @else
                                        <span class="text-gray-300 italic text-[10px] font-bold uppercase tracking-widest">Closed</span>
                                    @endif
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</x-app-layout>