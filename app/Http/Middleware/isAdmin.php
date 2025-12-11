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
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek: Apakah user sudah login DAN role-nya 'admin'?
        if (auth()->check() && auth()->user()->role == 'admin') {

            // 2. Jika ya, izinkan masuk ke halaman selanjutnya (admin index)
            return $next($request);
        }

        // 3. Jika tidak, tendang dia kembali ke halaman 'home'
        // (Kita pakai 'home' karena 'user' tidak boleh tahu ada halaman admin)
        return redirect()->route('home')->with('error', 'Anda tidak memiliki hak akses.');
    }
}