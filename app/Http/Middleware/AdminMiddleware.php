<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('home')->withErrors(['auth' => 'Akses ditolak! Halaman ini khusus Admin FRAME.07.']);
        }

        return $next($request);
    }
}