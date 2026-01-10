<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES SEBAGAI ADMIN.');
        }
        return $next($request);
    }
}
