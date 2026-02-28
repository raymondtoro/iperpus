<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // pastikan user login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // cek role user
        if (Auth::user()->role != $role) {
            abort(403, 'Unauthorized'); // atau redirect ke halaman lain
        }

        return $next($request);
    }
}
