<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            if ($request->user() && $request->user()->role === 'pemohon') {
                return redirect()->route('pemohon.dashboard');
            }
            if ($request->user() && in_array($request->user()->role, ['admin', 'penilai'])) {
                return redirect()->route('admin.dashboard');
            }
            abort(403, 'Akses tidak diizinkan.');
        }
        return $next($request);
    }
}
