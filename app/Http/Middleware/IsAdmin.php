<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login
        // 2. Cek apakah kolom role isinya adalah 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Silakan masuk, Bos Admin!
        }

        // Jika bukan admin, tendang ke dashboard dengan pesan error
        return redirect()->route('dashboard')->with('error', 'Akses ditolak! Halaman ini hanya untuk Admin.');
    }
}