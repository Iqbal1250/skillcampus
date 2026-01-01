<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckHost
{
    public function handle(Request $request, Closure $next)
    {
        // Cek host
        if ($request->getHost() !== 'skillcampus.test') {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
