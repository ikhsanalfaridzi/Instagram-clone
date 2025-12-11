<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; 

class IsUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek: Apakah user sudah login DAN role-nya 'user'?
        if (Auth::check() && Auth::user()->role == 'user') {

            // 2. Jika ya, izinkan masuk (ke home, profile, dll)
            return $next($request);
        }

        if (Auth::check()) { 
            return redirect()->route('admin.index');
        }

        // Jika dia tidak login sama sekali
        return redirect()->route('login');
    }
}