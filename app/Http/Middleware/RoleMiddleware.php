<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check jika user sudah login
        if (! auth()->check()) {
            return redirect('login');
        }

        // Check jika role user ada di dalam $roles yang diizinkan
        if (! in_array(auth()->user()->role, $roles)) {
            abort(403, 'Unauthorized - Role tidak sesuai');
        }

        return $next($request);
    }
}
