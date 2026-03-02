<x-app-layout>
    <div class="min-h-screen bg-[#0086E0] flex items-center justify-center p-6">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl max-w-sm w-full text-center relative overflow-hidden">
            
            <div class="mb-6 flex justify-center items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-black italic text-xs">CS</div>
                <h2 class="text-xl font-extrabold text-blue-900 tracking-tighter uppercase">CS_PAY</h2>
            </div>

            <p class="text-gray-400 text-sm mb-6 font-semibold">Scan QR di bawah ini untuk bayar</p>
            
            <div class="inline-block p-4 bg-white border-[6px] border-blue-500 rounded-[2rem] shadow-inner mb-6">
                <img src="{{ asset('img/barcode-dana.jpg') }}" 
                    class="w-56 h-auto mx-auto rounded-xl shadow-sm" 
                    alt="Barcode DANA">
            </div>

            <div class="bg-gray-50 rounded-2xl p-4 mb-8">
                <p class="text-gray-400 uppercase font-black text-[10px] tracking-widest mb-1 text-center">Total Bayar</p>
                <p class="text-3xl font-black text-gray-800 text-center">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
            </div>

            <div class="space-y-3">
                <a href="{{ route('cart.receipt', $order->id) }}" class="block w-full py-4 bg-[#0086E0] text-white rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg text-center">
                    SAYA SUDAH BAYAR
                </a>
                <p class="text-[10px] text-gray-400 italic font-medium text-center">Nomor Pesanan: {{ $order->nomor_pesanan }}</p>
            </div>
        </div>
    </div>
</x-app-layout>