<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 font-['Plus_Jakarta_Sans'] p-6">
        
        {{-- Card Utama Tengah --}}
        <div class="w-full max-w-[480px] bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-100 p-10 md:p-14">
            
            {{-- Header: Identitas Brand --}}
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-600 rounded-2xl shadow-lg shadow-blue-100 mb-6">
                    <span class="text-2xl">🛍️</span>
                </div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tighter uppercase italic mb-1">CS_STORE</h2>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em]">Pendaftaran Akses Admin Baru</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Input Nama --}}
                <div class="space-y-1.5">
                    <label for="name" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Nama Lengkap</label>
                    <input id="name" 
                           class="block w-full px-5 py-3.5 bg-gray-50 border-none rounded-2xl text-sm font-semibold focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all placeholder:text-gray-300" 
                           type="text" name="name" :value="old('name')" 
                           placeholder="Masukkan nama Anda" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-[10px] font-bold text-red-500" />
                </div>

                {{-- Input Email --}}
                <div class="space-y-1.5">
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Email</label>
                    <input id="email" 
                           class="block w-full px-5 py-3.5 bg-gray-50 border-none rounded-2xl text-sm font-semibold focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all placeholder:text-gray-300" 
                           type="email" name="email" :value="old('email')" 
                           placeholder="email@csstore.com" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px] font-bold text-red-500" />
                </div>

                {{-- Input Password --}}
                <div class="space-y-1.5">
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Password Baru</label>
                    <input id="password" 
                           class="block w-full px-5 py-3.5 bg-gray-50 border-none rounded-2xl text-sm font-semibold focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all placeholder:text-gray-300" 
                           type="password" name="password" 
                           placeholder="Minimal 8 karakter" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px] font-bold text-red-500" />
                </div>

                {{-- Confirm Password --}}
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Konfirmasi Password</label>
                    <input id="password_confirmation" 
                           class="block w-full px-5 py-3.5 bg-gray-50 border-none rounded-2xl text-sm font-semibold focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all placeholder:text-gray-300" 
                           type="password" name="password_confirmation" 
                           placeholder="Ulangi password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-[10px] font-bold text-red-500" />
                </div>

                {{-- Tombol Register --}}
                <div class="pt-4">
                    <button type="submit" class="w-full bg-gray-900 hover:bg-blue-700 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-gray-200 transition-all active:scale-95">
                        Daftar Sekarang ↪️
                    </button>
                </div>
            </form>

            {{-- Footer Card --}}
            <div class="mt-10 text-center border-t border-gray-50 pt-8">
                <p class="text-[11px] font-medium text-gray-400">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline ml-1">Masuk di sini</a>
                </p>
            </div>
        </div>

        {{-- Footer Layar --}}
        <footer class="absolute bottom-8 text-[9px] font-bold text-gray-300 uppercase tracking-[0.4em]">
            © 2026 CS_STORE • Transtrack System
        </footer>
    </div>
</x-guest-layout>