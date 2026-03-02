<x-app-layout>
    <div class="flex min-h-screen bg-gray-50">
        {{-- SIDEBAR USER --}}
        <aside class="w-64 bg-white border-r border-gray-100 fixed h-full z-50">
            <div class="p-8">
                <h2 class="text-2xl font-black text-gray-800 tracking-tighter italic mb-10 uppercase">CS_STORE</h2>
                <nav class="space-y-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 text-gray-400 font-bold hover:text-blue-600 transition p-3">
                        <span class="text-xl">📊</span> Produk
                    </a>
                    <a href="{{ route('cart.history') }}" class="flex items-center gap-4 text-blue-600 bg-blue-50 p-3 rounded-xl font-bold transition">
                        <span class="text-xl">📜</span> Riwayat Belanja
                    </a>
                </nav>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 ml-64 p-12">
            <h2 class="text-4xl font-black text-gray-800 mb-12 uppercase tracking-tighter italic">Pesanan Saya</h2>

            <div class="grid gap-6">
                @forelse($orders as $order)
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center group hover:shadow-md transition">
                        <div class="flex items-center gap-6">
                            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl shadow-inner">
                                🛍️
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-800 tracking-tight">{{ $order->nomor_pesanan }}</h3>
                                <p class="text-gray-400 font-bold text-xs uppercase tracking-widest mt-1">
                                    {{ $order->created_at->format('d M Y • H:i') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col items-center md:items-end gap-4 mt-6 md:mt-0">
                            <div class="flex items-center gap-4">
                                {{-- Badge Status --}}
                                @php
                                    $statusColor = [
                                        'pending' => 'bg-yellow-100 text-yellow-600',
                                        'diproses' => 'bg-blue-100 text-blue-600',
                                        'selesai' => 'bg-green-100 text-green-600'
                                    ][$order->status] ?? 'bg-gray-100 text-gray-600';
                                @endphp
                                <span class="px-4 py-1.5 {{ $statusColor }} rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">
                                    {{ $order->status }}
                                </span>
                                
                                <p class="text-2xl font-black text-gray-800 italic tracking-tighter">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </p>
                            </div>

                            {{-- Tombol Lihat Struk Kembali --}}
                            <a href="{{ route('cart.receipt', $order->id) }}" class="text-blue-600 font-bold text-xs hover:underline flex items-center gap-2">
                                📄 Lihat Struk Pembayaran
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-20 bg-white rounded-[3rem] border-4 border-dashed border-gray-100">
                        <span class="text-6xl block mb-4">🏜️</span>
                        <p class="text-gray-400 font-bold italic text-xl">Belum ada riwayat belanja nih, Bestie!</p>
                        <a href="{{ route('dashboard') }}" class="mt-6 inline-block bg-blue-600 text-white px-8 py-3 rounded-2xl font-black shadow-lg hover:bg-blue-700 transition">Mulai Jajan</a>
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</x-app-layout>