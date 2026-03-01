<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isActive()) {
            return redirect()->route('login');
        }

        // Admin HANYA boleh akses jika role admin
        if (!auth()->user()->isAdmin()) {
            // Redirect ke halaman yang sesuai role-nya
            if (auth()->user()->isKasir()) {
                return redirect()->route('cashier.index');
            }
            if (auth()->user()->isManager()) {
                return redirect()->route('reports.sales');
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}