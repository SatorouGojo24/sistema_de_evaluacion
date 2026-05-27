<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Redirige a los usuarios no autorizados de vuelta al dashboard
        return redirect('/dashboard')->with('error', 'Acceso denegado. No tienes permisos de administrador.');
    }
}