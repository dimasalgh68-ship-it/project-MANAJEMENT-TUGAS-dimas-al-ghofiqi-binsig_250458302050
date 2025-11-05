<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
if (Auth::check() && (strtolower(Auth::user()->jabatan) == 'admin' || Auth::user()->email == 'admin@gmail.com' || Auth::user()->email == 'admin123@gmail.com')) {
            return $next($request);
        } else {
            return redirect()->route('dashboard')->with('error', 'Anda Tidak Punya Akses');
        }
    }
}
