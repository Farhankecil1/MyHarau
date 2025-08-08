<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenyediaJasaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('penyedia-jasa.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->status !== 'penyedia_jasa') {
            Auth::logout();
            return redirect()->route('penyedia-jasa.login')
                ->with('error', 'Akses ditolak. Anda bukan penyedia jasa.');
        }

        return $next($request);
    }
}
