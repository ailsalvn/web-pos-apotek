<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ManagerMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isActive()) {
            return redirect()->route('login');
        }

        // Manager HANYA boleh akses jika role manager
        if (!auth()->user()->isManager()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}