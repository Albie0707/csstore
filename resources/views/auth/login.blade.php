<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 font-['Plus_Jakarta_Sans'] p-6">
        
        {{-- Card Utama Tengah --}}
        <div class="w-full max-w-[440px] bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-100 p-10 md:p-14">
            
            {{-- Header: Fokus pada Identitas Brand --}}
            <div class="text-center mb-12">
                <h2 class="text-2xl font-black text-gray-900 tracking-tighter uppercase italic mb-1">CS_STORE</h2>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em]">Sistem Akses Digital </p>
            </div>

            {{-- Status Alert (Jika ada pesan status) --}}
            <x-auth-session-status class="mb-6 text-center font-bold text-green-600" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                {{-- Input Email --}}
                <div class="space-y-2">
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Email</label>
                    <input id="email" 
                           class="block w-full px-5 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all placeholder:text-gray-300" 
                           type="email" name="email" :value="old('email')" 
                           placeholder="nama@email.com" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px] font-bold text-red-500" />
                </div>

                {{-- Input Password --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-1">
                        <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-[10px] font-bold text-blue-600 hover:underline" href="{{ route('password.request') }}">Lupa?</a>
                        @endif
                    </div>
                    <input id="password" 
                           class="block w-full px-5 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all placeholder:text-gray-300" 
                           type="password" name="password" 
                           placeholder="....." required />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px] font-bold text-red-500" />
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center ml-1">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-600 w-5 h-5 cursor-pointer" name="remember">
                    <label for="remember_me" class="ml-3 text-xs font-medium text-gray-500 cursor-pointer">Ingat saya</label>
                </div>

                {{-- Tombol Login (Sudah Diperbesar & Dipercantik) --}}
                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.1em] shadow-xl shadow-blue-100 transition-all active:scale-95 flex justify-center items-center gap-2">
                        MASUK KE AKUN
                    </button>
                    {{-- Marker py-5 untuk indikasi ukuran --}}
                    
                </div>
            </form>

            {{-- Footer Card --}}
            
        </div>

        {{-- Footer Layar Utama --}}
        <footer class="absolute bottom-8 text-[9px] font-bold text-gray-300 uppercase tracking-[0.4em]">
            © 2026 CS_STORE • Transtrack System
        </footer>
    </div>
</x-guest-layout>