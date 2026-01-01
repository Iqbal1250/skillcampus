<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckHost
{
    public function handle(Request $request, Closure $next)
    {
        // ⛔ MATIKAN VALIDASI HOST SAAT PRODUCTION (HEROKU)
        if (app()->environment('production')) {
            return $next($request);
        }

        // ✅ VALIDASI HANYA UNTUK LOCAL / DEV
        $allowedHosts = [
            'skillcampus.test',
            'localhost',
            '127.0.0.1',
        ];

        if (! in_array($request->getHost(), $allowedHosts)) {
            abort(403, 'Unauthorized host');
        }

        return $next($request);
    }
}
