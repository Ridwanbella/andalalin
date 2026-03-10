<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLokasiDipilih
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('lokasi_kabupaten_id')) {
            return redirect()->route('pemohon.lokasi');
        }

        return $next($request);
    }
}
