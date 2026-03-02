<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'CS_STORE') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { 
                font-family: 'Plus Jakarta Sans', sans-serif; 
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
        </style>
    </head>
    <body class="bg-[#FDFDFC] antialiased text-[#1b1b18] min-h-screen flex flex-col justify-center items-center p-6 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px]">
        
        <div class="w-full max-w-5xl">
            {{-- HEADER NAVIGATION --}}
            <header class="flex justify-between items-center mb-12">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200">
                        <span class="text-white text-xl">🛍️</span>
                    </div>
                    <h1 class="text-2xl font-black italic tracking-tighter text-gray-900 uppercase">CS_STORE</h1>
                </div>

                @if (Route::has('login'))
                    <nav class="flex gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-gray-900 text-white px-6 py-2.5 rounded-2xl font-bold text-sm transition hover:bg-black active:scale-95 shadow-xl">
                                Ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-500 font-bold hover:text-blue-600 transition text-sm">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-2xl font-bold text-sm transition hover:bg-blue-700 active:scale-95 shadow-lg shadow-blue-100">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            {{-- MAIN HERO SECTION --}}
            <main class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-block bg-blue-50 text-blue-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">
                        ✨ Solusi Jajan Kekinian
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-black text-gray-900 leading-[1.1] tracking-tighter italic uppercase">
                        Makan Enak <br> <span class="text-blue-600 underline decoration-blue-200 decoration-8 underline-offset-4">Gak Pakai Ribet</span>
                    </h2>
                    <p class="text-gray-500 text-lg leading-relaxed max-w-md font-medium">
                        Pesan menu favoritmu mulai dari Mie Ayam, Baso, hingga Es Dawet segar langsung dari genggamanmu. Cepat, Hemat, dan Nikmat!
                    </p>
                    
                    <div class="flex items-center gap-6">
                        <a href="{{ route('register') }}" class="bg-gray-900 text-white px-8 py-4 rounded-[2rem] font-black text-sm uppercase tracking-wider hover:bg-blue-600 transition-all shadow-2xl active:scale-95">
                            Mulai Pesan 🛒
                        </a>
                        <div class="flex -space-x-3">
                            {{-- Simulasi avatar pelanggan puas --}}
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-blue-100 flex items-center justify-center text-xs font-bold">🍔</div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-green-100 flex items-center justify-center text-xs font-bold">🍜</div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-yellow-100 flex items-center justify-center text-xs font-bold">🍹</div>
                            <div class="pl-5 text-[10px] font-bold text-gray-400 uppercase tracking-tighter flex flex-col justify-center">
                                <span>120+ Pelanggan</span>
                                <span class="text-green-500 text-[8px]">Sudah Kenyang</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ILUSTRASI VISUAL (Glassmorphism Card) --}}
                <div class="relative flex justify-center">
                    <div class="absolute -top-10 -left-10 w-64 h-64 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                    <div class="absolute bottom-0 -right-10 w-64 h-64 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse delay-700"></div>
                    
                    <div class="glass-card p-6 rounded-[2.5rem] shadow-2xl relative z-10 w-full max-w-sm border border-white/50 transform hover:rotate-2 transition-transform duration-500">
                        <div class="aspect-square rounded-[2rem] bg-gray-100 overflow-hidden mb-6 shadow-inner">
                            {{-- Masukkan foto produk unggulan kamu di sini --}}
                            <img src="https://images.unsplash.com/photo-1552611052-33e04de081de?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover grayscale-0 hover:scale-110 transition duration-700" alt="Produk Populer">
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-black italic text-gray-900 uppercase text-lg tracking-tighter">Mie Ayam Spesial</h4>
                                <p class="text-blue-600 font-black italic">Rp 15.000</p>
                            </div>
                            <div class="bg-white border border-gray-100 p-3 rounded-2xl shadow-sm text-xl">
                                🔥
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        {{-- FOOTER SIMPLE --}}
        <footer class="mt-20 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] italic">
            &copy; {{ date('Y') }} CS_STORE &bull; Designed at Transtrack
        </footer>
    </body>
</html>