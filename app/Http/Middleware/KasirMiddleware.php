<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class KasirMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isActive()) {
            return redirect()->route('login');
        }

        // Kasir HANYA boleh akses jika role kasir
        if (!auth()->user()->isKasir()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}